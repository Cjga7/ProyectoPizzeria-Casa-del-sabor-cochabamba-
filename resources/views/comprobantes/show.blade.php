@extends('layouts.master')

@section('title')
    Detalle del Comprobante
@endsection

@section('content')
    @component('common-components.breadcrumb')
        @slot('pagetitle') Comprobantes @endslot
        @slot('title') Detalle del Comprobante @endslot
    @endcomponent

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Información del Comprobante</h4>

                    <div class="mb-3">
                        <strong>ID:</strong> {{ $comprobante->id }}
                    </div>

                    <div class="mb-3">
                        <strong>Pedido:</strong> #{{ $comprobante->pedido->id }} (Mesa {{ $comprobante->pedido->mesa->numero }})
                    </div>

                    <div class="mb-3">
                        <strong>Tipo de Comprobante:</strong> {{ $comprobante->tipo_comprobante }}
                    </div>

                    <div class="mb-3">
                        <strong>Total:</strong> Bs {{ number_format($comprobante->total, 2) }}
                    </div>

                    <div class="mb-3">
                        <strong>Fecha de Emisión:</strong> {{ $comprobante->created_at->format('d/m/Y H:i') }}
                    </div>

                    <a href="{{ route('comprobantes.index') }}" class="btn btn-primary">Volver a la lista</a>
                </div>
            </div>
        </div>
    </div>
@endsection
