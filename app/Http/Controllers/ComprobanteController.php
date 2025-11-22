<?php

namespace App\Http\Controllers;

use App\Models\Comprobante;
use App\Models\Pedido;
use App\Models\Caja;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class ComprobanteController extends Controller
{
    // Mostrar todos los comprobantes
    public function index()
    {
        $comprobantes = Comprobante::with('pedido.cliente', 'pedido.mesa', 'pedido.usuario')->latest()->get();
        return view('comprobantes.index', compact('comprobantes'));
    }

    // Formulario para crear un nuevo comprobante
    public function create()
{
    $cajaAbierta = auth()->user()->cajas()->where('estado', 'abierta')->latest()->first();

    if (!$cajaAbierta) {
        return redirect()->route('comprobantes.index')->with('error', 'No tienes una caja abierta.');
    }

    $pedidos = Pedido::where('caja_id', $cajaAbierta->id)
        ->whereDoesntHave('comprobante')
        ->get(); // Solo pedidos de la caja abierta y sin comprobante

    return view('comprobantes.create', compact('pedidos'));
}

    // Almacenar un comprobante nuevo
   public function store(Request $request)
{
    $pedido = Pedido::with('detalles.producto')->findOrFail($request->pedido_id);

    // Validar que el pedido sea de la caja abierta del usuario
    $cajaAbierta = auth()->user()->cajas()->where('estado', 'abierta')->latest()->first();
    if (!$cajaAbierta || $pedido->caja_id !== $cajaAbierta->id) {
        return redirect()->route('comprobantes.index')->with('error', 'El pedido no pertenece a tu caja abierta.');
    }

    $total = $pedido->detalles->sum(fn($detalle) => $detalle->cantidad * $detalle->precio);

    $comprobante = Comprobante::create([
        'pedido_id' => $pedido->id,
        'tipo_comprobante' => $request->tipo_comprobante,
        'total' => $total,
    ]);

    return redirect()->route('comprobantes.index', $comprobante->id);
}


    // Mostrar un comprobante específico
    public function show($id)
    {
        $comprobante = Comprobante::with('pedido.cliente', 'pedido.mesa', 'pedido.usuario', 'pedido.detalles.producto')->findOrFail($id);
        return view('comprobantes.show', compact('comprobante'));
    }

    // Eliminar un comprobante
    public function destroy($id)
    {
        $comprobante = Comprobante::findOrFail($id);
        $comprobante->delete();

        return redirect()->route('comprobantes.index')->with('success', 'Comprobante eliminado.');
    }




public function mostrarTicketHTML($id)
{
    $comprobante = Comprobante::with('pedido.cliente', 'pedido.mesa', 'pedido.usuario', 'pedido.detalles.producto')->findOrFail($id);
    return view('comprobantes.ticket_html', compact('comprobante'));
}


}
