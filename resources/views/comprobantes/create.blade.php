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
                            <select class="form-select" name="pedido_id" required>
                                <option value="">Seleccione un pedido</option>
                                @foreach ($pedidos as $pedido)
                                    <option value="{{ $pedido->id }}">Pedido #{{ $pedido->id }} - Mesa {{ $pedido->mesa->numero }}</option>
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
                            <label for="total" class="form-label">Total (Bs)</label>
                            <input type="number" step="0.01" name="total" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-success">Guardar Comprobante</button>
                        <a href="{{ route('comprobantes.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
