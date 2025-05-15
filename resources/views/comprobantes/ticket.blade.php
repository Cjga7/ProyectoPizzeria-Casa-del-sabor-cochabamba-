<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Comprobante</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        .ticket {
            width: 230px;
            padding: 10px;
            margin: auto;
        }
        .title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .subtitle {
            margin-bottom: 10px;
        }
        .line {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        table {
            width: 100%;
            font-size: 12px;
            border-collapse: collapse;
        }
        td {
            padding: 2px 0;
        }
        .right {
            text-align: right;
        }
        .left {
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="title">La Casa del Sabor</div>
        <div class="subtitle">Comprobante de Consumo</div>

        <div class="line"></div>

        <div class="left">
            <strong>Comprobante N°:</strong> {{ $comprobante->id }}<br>
            <strong>Pedido N°:</strong> {{ $comprobante->pedido->id }}<br>
            <strong>Fecha:</strong> {{ $comprobante->created_at->format('d/m/Y H:i') }}<br>
            <strong>Mesero:</strong> {{ $comprobante->pedido->usuario->name }}<br>
            <strong>Mesa:</strong> {{ $comprobante->pedido->mesa->numero }}
        </div>

        <div class="line"></div>

        <table>
            <thead>
                <tr>
                    <td><strong>Producto</strong></td>
                    <td class="right"><strong>Total</strong></td>
                </tr>
            </thead>
            <tbody>
                @foreach ($comprobante->pedido->detallePedidos as $detalle)
                    <tr>
                        <td>{{ $detalle->producto->nombre }} x{{ $detalle->cantidad }}</td>
                        <td class="right">{{ number_format($detalle->cantidad * $detalle->precio, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="line"></div>

        <table>
            <tr>
                <td><strong>Total:</strong></td>
                <td class="right"><strong>{{ number_format($comprobante->total, 2) }} Bs</strong></td>
            </tr>
        </table>

        <div class="line"></div>

        <div>¡Gracias por su visita!</div>
    </div>
</body>
</html>
