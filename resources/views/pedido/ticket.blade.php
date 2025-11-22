<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket Pedido #{{ $pedido->numero }}</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            width: 80mm;
            margin: auto;
            font-size: 12px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; display: block; }
        .bold { font-weight: bold; }
        .line { border-top: 1px dashed #000; margin: 8px 0; }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="text-center">
        <h2>La Casa del Sabor</h2>
        <p><strong>Ticket #{{ $pedido->numero }}</strong></p>
    </div>

    <p><strong>Cliente:</strong> {{ $pedido->cliente->nombres ?? 'No registrado' }}</p>
    <p><strong>Mesa:</strong> {{ $pedido->mesa->nombre ?? 'No asignada' }}</p>
    <p><strong>Mesero:</strong> {{ $pedido->usuario->name }}</p>
    <p><strong>Fecha:</strong> {{ $pedido->created_at->format('d/m/Y H:i') }}</p>
    <p><strong>Estado:</strong> {{ ucfirst($pedido->estado) }}</p>

    <div class="line"></div>

    <p class="bold">Detalle:</p>
    @foreach($pedido->detalles as $detalle)
        <p>
            {{ $detalle->cantidad }} x {{ $detalle->descripcion ?? $detalle->producto->nombre ?? 'Producto eliminado' }}<br>
            <span class="text-right">Bs {{ number_format($detalle->precio, 2) }}</span>
        </p>
    @endforeach

    <div class="line"></div>

    <p class="text-right"><strong>Total: Bs {{ number_format($pedido->total, 2) }}</strong></p>

    <div class="text-center">
        <p>¡Gracias por su preferencia!</p>
    </div>

    <div class="text-center no-print" style="margin-top: 10px;">
        <button onclick="window.print()">Imprimir</button>
        <a href="{{ route('pedidos.index') }}">Volver</a>
    </div>

</body>
</html>
