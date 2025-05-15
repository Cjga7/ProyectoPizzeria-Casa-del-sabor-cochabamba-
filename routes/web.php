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
Auth::routes();

// Página principal
Route::get('/', [HomeController::class, 'root']);

// Rutas de recursos
Route::resource('clientes', ClienteController::class);
Route::resource('categorias', CategoriaController::class);
Route::resource('productos', ProductoController::class);
Route::resource('mesas', MesaController::class);
Route::resource('pedidos', PedidoController::class);
Route::put('/pedidos/{id}/estado', [PedidoController::class, 'cambiarEstado'])->name('pedidos.cambiarEstado');
Route::get('/pedidos/{id}/ticket-preview', [PedidoController::class, 'ticketPreview'])->name('pedidos.ticket.preview');

Route::resource('comprobantes', ComprobanteController::class);
Route::get('comprobantes/{id}/ticket', [ComprobanteController::class, 'generarTicketPDF'])->name('comprobantes.ticket');
Route::get('comprobantes/{id}/preview', [ComprobanteController::class, 'preview'])->name('comprobantes.preview');
Route::resource('usuarios', UsuarioController::class)->middleware('auth');




// Ruta personalizada para el ticket del pedido (PDF)
Route::get('pedidos/{id}/ticket', [PedidoController::class, 'ticket'])->name('pedidos.ticket');

// Ruta para cambiar el idioma
Route::get('index/{locale}', [HomeController::class, 'lang']);

// Ruta de formulario (si aplica)
Route::post('/formsubmit', [HomeController::class, 'FormSubmit'])->name('FormSubmit');

// Ruta catch-all para frontend SPA (debe ir al final)
Route::get('{any}', [HomeController::class, 'index']);
