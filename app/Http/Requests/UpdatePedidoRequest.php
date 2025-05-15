<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePedidoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'estado' => 'required|string|in:pendiente,servido,cancelado',
            'productos' => 'sometimes|array|min:1',
            'productos.*.producto_id' => 'required_with:productos|exists:productos,id',
            'productos.*.cantidad'    => 'required_with:productos|integer|min:1',
        ];
    }

    public function messages()
    {
        return [
            'estado.required' => 'El estado del pedido es obligatorio.',
        ];
    }
}
