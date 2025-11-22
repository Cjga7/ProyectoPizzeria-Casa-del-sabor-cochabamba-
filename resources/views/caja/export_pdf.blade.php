<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Cajas</title>
    <style>
        body {
            font-family: "DejaVu Sans", sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th, td {
            border: 1px solid #333;
            padding: 4px;
            text-align: center;
        }

        th {
            background-color: #eee;
        }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Historial de Cajas</h2>
    <table>
        <thead>
            <tr>
                <th>Usuario</th>
                <th>Fecha Apertura</th>
                <th>Monto Inicial</th>
                <th>Fecha Cierre</th>
                <th>Monto Final</th>
                <th>Ganancia</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cajas as $caja)
                <tr>
                    <td>{{ $caja->usuario->name ?? 'N/A' }}</td>
                    <td>{{ $caja->fecha_apertura }}</td>
                    <td>{{ number_format($caja->monto_inicial, 2) }}</td>
                    <td>{{ $caja->fecha_cierre }}</td>
                    <td>{{ number_format($caja->monto_final, 2) }}</td>
                    <td>{{ number_format($caja->monto_final - $caja->monto_inicial, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
