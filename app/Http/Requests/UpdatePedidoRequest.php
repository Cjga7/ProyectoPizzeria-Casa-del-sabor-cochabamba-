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
        'estado' => 'required|string|in:pendiente,finalizado',
        'productos' => 'required|array|min:1',
        'productos.*.sabor1' => 'required|exists:productos,id',
        'productos.*.sabor2' => 'nullable|exists:productos,id',
        'productos.*.cantidad' => 'required|integer|min:1',
    ];
}

public function messages()
{
    return [
        'estado.required' => 'El estado del pedido es obligatorio.',
        'productos.required' => 'Debe agregar al menos un producto.',
        'productos.*.sabor1.required' => 'El primer sabor es obligatorio.',
        'productos.*.sabor1.exists' => 'El primer sabor seleccionado no es válido.',
        'productos.*.sabor2.exists' => 'El segundo sabor seleccionado no es válido.',
        'productos.*.cantidad.required' => 'La cantidad es obligatoria.',
        'productos.*.cantidad.integer' => 'La cantidad debe ser un número entero.',
        'productos.*.cantidad.min' => 'La cantidad debe ser al menos 1.',
    ];
}

}
