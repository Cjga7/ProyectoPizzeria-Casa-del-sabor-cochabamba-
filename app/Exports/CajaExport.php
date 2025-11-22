<?php

namespace App\Exports;

use App\Models\Caja;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Http\Request;

class CajaExport implements FromView
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $query = Caja::with('usuario')->orderByDesc('fecha_apertura');

        if ($this->request->filled('usuario_id')) {
            $query->where('usuario_id', $this->request->usuario_id);
        }

        if ($this->request->filled('fecha_inicio') && $this->request->filled('fecha_fin')) {
            $query->whereBetween('fecha_apertura', [$this->request->fecha_inicio, $this->request->fecha_fin]);
        }

        $cajas = $query->get();

        return view('caja.export_excel', compact('cajas'));
    }
}
