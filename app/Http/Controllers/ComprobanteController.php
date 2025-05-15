<?php

namespace App\Http\Controllers;

use App\Models\Comprobante;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ComprobanteController extends Controller
{
    public function index()
    {
        $comprobantes = Comprobante::with('pedido')->latest()->get();
        return view('comprobantes.index', compact('comprobantes'));
    }

    public function create()
    {
        $pedidos = Pedido::whereDoesntHave('comprobante')->get(); // Solo pedidos sin comprobante
        return view('comprobantes.create', compact('pedidos'));
    }

   public function store(Request $request)
{
    $pedido = Pedido::with('detallePedidos.producto')->findOrFail($request->pedido_id);

    // Calcular total automáticamente
    $total = $pedido->detallePedidos->sum(function ($detalle) {
        return $detalle->cantidad * $detalle->precio_unitario;
    });

    $comprobante = Comprobante::create([
        'pedido_id' => $pedido->id,
        'tipo_comprobante' => $request->tipo_comprobante,
        'total' => $total,
    ]);

    return redirect()->route('comprobantes.ticket', $comprobante->id);
}


    public function show($id)
    {
        $comprobante = Comprobante::with('pedido')->findOrFail($id);
        return view('comprobantes.show', compact('comprobante'));
    }

    public function destroy($id)
    {
        $comprobante = Comprobante::findOrFail($id);
        $comprobante->delete();

        return redirect()->route('comprobantes.index')->with('success', 'Comprobante eliminado.');
    }
    

public function generarTicketPDF($id)
{
    $comprobante = Comprobante::with('pedido.detallePedidos.producto', 'pedido.mesa', 'pedido.usuario')->findOrFail($id);

    $pdf = PDF::loadView('comprobantes.ticket', compact('comprobante'));
    return $pdf->stream("ticket_comprobante_{$comprobante->id}.pdf");
}
public function preview($id)
{
    $comprobante = Comprobante::with('pedido.detallePedidos.producto', 'pedido.mesa', 'pedido.usuario')->findOrFail($id);
    return view('comprobantes.preview', compact('comprobante'));
}



}
