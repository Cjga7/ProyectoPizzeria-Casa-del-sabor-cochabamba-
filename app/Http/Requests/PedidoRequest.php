<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PedidoRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Puedes añadir autorización si lo necesitas
    }

    public function rules()
    {
        return [
            'cliente_id' => 'nullable|exists:clientes,id',
            'mesa_id'    => 'required|exists:mesas,id',
            'usuario_id' => 'required|exists:users,id',
            'estado'     => 'required|string|in:pendiente,finalizado',
            'productos'  => 'required|array|min:1',
            'productos.*.sabor1' => 'required|exists:productos,id',
            'productos.*.sabor2' => 'nullable|exists:productos,id',

            'productos.*.cantidad'    => 'required|integer|min:1',
        ];
    }

    public function messages()
    {
        return [
            'mesa_id.required' => 'La mesa es obligatoria.',
            'usuario_id.required' => 'El mesero es obligatorio.',
            'productos.required' => 'Debes agregar al menos un producto al pedido.',
        ];
    }
}
