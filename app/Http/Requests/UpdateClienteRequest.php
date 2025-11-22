<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClienteRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $clienteId = $this->route('cliente')->id;

        $telefonoRules = ['nullable', 'regex:/^\d+$/'];
        $pais = $this->input('pais');

        switch ($pais) {
            case 'bo':
                $telefonoRules[] = 'min:7';
                $telefonoRules[] = 'max:8';
                break;
            case 'ar':
                $telefonoRules[] = 'min:10';
                $telefonoRules[] = 'max:10';
                break;
            case 'cl':
            case 'pe':
                $telefonoRules[] = 'min:9';
                $telefonoRules[] = 'max:9';
                break;
            default:
                $telefonoRules[] = 'max:15';
        }

        return [
            'nombres' => 'required|string|max:255',
            'primer_apellido' => 'required|string|max:255',
            'segundo_apellido' => 'nullable|string|max:255',
            'tipo_documento' => 'required|in:ci,nit,carnet_extranjeria',
            'numero_documento' => [
                'required',
                'regex:/^\d+$/',
                Rule::unique('clientes', 'numero_documento')->ignore($clienteId),
                function ($attribute, $value, $fail) {
                    $tipo = $this->input('tipo_documento');
                    if ($tipo === 'ci' && (strlen($value) < 5 || strlen($value) > 10)) {
                        $fail('El C.I. debe tener entre 5 y 10 dígitos.');
                    }
                    if ($tipo === 'nit' && (strlen($value) < 9 || strlen($value) > 13)) {
                        $fail('El NIT debe tener entre 9 y 13 dígitos.');
                    }
                    if ($tipo === 'carnet_extranjeria' && (strlen($value) < 8 || strlen($value) > 15)) {
                        $fail('El Carnet de Extranjería debe tener entre 8 y 15 dígitos.');
                    }
                },
            ],
            'direccion' => 'nullable|string|max:255',
            'telefono' => $telefonoRules,
        ];
    }

    public function messages()
    {
        return [
            'nombres.required' => 'El nombre es obligatorio.',
            'primer_apellido.required' => 'El primer apellido es obligatorio.',
            'tipo_documento.required' => 'Debe seleccionar el tipo de documento.',
            'tipo_documento.in' => 'El tipo de documento no es válido.',
            'numero_documento.required' => 'El número de documento es obligatorio.',
            'numero_documento.unique' => 'Este documento ya está registrado.',
            'numero_documento.regex' => 'El documento solo debe contener números.',
            'telefono.regex' => 'El teléfono solo debe contener números.',
            'telefono.min' => 'El teléfono es demasiado corto para el país seleccionado.',
            'telefono.max' => 'El teléfono es demasiado largo para el país seleccionado.',
            'pais.required' => 'Debe seleccionar un país.',
            
        ];
    }
}
