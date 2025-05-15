@extends('layouts.master')

@section('title')
    Mesas
@endsection

@section('css')
    <link href="{{ URL::asset('/assets/libs/bootstrap/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    @component('common-components.breadcrumb')
        @slot('pagetitle') Mesas @endslot
        @slot('title') Lista de Mesas @endslot
    @endcomponent

    <div class="row mb-3">
        <div class="col-12 text-end">
            <a href="{{ route('mesas.create') }}" class="btn btn-primary">Agregar Mesa</a>
        </div>
    </div>

    <div class="row">
        @foreach ($mesas as $mesa)
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Mesa: {{ $mesa->nombre }}</h5>
                        <p class="card-text"><strong>Capacidad:</strong> {{ $mesa->capacidad }} personas</p>
                        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#mesaModal{{ $mesa->id }}">Ver Detalles</button>
                        <a href="{{ route('mesas.edit', $mesa->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('mesas.destroy', $mesa->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar esta mesa?');">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Detalles -->
            <div class="modal fade" id="mesaModal{{ $mesa->id }}" tabindex="-1" aria-labelledby="mesaModalLabel{{ $mesa->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="mesaModalLabel{{ $mesa->id }}">Detalles de la Mesa</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Nombre:</strong> {{ $mesa->nombre }}</p>
                            <p><strong>Capacidad:</strong> {{ $mesa->capacidad }} personas</p>
                            <p><strong>Creado:</strong> {{ $mesa->created_at->format('d/m/Y H:i') }}</p>
                            <p><strong>Última Actualización:</strong> {{ $mesa->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('mesas.edit', $mesa->id) }}" class="btn btn-warning">Editar</a>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Fin Modal -->
        @endforeach
    </div>

    @if(session('success'))
        <div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-bottom-right" role="document" style="position: fixed; bottom: 1rem; right: 1rem; z-index: 1050;">
                <div class="modal-content bg-success text-white">
                    <div class="modal-header border-0">
                        <h5 class="modal-title" id="successModalLabel">¡Éxito!</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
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
@endsection

@section('script')
    <script src="{{ URL::asset('/assets/libs/bootstrap/bootstrap.bundle.min.js') }}"></script>
@endsection
