<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MesaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Asegúrate de permitir la validación
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:255',
            'capacidad' => 'required|integer|min:1',
        ];
    }
}
