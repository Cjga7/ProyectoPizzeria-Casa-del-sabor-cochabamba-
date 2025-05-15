@extends('layouts.master')

@section('title', 'Vista previa del ticket')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm p-4" style="max-width: 500px; margin: auto;">
        <h4 class="text-center mb-3">Ticket del Pedido #{{ $pedido->id }}</h4>

        <p><strong>Cliente:</strong> {{ $pedido->cliente->nombres ?? 'No registrado' }}</p>
        <p><strong>Mesa:</strong> {{ $pedido->mesa->nombre ?? 'No asignada' }}</p>
        <p><strong>Mesero:</strong> {{ $pedido->usuario->name }}</p>
        <p><strong>Estado:</strong> {{ ucfirst($pedido->estado) }}</p>

        <hr>

        <h5>Productos:</h5>
        <ul class="list-group list-group-flush mb-3">
            @foreach($pedido->detalles as $detalle)
                <li class="list-group-item">
                    {{ $detalle->producto->nombre ?? 'Producto eliminado' }} <br>
                    Cantidad: {{ $detalle->cantidad }} - Bs {{ number_format($detalle->precio, 2) }}
                </li>
            @endforeach
        </ul>

        <h5 class="text-end">Total: <strong>Bs {{ number_format($pedido->total, 2) }}</strong></h5>

        <div class="text-center mt-4">
            <a href="{{ route('pedidos.ticket', $pedido->id) }}" class="btn btn-primary" target="_blank">Descargar PDF</a>
            <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>
    </div>
</div>
@endsection
