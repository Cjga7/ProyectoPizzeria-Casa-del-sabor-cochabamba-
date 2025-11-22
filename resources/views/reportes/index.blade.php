@extends('layouts.master')

@section('title', 'Reportes')

@section('css')
    <link href="{{ URL::asset('/assets/libs/bootstrap/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    @component('common-components.breadcrumb')
        @slot('pagetitle') Reportes @endslot
        @slot('title') Reporte de Ventas @endslot
    @endcomponent

    <!-- FILTRO DE FECHAS -->
    <div class="row mb-4">
        <div class="col-md-12">
            <form action="{{ route('reportes.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="fecha_inicio" class="form-label">📅 Fecha Inicio</label>
                    <input type="date" name="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}">
                </div>
                <div class="col-md-4">
                    <label for="fecha_fin" class="form-label">📅 Fecha Fin</label>
                    <input type="date" name="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">🔍 Filtrar</button>
                    <a href="{{ route('reportes.index') }}" class="btn btn-secondary">❌ Limpiar</a>
                </div>
            </form>
        </div>
    </div>

    <!-- GANANCIAS POR MES -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-info">
                <div class="card-header bg-info text-white fw-bold">💰 Ganancias por Mes</div>
                <div class="card-body p-0">
                    <table class="table table-striped m-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mes</th>
                                <th>Total Generado (Bs)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($gananciasMensuales as $mes)
                                <tr>
                                    <td>{{ $mes->mes }}</td>
                                    <td>Bs {{ number_format($mes->total_ganado, 2, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center">Sin datos disponibles para el período.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- PRODUCTO MÁS VENDIDO POR MES -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-success">
                <div class="card-header bg-success text-white fw-bold">🏆 Producto Más Vendido por Mes</div>
                <div class="card-body p-0">
                    <table class="table table-bordered table-hover m-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mes</th>
                                <th>Producto</th>
                                <th>Cantidad Vendida</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($productosPorMes as $mes => $producto)
                                <tr>
                                    <td>{{ $mes }}</td>
                                    <td>{{ $producto->producto }}</td>
                                    <td>{{ $producto->cantidad_total }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">No se encontraron productos vendidos en el rango seleccionado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ URL::asset('/assets/libs/bootstrap/bootstrap.bundle.min.js') }}"></script>
@endsection
