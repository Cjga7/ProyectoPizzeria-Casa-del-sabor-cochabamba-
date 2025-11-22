<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ComprobanteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ReporteController;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\CajaController;

// Autenticación
Auth::routes();

// Página principal
Route::get('/', [HomeController::class, 'root']);

// 🛡️ Agrupamos rutas protegidas con auth y prevent-back-history
Route::middleware(['auth', 'prevent-back-history'])->group(function () {

    Route::resource('roles', RoleController::class)->middleware('permission:ver roles');
    Route::resource('clientes', ClienteController::class)->middleware('permission:ver clientes');
    Route::resource('categorias', CategoriaController::class)->middleware('permission:ver categorias');
    Route::resource('productos', ProductoController::class)->middleware('permission:ver productos');
    Route::resource('mesas', MesaController::class)->middleware('permission:ver mesas');
    Route::resource('pedidos', PedidoController::class)->middleware('permission:ver pedidos');
    Route::resource('comprobantes', ComprobanteController::class)->middleware('permission:ver comprobantes');
    Route::resource('usuarios', UsuarioController::class)->middleware('permission:ver usuarios');

    // Rutas adicionales de pedidos
    Route::put('/pedidos/{id}/estado', [PedidoController::class, 'cambiarEstado'])->name('pedidos.cambiarEstado')->middleware('permission:ver pedidos');
    Route::get('/pedidos/{id}/ticket-preview', [PedidoController::class, 'ticketPreview'])->name('pedidos.ticket.preview')->middleware('permission:ver pedidos');
    Route::get('/pedidos/{id}/ticket', [PedidoController::class, 'ticket'])->name('pedidos.ticket')->middleware('permission:ver pedidos');

    // Comprobantes
    Route::get('/comprobantes/{id}/ticket', [ComprobanteController::class, 'generarTicketPDF'])->name('comprobantes.ticket')->middleware('permission:ver comprobantes');
    Route::get('/comprobantes/{id}/preview', [ComprobanteController::class, 'preview'])->name('comprobantes.preview')->middleware('permission:ver comprobantes');
    Route::get('/comprobantes/ticket/{id}/html', [ComprobanteController::class, 'mostrarTicketHTML'])->name('comprobantes.ticket.html')->middleware('permission:ver comprobantes');

    // Caja
    Route::get('/caja', fn() => view('caja.index'))->name('caja.index')->middleware('permission:ver caja');
    Route::post('/caja/abrir', [CajaController::class, 'abrirCaja'])->name('caja.abrir')->middleware('permission:ver caja');
    Route::post('/caja/cerrar', [CajaController::class, 'cerrarCaja'])->name('caja.cerrar')->middleware('permission:ver caja');
    Route::get('/caja/historial', [CajaController::class, 'historial'])->name('caja.historial')->middleware('permission:ver caja');
    Route::get('/caja/export/excel', [CajaController::class, 'exportExcel'])->name('caja.export.excel')->middleware('permission:ver caja');
    Route::get('/caja/export/pdf', [CajaController::class, 'exportPDF'])->name('caja.export.pdf')->middleware('permission:ver caja');

    // Reportes (aauau)
    Route::get('/reportes', [ReporteController::class, 'index'])->middleware('permission:ver reportes')->name('reportes.index');
});

// Test PDF (si deseas proteger esto, colócalo dentro del grupo de arriba)
Route::get('/test-fuente-pdf', function () {
    return Pdf::loadView('testpdf')
        ->setOptions(['defaultFont' => 'DejaVu Sans'])
        ->stream('test.pdf');
});

// Ruta para cambiar el idioma
Route::get('index/{locale}', [HomeController::class, 'lang']);

// Ruta para formulario de contacto
Route::post('/formsubmit', [HomeController::class, 'FormSubmit'])->name('FormSubmit');

// Ruta catch-all para SPA frontend (debe ir al final)
Route::get('{any}', [HomeController::class, 'index']);
