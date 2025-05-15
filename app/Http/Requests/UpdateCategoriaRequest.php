<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoriaRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Cambiar si necesitas autorización personalizada
    }

    public function rules()
    {
        return [
            'nombre' => 'required|string|max:255|unique:categorias,nombre,' . $this->route('categoria'),
        ];
    }

    public function messages()
    {
        return [
            'nombre.required' => 'El nombre de la categoría es obligatorio.',
            'nombre.string' => 'El nombre de la categoría debe ser un texto.',
            'nombre.max' => 'El nombre de la categoría no puede exceder los 255 caracteres.',
            'nombre.unique' => 'Ya existe una categoría con este nombre.',
        ];
    }
}
