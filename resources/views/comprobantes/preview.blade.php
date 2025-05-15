@extends('layouts.master')

@section('title', 'Vista previa del comprobante')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm p-4" style="max-width: 500px; margin: auto;">
        <h4 class="text-center mb-3">Comprobante de Consumo #{{ $comprobante->id }}</h4>

        <p><strong>Pedido N°:</strong> {{ $comprobante->pedido->id }}</p>
        <p><strong>Fecha:</strong> {{ $comprobante->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Mesero:</strong> {{ $comprobante->pedido->usuario->name }}</p>
        <p><strong>Mesa:</strong> {{ $comprobante->pedido->mesa->nombre ?? $comprobante->pedido->mesa->numero ?? 'No asignada' }}</p>

        <hr>

        <h5>Productos:</h5>
        <ul class="list-group list-group-flush mb-3">
            @foreach ($comprobante->pedido->detallePedidos as $detalle)
                <li class="list-group-item">
                    {{ $detalle->producto->nombre ?? 'Producto eliminado' }} <br>
                    Cantidad: {{ $detalle->cantidad }} - Bs {{ number_format($detalle->precio, 2) }}
                </li>
            @endforeach
        </ul>

        <h5 class="text-end">Total: <strong>Bs {{ number_format($comprobante->total, 2) }}</strong></h5>

        <div class="text-center mt-4">
            <a href="{{ route('comprobantes.ticket', $comprobante->id) }}" class="btn btn-primary" target="_blank">Descargar PDF</a>
            <a href="{{ route('comprobantes.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>
    </div>
</div>
@endsection
