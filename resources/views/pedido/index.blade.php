@extends('layouts.master')

@section('title')
    Pedidos
@endsection

@section('css')
    <link href="{{ URL::asset('/assets/libs/bootstrap/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    @component('common-components.breadcrumb')
        @slot('pagetitle')
            Pedidos
        @endslot
        @slot('title')
            Lista de Pedidos
        @endslot
    @endcomponent

    <div class="row mb-3">
        <div class="col-12 text-end">
            <a href="{{ route('pedidos.create') }}" class="btn btn-primary">Registrar Pedido</a>
        </div>
    </div>

    <div class="row">
        @foreach ($pedidos as $pedido)
            @php
                $estadoClass = match ($pedido->estado) {
                    'pendiente' => 'border-warning',
                    'finalizado' => 'bg-danger text-white',
                    default => 'bg-light',
                };
            @endphp

            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm {{ $estadoClass }}">
                    <div class="card-body">
                        <h5 class="card-title mb-2">
                            Pedido #{{ $pedido->numero }} - Mesa: <span class="text-primary">{{ $pedido->mesa?->nombre ?? 'Sin mesa' }}</span>
                        </h5>

                        <p><strong>Cliente:</strong>
                            {{ $pedido->cliente?->nombres ?? 'Consumidor final' }}
                            {{ $pedido->cliente?->primer_apellido ?? '' }}
                            {{ $pedido->cliente?->segundo_apellido ?? '' }}
                            <br>
                            <strong>Documento:</strong>
                            {{ strtoupper($pedido->cliente?->tipo_documento ?? '') }}
                            {{ $pedido->cliente?->numero_documento ?? '' }}
                        </p>

                        <p class="mb-1"><strong>Mesero:</strong> {{ $pedido->usuario?->name ?? 'Desconocido' }}</p>
                        <p class="mb-1"><strong>Total:</strong> Bs {{ number_format($pedido->total, 2) }}</p>
                        <p class="mb-1"><strong>Fecha:</strong>
                            {{ $pedido->fecha_hora ? \Carbon\Carbon::parse($pedido->fecha_hora)->format('d/m/Y H:i') : 'Sin fecha' }}
                        </p>

                        <hr>
                        <h6>Productos:</h6>
                        <ul class="mb-2" style="max-height: 100px; overflow-y: auto;">
                            @foreach ($pedido->detalles as $detalle)
                                <li>
                                    {{ $detalle->descripcion ?? $detalle->producto?->nombre ?? 'Producto desconocido' }} x {{ $detalle->cantidad }} - Bs {{ number_format($detalle->precio, 2) }}
                                </li>
                            @endforeach
                        </ul>

                        <form action="{{ route('pedidos.cambiarEstado', $pedido->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <select name="estado" onchange="this.form.submit()" class="form-select form-select-sm mt-1">
                                <option value="pendiente" {{ $pedido->estado === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="finalizado" {{ $pedido->estado === 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                            </select>
                        </form>

                        <hr>
                        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#pedidoModal{{ $pedido->id }}">Detalles</button>
                        <a href="{{ route('pedidos.ticket.preview', $pedido->id) }}" target="_blank" class="btn btn-secondary btn-sm">Vista previa Ticket</a>
                        <a href="{{ route('pedidos.edit', $pedido->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('pedidos.destroy', $pedido->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este pedido?')">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Detalles -->
            <div class="modal fade" id="pedidoModal{{ $pedido->id }}" tabindex="-1" aria-labelledby="pedidoModalLabel{{ $pedido->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="pedidoModalLabel{{ $pedido->id }}">Detalles del Pedido</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Número de Pedido:</strong> #{{ $pedido->numero }}</p>
                            <p><strong>Mesa:</strong> {{ $pedido->mesa?->nombre ?? 'Sin mesa' }}</p>

                            <p><strong>Cliente:</strong>
                                {{ $pedido->cliente?->nombres ?? 'Consumidor final' }}
                                {{ $pedido->cliente?->primer_apellido ?? '' }}
                                {{ $pedido->cliente?->segundo_apellido ?? '' }}
                                <br>
                                <strong>Documento:</strong>
                                {{ strtoupper($pedido->cliente?->tipo_documento ?? '') }}
                                {{ $pedido->cliente?->numero_documento ?? '' }}
                            </p>

                            <p><strong>Mesero:</strong> {{ $pedido->usuario?->name ?? 'Desconocido' }}</p>
                            <p class="mb-1"><strong>Fecha:</strong>
                                {{ $pedido->fecha_hora ? \Carbon\Carbon::parse($pedido->fecha_hora)->format('d/m/Y H:i') : 'Sin fecha' }}
                            </p>
                            <p><strong>Total:</strong> Bs {{ number_format($pedido->total, 2) }}</p>
                            <hr>
                            <h5>Productos:</h5>
                            <ul>
                                @foreach ($pedido->detalles as $detalle)
                                    <li>
                                        {{ $detalle->descripcion ?? $detalle->producto?->nombre ?? 'Producto desconocido' }} x {{ $detalle->cantidad }} - Bs {{ number_format($detalle->precio, 2) }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('pedidos.ticket.preview', $pedido->id) }}" target="_blank" class="btn btn-secondary btn-sm">Vista previa Ticket</a>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Fin Modal -->
        @endforeach
    </div>
@endsection

@section('script')
    <script src="{{ URL::asset('/assets/libs/bootstrap/bootstrap.bundle.min.js') }}"></script>
@endsection
