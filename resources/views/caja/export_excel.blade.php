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
                <td>{{ number_format(($caja->monto_final - $caja->monto_inicial), 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
