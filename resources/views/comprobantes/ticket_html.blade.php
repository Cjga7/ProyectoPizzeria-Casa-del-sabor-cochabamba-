<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket de Venta</title>
    <style>
        body {
            font-family: monospace;
            font-size: 12px;
            margin: 0;
            padding: 10px;
            background: #fff;
        }

        .ticket {
            width: 280px;
            margin: auto;
        }

        h3, p {
            text-align: center;
            margin: 2px 0;
        }

        .info {
            margin-top: 10px;
            font-size: 11px;
        }

        .info p {
            text-align: left;
            margin: 2px 0;
        }

        hr {
            border: none;
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 2px 0;
            font-size: 11px;
        }

        th {
            border-bottom: 1px solid #000;
            text-align: left;
        }

        td:nth-child(2), td:nth-child(3), td:nth-child(4) {
            text-align: right;
        }

        .descripcion {
            font-size: 10px;
            color: #555;
        }

        .total {
            font-weight: bold;
            font-size: 13px;
            text-align: right;
            margin-top: 5px;
        }

        .acciones {
            text-align: center;
            margin-top: 15px;
        }

        .acciones button {
            padding: 6px 10px;
            margin: 3px;
            font-size: 11px;
        }

        @media print {
            .acciones {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="ticket">
        <h3><strong>La Casa del Sabor Pizzería</strong></h3>
        <p>NIT: 123456789</p>
        <p>Av. Juan de la Rosa, Calle Yuracaré</p>
        <p>Tel: 700-00000</p>

        <hr>

        <p><strong>Ticket de Venta</strong></p>

        <div class="info">
            <p><strong>Cliente:</strong> 
                {{ $comprobante->pedido->cliente?->nombres ?? 'Consumidor Final' }}
                {{ $comprobante->pedido->cliente?->primer_apellido ?? '' }}
                {{ $comprobante->pedido->cliente?->segundo_apellido ?? '' }}
            </p>
            <p><strong>Documento:</strong> 
                {{ strtoupper($comprobante->pedido->cliente?->tipo_documento ?? '') }}
                {{ $comprobante->pedido->cliente?->numero_documento ?? '' }}
            </p>
            <p><strong>Teléfono:</strong> {{ $comprobante->pedido->cliente?->telefono ?? 'N/A' }}</p>
            <p><strong>Dirección:</strong> {{ $comprobante->pedido->cliente?->direccion ?? 'N/A' }}</p>
            <p><strong>Mesa:</strong> {{ $comprobante->pedido->mesa?->nombre ?? 'No asignada' }}</p>
            <p><strong>Mesero:</strong> {{ $comprobante->pedido->usuario?->name ?? 'N/A' }}</p>
            <p><strong>Fecha:</strong> 
                {{ $comprobante->pedido->fecha_hora 
                    ? \Carbon\Carbon::parse($comprobante->pedido->fecha_hora)->format('d/m/Y H:i') 
                    : 'Sin fecha' }}
            </p>
        </div>

        <hr>

        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cant</th>
                    <th>P.U.</th>
                    <th>SubT</th>
                </tr>
            </thead>
            <tbody>
                @foreach($comprobante->pedido->detalles as $detalle)
                    <tr>
                        <td colspan="4">
                            {{ $detalle->descripcion ?? $detalle->producto->nombre ?? 'Producto eliminado' }}
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>{{ $detalle->cantidad }}</td>
                        <td>{{ number_format($detalle->precio, 2) }}</td>
                        <td>{{ number_format($detalle->cantidad * $detalle->precio, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <hr>

        <p class="total">Total: Bs {{ number_format($comprobante->total, 2) }}</p>

        <div class="acciones">
            <button onclick="window.print()">🖨 Imprimir</button>
            <button onclick="window.history.back()">↩ Volver</button>
        </div>
    </div>
</body>
</html>
