@extends('layouts.master')

@section('title', 'Inicio')

@section('content')
    @component('common-components.breadcrumb')
        @slot('pagetitle') Sistema de Pedidos @endslot
        @slot('title') Panel de Control @endslot
    @endcomponent

    <div class="row">
        @php
            $tarjetas = [
                ['titulo' => 'Total Generado', 'icono' => '💰', 'cantidad' => $totalVentas ?? 0, 'formato' => fn($v) => 'Bs '.number_format($v, 2, ',', '.'), 'color' => 'primary', 'ruta' => route('reportes.index')],
                ['titulo' => 'Pedidos', 'icono' => '🧾', 'cantidad' => $totalPedidos ?? 0, 'color' => 'success', 'ruta' => route('pedidos.index')],
                ['titulo' => 'Clientes', 'icono' => '👥', 'cantidad' => $totalClientes ?? 0, 'color' => 'info', 'ruta' => route('clientes.index')],
                ['titulo' => 'Productos', 'icono' => '🍕', 'cantidad' => $totalProductos ?? 0, 'color' => 'warning', 'ruta' => route('productos.index')],
            ];
        @endphp

        @foreach ($tarjetas as $card)
            <div class="col-md-6 col-xl-3 mb-4">
                <a href="{{ $card['ruta'] }}" class="text-decoration-none" title="Ver {{ $card['titulo'] }}">
                    <div class="card border-{{ $card['color'] }} h-100 shadow-sm">
                        <div class="card-body text-center">
                            <h5 class="text-muted">{{ $card['icono'] }} {{ $card['titulo'] }}</h5>
                            <h3 class="text-dark">
                                @if (isset($card['formato']))
                                    {{ $card['formato']($card['cantidad']) }}
                                @else
                                    {{ $card['cantidad'] }}
                                @endif
                            </h3>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Ventas por Mes</h4>
                </div>
                <div class="card-body">
                    @php
                        $labels = $ventasMesLabels ?? [];
                        $data = $ventasMesData ?? [];
                    @endphp

                    @if(count($labels) > 0)
                        <canvas id="ventasPorMesChart" height="120"></canvas>
                    @else
                        <p class="text-center text-muted">No hay datos de ventas para mostrar.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@if(!empty($ventasMesLabels) && count($ventasMesLabels) > 0)
<script>
    const ctx = document.getElementById('ventasPorMesChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($ventasMesLabels),
            datasets: [{
                label: 'Ventas (Bs)',
                data: @json($ventasMesData),
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => 'Bs ' + value.toLocaleString()
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: context => 'Bs ' + context.parsed.y.toLocaleString()
                    }
                }
            }
        }
    });
</script>
@endif
@endpush
