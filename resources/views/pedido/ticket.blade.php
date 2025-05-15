<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ticket del Pedido</title>
</head>
<body>
    <h1>Ticket del Pedido #{{ $pedido->id }}</h1>
    <p><strong>Cliente:</strong> {{ $pedido->cliente->nombres ?? 'No registrado' }}</p>
    <p><strong>Mesa:</strong> {{ $pedido->mesa->nombre ?? 'No asignada' }}</p>
    <p><strong>Mesero:</strong> {{ $pedido->usuario->name }}</p>
    <p><strong>Estado:</strong> {{ ucfirst($pedido->estado) }}</p>

    <h3>Productos</h3>
    <ul>
        @foreach($pedido->detalles as $detalle)
            <li>{{ $detalle->producto->nombre }} - Cantidad: {{ $detalle->cantidad }}</li>
        @endforeach
    </ul>
</body>
</html>
