<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pedido;
use App\Models\DetallePedido;

class ReporteController extends Controller
{
    public function index(Request $request)
{
    $fechaInicio = $request->input('fecha_inicio');
    $fechaFin = $request->input('fecha_fin');

    // 1. Totales por mes (ganancias)
    $gananciasMensuales = Pedido::selectRaw('DATE_FORMAT(fecha_hora, "%Y-%m") as mes, SUM(total) as total_ganado')
        ->where('estado', 'finalizado') // ✅ Solo los pedidos finalizados
        ->when($fechaInicio, fn($q) => $q->whereDate('fecha_hora', '>=', $fechaInicio))
        ->when($fechaFin, fn($q) => $q->whereDate('fecha_hora', '<=', $fechaFin))
        ->groupBy('mes')
        ->orderBy('mes')
        ->get();

    // 2. Producto más vendido por mes
    $productosPorMes = DetallePedido::selectRaw('
            DATE_FORMAT(pedidos.fecha_hora, "%Y-%m") as mes,
            productos.nombre as producto,
            SUM(detalle_pedidos.cantidad) as cantidad_total
        ')
        ->join('productos', 'detalle_pedidos.producto_id', '=', 'productos.id')
        ->join('pedidos', 'detalle_pedidos.pedido_id', '=', 'pedidos.id')
        ->where('pedidos.estado', 'finalizado') // ✅ Solo los pedidos finalizados
        ->when($fechaInicio, fn($q) => $q->whereDate('pedidos.fecha_hora', '>=', $fechaInicio))
        ->when($fechaFin, fn($q) => $q->whereDate('pedidos.fecha_hora', '<=', $fechaFin))
        ->groupBy('mes', 'producto')
        ->orderBy('mes')
        ->get()
        ->groupBy('mes')
        ->map(function ($items) {
            return $items->sortByDesc('cantidad_total')->first(); // Producto más vendido del mes
        });

    return view('reportes.index', compact('gananciasMensuales', 'productosPorMes', 'fechaInicio', 'fechaFin'));
}

}
