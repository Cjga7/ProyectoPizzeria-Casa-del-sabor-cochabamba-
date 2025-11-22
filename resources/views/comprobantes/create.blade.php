@extends('layouts.master')

@section('title')
    Registrar Comprobante
@endsection

@section('content')
    @component('common-components.breadcrumb')
        @slot('pagetitle') Comprobantes @endslot
        @slot('title') Registrar Comprobante @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('comprobantes.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="pedido_id" class="form-label">Pedido</label>
                            <select class="form-select" name="pedido_id" id="pedido_id" required>
                                <option value="">Seleccione un pedido</option>
                                @foreach ($pedidos as $pedido)
                                    <option value="{{ $pedido->id }}"
                                        data-total="{{ $pedido->detalles->sum(fn($d) => $d->cantidad * $d->precio) }}">
                                        Pedido #{{ $pedido->numero }}
                                        - Mesa {{ $pedido->mesa->numero }}
                                        @if($pedido->cliente)
                                            - Cliente: {{ $pedido->cliente->nombres }}
                                        @else
                                            - Cliente: <em>Sin nombre</em>
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="tipo_comprobante" class="form-label">Tipo de Comprobante</label>
                            <select class="form-select" name="tipo_comprobante" required>
                                <option value="">Seleccione tipo</option>
                                <option value="Recibo">Recibo</option>
                                <option value="Factura">Factura</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Total del Pedido (Bs)</label>
                            <input type="text" class="form-control" id="total_mostrado" disabled>
                        </div>

                        <button type="submit" class="btn btn-success">Guardar Comprobante</button>
                        <a href="{{ route('comprobantes.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('pedido_id').addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const total = selected.getAttribute('data-total');
            document.getElementById('total_mostrado').value = total ? parseFloat(total).toFixed(2) : '';
        });
    </script>
@endsection
