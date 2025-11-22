<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Caja;
use App\Models\Pedido;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CajaExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class CajaController extends Controller
{
    public function abrirCaja(Request $request)
    {
        $request->validate([
            'monto_inicial' => 'required|numeric|min:0'
        ]);

        // Verificar si ya existe una caja abierta (global)
        $cajaAbierta = Caja::where('estado', 'abierta')->first();

        if ($cajaAbierta) {
            return back()->with('error', 'Ya existe una caja abierta en el sistema. Debe cerrarse antes de abrir otra.');
        }

        // Crear la nueva caja
        $caja = Caja::create([
            'usuario_id'    => Auth::id(),
            'monto_inicial' => $request->monto_inicial,
            'estado'        => 'abierta',
            'fecha_apertura'=> now(),
        ]);

        return back()->with('success', 'Caja abierta correctamente.');
    }

    public function cerrarCaja(Request $request)
    {
        try {
            DB::beginTransaction();

            $caja = Caja::where('estado', 'abierta')->firstOrFail();

            // Sumar todos los pedidos de la caja (sin importar el usuario)
            $ganancia = Pedido::where('caja_id', $caja->id)
                ->where('estado', 'finalizado')
                ->sum('total');

            $caja->update([
                'estado'      => 'cerrada',
                'monto_final' => $caja->monto_inicial + $ganancia,
                'fecha_cierre'=> now(),
            ]);

            // Reiniciar número de pedidos si es necesario
            Pedido::where('caja_id', $caja->id)->update(['numero' => null]);

            DB::commit();

            return redirect()->route('caja.index')->with('success', 'Caja cerrada correctamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al cerrar la caja: ' . $e->getMessage());
            return back()->with('error', 'Error al cerrar la caja: ' . $e->getMessage());
        }
    }

    public function historial(Request $request)
    {
        $query = Caja::with('usuario')->where('estado', 'cerrada');

        if ($request->filled('usuario_id')) {
            $query->where('usuario_id', $request->usuario_id);
        }

        if ($request->filled('desde')) {
            $query->whereDate('fecha_apertura', '>=', $request->desde);
        }

        if ($request->filled('hasta')) {
            $query->whereDate('fecha_cierre', '<=', $request->hasta);
        }

        $cajas = $query->orderByDesc('fecha_cierre')->paginate(10)->appends($request->query());

        $usuarios = \App\Models\User::select('id', 'name')->get();

        return view('caja.historial', compact('cajas', 'usuarios'));
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new CajaExport($request), 'historial_cajas.xlsx');
    }

    public function exportPDF(Request $request)
    {
        $query = Caja::with('usuario')->orderByDesc('fecha_apertura');

        if ($request->filled('usuario_id')) {
            $query->where('usuario_id', $request->usuario_id);
        }

        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $query->whereBetween('fecha_apertura', [$request->fecha_inicio, $request->fecha_fin]);
        }

        $cajas = $query->get();

        $pdf = Pdf::loadView('caja.export_pdf', compact('cajas'));
        return $pdf->download('historial_cajas.pdf');
    }
}
