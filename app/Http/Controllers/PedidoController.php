<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Mesa;
use App\Models\Producto;
use App\Models\User;
use App\Models\Cliente;
use Illuminate\Http\Request;
use App\Http\Requests\PedidoRequest;
use App\Http\Requests\UpdatePedidoRequest;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;


class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with('mesa', 'cliente', 'usuario', 'detalles.producto')->orderBy('created_at', 'desc')->get();

        return view('pedido.index', compact('pedidos'));
    }

    public function create()
    {
        $mesas = Mesa::all();
        $productos = Producto::all();
        $usuarios = User::all(); // Sin filtro por roles
        $clientes = Cliente::all(); // Asegúrate de que los clientes estén disponibles
    
        return view('pedido.create', compact('mesas', 'productos', 'usuarios', 'clientes'));
    }
    

    public function store(PedidoRequest $request)
{
    DB::beginTransaction();
    try {
        $total = 0;

        // Creamos el pedido sin total aún
        $pedido = Pedido::create([
            'cliente_id' => $request->cliente_id,
            'mesa_id'    => $request->mesa_id,
            'usuario_id' => $request->usuario_id,
            'estado'     => $request->estado,
            'total'      => 0, // temporal
        ]);

        foreach ($request->productos as $item) {
            $producto = \App\Models\Producto::findOrFail($item['producto_id']);
            $subtotal = $producto->precio * $item['cantidad'];
            $total += $subtotal;

            \App\Models\DetallePedido::create([
                'pedido_id'   => $pedido->id,
                'producto_id' => $producto->id,
                'cantidad'    => $item['cantidad'],
                'precio'      => $producto->precio,
                'total'       => $subtotal,
            ]);
        }

        $pedido->update(['total' => $total]);

        DB::commit();

        return redirect()->route('pedidos.index', $pedido->id)
            ->with('success', 'Pedido creado correctamente');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Error al crear el pedido: ' . $e->getMessage());
    }
}

    

    public function show($id)
    {
        $pedido = Pedido::with('cliente', 'mesa', 'usuario', 'detalles.producto')->findOrFail($id);
        return view('pedido.show', compact('pedido'));
    }

    public function edit($id)
    {
        $pedido = Pedido::with('detalles')->findOrFail($id);
        $mesas = Mesa::all();
        $productos = Producto::all();
        $usuarios = User::all();
        $clientes = Cliente::all();

        return view('pedido.edit', compact('pedido', 'mesas', 'productos', 'usuarios', 'clientes'));
    }

    public function update(UpdatePedidoRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $pedido = Pedido::findOrFail($id);
            $pedido->update([
                'estado' => $request->estado,
            ]);

            if ($request->has('productos')) {
                $pedido->detalles()->delete();
                foreach ($request->productos as $item) {
                    $producto = Producto::find($item['producto_id']);
                    $precio = $producto->precio;
                    $total = $precio * $item['cantidad'];
                
                    DetallePedido::create([
                        'pedido_id' => $pedido->id,
                        'producto_id' => $item['producto_id'],
                        'cantidad' => $item['cantidad'],
                        'precio' => $precio,
                        'total' => $total,
                    ]);
                }
                
            }

            DB::commit();

            return redirect()->route('pedidos.show', $pedido->id)
                ->with('success', 'Pedido actualizado correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al actualizar el pedido: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $pedido = Pedido::findOrFail($id);
        $pedido->detalles()->delete();
        $pedido->delete();

        return redirect()->route('pedidos.index')->with('success', 'Pedido eliminado correctamente');
    }

    public function ticket($id)
    {
        $pedido = Pedido::with('cliente', 'mesa', 'usuario', 'detalles.producto')->findOrFail($id);
    
        $pdf = Pdf::loadView('pedido.ticket', compact('pedido'));
        return $pdf->stream("ticket_pedido_{$pedido->id}.pdf");
    }

    public function cambiarEstado(Request $request, $id)
{
    $pedido = Pedido::findOrFail($id);
    $pedido->estado = $request->estado;
    $pedido->save();

    return back()->with('success', 'Estado del pedido actualizado.');
}

public function ticketPreview($id)
{
    $pedido = Pedido::with('cliente', 'mesa', 'usuario', 'detalles.producto')->findOrFail($id);
    return view('pedido.ticket-preview', compact('pedido'));
}

    
}
