<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Mesa;
use App\Models\Producto;
use App\Models\User;
use App\Models\Cliente;
use App\Models\Categoria;
use App\Models\Caja;
use Illuminate\Http\Request;
use App\Http\Requests\PedidoRequest;
use App\Http\Requests\UpdatePedidoRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PedidoController extends Controller
{
    public function index()
    {
        $cajaAbierta = Caja::where('estado', 'abierta')->first();

        if ($cajaAbierta) {
            $pedidos = Pedido::with(['cliente', 'mesa', 'usuario', 'detalles.producto'])
                ->where('caja_id', $cajaAbierta->id)
                ->orderBy('fecha_hora', 'desc')
                ->get();
        } else {
            $pedidos = collect();
        }

        return view('pedido.index', compact('pedidos'));
    }

    public function create()
{
    $mesas = Mesa::all();
    $usuarios = User::all();
    $clientes = Cliente::all();
    $categorias = Categoria::all(); // <<-- agregar categorías
    $productos = Producto::all();   // <<-- agregar productos

    return view('pedido.create', compact('mesas', 'usuarios', 'clientes', 'categorias', 'productos'));
}


    public function store(PedidoRequest $request)
    {
        Log::info('➡️ Entró al método store', $request->all());

        DB::beginTransaction();
        try {
            $cajaAbierta = Caja::where('estado', 'abierta')->first();
            if (!$cajaAbierta) {
                return redirect()->route('caja.index')->with('error_caja', 'Debe abrirse una caja antes de crear pedidos.');
            }

            $total = 0;

            $ultimoNumero = Pedido::where('caja_id', $cajaAbierta->id)->max('numero') ?? 0;

            $pedido = Pedido::create([
                'cliente_id' => $request->cliente_id,
                'mesa_id'    => $request->mesa_id,
                'usuario_id' => auth()->id(),
                'estado'     => $request->estado,
                'total'      => 0,
                'fecha_hora' => now(),
                'caja_id'    => $cajaAbierta->id,
                'numero'     => $ultimoNumero + 1,
            ]);

            foreach ($request->productos as $item) {
                $cantidad = $item['cantidad'];

                if (isset($item['sabor1'])) {
                    // Pizza (mitad/mitad o normal)
                    $sabor1 = Producto::findOrFail($item['sabor1']);
                    $sabor2 = !empty($item['sabor2']) ? Producto::find($item['sabor2']) : null;

                    if ($sabor2) {
                        $precioPromedio = ($sabor1->precio + $sabor2->precio) / 2;
                        $nombreCombinado = "Mitad: {$sabor1->nombre} / {$sabor2->nombre}";

                        DetallePedido::create([
                            'pedido_id'   => $pedido->id,
                            'producto_id' => $sabor1->id,
                            'cantidad'    => $cantidad,
                            'precio'      => $precioPromedio,
                            'total'       => $precioPromedio * $cantidad,
                            'descripcion' => $nombreCombinado,
                        ]);

                        $total += $precioPromedio * $cantidad;
                    } else {
                        $subtotal = $sabor1->precio * $cantidad;

                        DetallePedido::create([
                            'pedido_id'   => $pedido->id,
                            'producto_id' => $sabor1->id,
                            'cantidad'    => $cantidad,
                            'precio'      => $sabor1->precio,
                            'total'       => $subtotal,
                        ]);

                        $total += $subtotal;
                    }
                } elseif (isset($item['producto_id'])) {
                    // Producto normal (milanesa, refresco, etc.)
                    $producto = Producto::findOrFail($item['producto_id']);
                    $subtotal = $producto->precio * $cantidad;

                    DetallePedido::create([
                        'pedido_id'   => $pedido->id,
                        'producto_id' => $producto->id,
                        'cantidad'    => $cantidad,
                        'precio'      => $producto->precio,
                        'total'       => $subtotal,
                    ]);

                    $total += $subtotal;
                }
            }

            $pedido->update(['total' => $total]);
            Log::info('✅ Pedido guardado: ID ' . $pedido->id);

            DB::commit();

            return redirect()->route('pedidos.index')->with('success', 'Pedido creado correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al crear el pedido: ' . $e->getMessage());
        }
    }

    public function edit($id)
{
    $pedido = Pedido::with('detalles.producto')->findOrFail($id);
    $mesas = Mesa::all();
    $usuarios = User::all();
    $clientes = Cliente::all();
    $categorias = Categoria::with('productos')->get();
    $productos = Producto::all(); // 👈 importante

    return view('pedido.edit', compact('pedido', 'mesas', 'usuarios', 'clientes', 'categorias', 'productos'));
}

public function update(UpdatePedidoRequest $request, $id)
{
    DB::beginTransaction();
    try {
        $pedido = Pedido::findOrFail($id);
        $cajaAbierta = Caja::where('estado', 'abierta')->first();

        if (!$cajaAbierta) {
            return redirect()->route('caja.index')->with('error_caja', 'No hay una caja abierta para actualizar pedidos.');
        }

        $pedido->update([
            'estado'  => $request->estado,
            'caja_id' => $cajaAbierta->id,
            'mesa_id' => $request->mesa_id,
            'cliente_id' => $request->cliente_id,
        ]);

        if ($request->has('productos')) {
            $pedido->detalles()->delete();
            $total = 0;

            foreach ($request->productos as $item) {
                $cantidad = $item['cantidad'];

                if (isset($item['sabor1'])) {
                    $sabor1 = Producto::findOrFail($item['sabor1']);
                    $sabor2 = !empty($item['sabor2']) ? Producto::find($item['sabor2']) : null;

                    if ($sabor2) {
                        $precioPromedio = ($sabor1->precio + $sabor2->precio) / 2;
                        $nombreCombinado = "Mitad: {$sabor1->nombre} / {$sabor2->nombre}";

                        DetallePedido::create([
                            'pedido_id'   => $pedido->id,
                            'producto_id' => $sabor1->id,
                            'cantidad'    => $cantidad,
                            'precio'      => $precioPromedio,
                            'total'       => $precioPromedio * $cantidad,
                            'descripcion' => $nombreCombinado,
                        ]);

                        $total += $precioPromedio * $cantidad;
                    } else {
                        $subtotal = $sabor1->precio * $cantidad;

                        DetallePedido::create([
                            'pedido_id'   => $pedido->id,
                            'producto_id' => $sabor1->id,
                            'cantidad'    => $cantidad,
                            'precio'      => $sabor1->precio,
                            'total'       => $subtotal,
                        ]);

                        $total += $subtotal;
                    }
                } elseif (isset($item['producto_id'])) {
                    $producto = Producto::findOrFail($item['producto_id']);
                    $subtotal = $producto->precio * $cantidad;

                    DetallePedido::create([
                        'pedido_id'   => $pedido->id,
                        'producto_id' => $producto->id,
                        'cantidad'    => $cantidad,
                        'precio'      => $producto->precio,
                        'total'       => $subtotal,
                    ]);

                    $total += $subtotal;
                }
            }

            $pedido->update(['total' => $total]);
        }

        DB::commit();

        return redirect()->route('pedidos.index')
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
        $pedido = Pedido::with(['cliente', 'mesa', 'usuario', 'detalles.producto'])->findOrFail($id);
        return view('pedido.ticket', compact('pedido')); 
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
