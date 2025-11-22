@extends('layouts.master')

@section('title')
    Caja
@endsection

@section('css')
    <link href="{{ URL::asset('/assets/libs/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    @component('common-components.breadcrumb')
        @slot('pagetitle')
            Caja
        @endslot
        @slot('title')
            Gestión de Caja
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @php
                        // Caja abierta global (sin importar qué usuario la abrió)
                        $caja = \App\Models\Caja::with('usuario')->where('estado', 'abierta')->first();
                    @endphp

                    @if ($caja)
                        <h4 class="card-title">Caja Abierta</h4>
                        <p><strong>Fecha de Apertura:</strong> {{ $caja->fecha_apertura }}</p>
                        <p><strong>Usuario que abrió la caja:</strong> {{ $caja->usuario->name ?? 'Desconocido' }}</p>
                        <p><strong>Monto Inicial:</strong> Bs {{ number_format($caja->monto_inicial, 2) }}</p>

                        @php
                            // Ganancia global de todos los pedidos asociados a la caja
                            $ganancia = \App\Models\Pedido::where('caja_id', $caja->id)
                                ->where('estado', 'finalizado')
                                ->sum('total');
                        @endphp

                        <p><strong>Ganancia Actual:</strong> Bs {{ number_format($ganancia, 2) }}</p>
                        <p><strong>Monto Final Estimado:</strong> Bs {{ number_format($caja->monto_inicial + $ganancia, 2) }}</p>

                        {{-- Solo permitir cerrar la caja al usuario que la abrió --}}
                        @if(auth()->id() === $caja->usuario_id)
                            <form action="{{ route('caja.cerrar') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger mt-3">Cerrar Caja</button>
                            </form>
                        @endif
                    @else
                        <h4 class="card-title">Apertura de Caja</h4>
                        <form action="{{ route('caja.abrir') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="monto_inicial" class="form-label">Monto Inicial (Bs)</label>
                                <input type="number" name="monto_inicial" step="0.01" class="form-control"
                                    id="monto_inicial" placeholder="Ingrese el monto inicial" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Abrir Caja</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de Éxito --}}
    @if (session('success'))
        <div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-bottom-right" role="document"
                style="position: fixed; bottom: 1rem; right: 1rem; z-index: 1050;">
                <div class="modal-content bg-success text-white">
                    <div class="modal-header border-0">
                        <h5 class="modal-title" id="successModalLabel">¡Éxito!</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        {{ session('success') }}
                    </div>
                </div>
            </div>
        </div>
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            });
        </script>
    @endif

    {{-- Modal de Error --}}
    @if (session('error'))
        <div class="modal fade" id="errorModal" tabindex="-1" role="dialog" aria-labelledby="errorModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-bottom-right" role="document"
                style="position: fixed; bottom: 1rem; right: 1rem; z-index: 1050;">
                <div class="modal-content bg-danger text-white">
                    <div class="modal-header border-0">
                        <h5 class="modal-title" id="errorModalLabel">Error</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        {{ session('error') }}
                    </div>
                </div>
            </div>
        </div>
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                const errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
                errorModal.show();
            });
        </script>
    @endif

    {{-- Modal de Advertencia: Caja no abierta --}}
    @if (session('error_caja'))
        <div class="modal fade" id="modalCajaNoAbierta" tabindex="-1" role="dialog" aria-labelledby="modalCajaNoAbiertaLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-warning">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title" id="modalCajaNoAbiertaLabel">Caja no abierta</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        {{ session('error_caja') }}
                    </div>
                    <div class="modal-footer">
                        <a href="{{ route('caja.index') }}" class="btn btn-primary">Ir a abrir caja</a>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                const modal = new bootstrap.Modal(document.getElementById('modalCajaNoAbierta'));
                modal.show();
            });
        </script>
    @endif
@endsection

@section('script')
    <script src="{{ URL::asset('/assets/libs/datatables/datatables.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/pages/datatables.init.js') }}"></script>
@endsection
