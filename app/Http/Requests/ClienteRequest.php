<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClienteRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Permitir que cualquier usuario lo use
    }

    public function rules()
    {
        return [
            'nombres' => 'required|string|max:255',
            'primer_apellido' => 'required|string|max:255',
            'segundo_apellido' => 'nullable|string|max:255',
            'ci_nit' => 'required|integer|min:1|max:99999999|unique:clientes,ci_nit',
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|min:1|max:8'
        ];
    }

    public function messages()
    {
        return [
            'nombres.required' => 'El nombre es obligatorio.',
            'primer_apellido.required' => 'El primer apellido es obligatorio.',
            'ci_nit.required' => 'El CI o NIT es obligatorio.',
            'ci_nit.unique' => 'El CI o NIT ya está registrado.',
            'telefono.max' => 'El teléfono no debe tener más de 15 caracteres.',
        ];
    }
}
