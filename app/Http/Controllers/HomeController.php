<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use App\Models\Pedido;
use App\Models\Cliente;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;



class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
{
    $ventasPorMes = \DB::table('pedidos')
        ->selectRaw("YEAR(fecha_hora) as anio, MONTH(fecha_hora) as mes_num, SUM(total) as total")
        ->where('estado', '!=', 'cancelado')
        ->groupBy('anio', 'mes_num')
        ->orderBy('anio')
        ->orderBy('mes_num')
        ->get();

    // Formatear mes con Carbon para idioma actual
    $ventasPorMes->transform(function ($item) {
        $fecha = Carbon::createFromDate($item->anio, $item->mes_num, 1);
        $item->mes = $fecha->locale(app()->getLocale())->isoFormat('MMMM YYYY');
        return $item;
    });

    $ventasMesLabels = $ventasPorMes->pluck('mes');
    $ventasMesData = $ventasPorMes->pluck('total');

    $totalVentas = Pedido::where('estado', '!=', 'cancelado')->sum('total');
    $totalPedidos = Pedido::where('estado', '!=', 'cancelado')->count();
    $totalClientes = Cliente::count();
    $totalProductos = Producto::count();

    $ultimoPedido = Pedido::where('estado', '!=', 'cancelado')->latest('fecha_hora')->first();
    $ultimoCliente = Cliente::latest('created_at')->first();
    $ultimoProducto = Producto::latest('created_at')->first();

    return view('index', compact(
        'totalVentas',
        'totalPedidos',
        'totalClientes',
        'totalProductos',
        'ultimoPedido',
        'ultimoCliente',
        'ultimoProducto',
        'ventasMesLabels',
        'ventasMesData'
    ));
}



    public function root()
    {
        return view('index');
    }

    /*Language Translation*/
    public function lang($locale)
    {
        if ($locale) {
            App::setLocale($locale);
            Session::put('lang', $locale);
            Session::save();
            return redirect()->back()->with('locale', $locale);
        } else {
            return redirect()->back();
        }
    }

    public function FormSubmit(Request $request)
    {
        return view('form-repeater');
    }
}
