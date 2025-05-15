@extends('layouts.master')

@section('title')
    Productos
@endsection

@section('css')
    <link href="{{ URL::asset('/assets/libs/bootstrap/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    @component('common-components.breadcrumb')
        @slot('pagetitle') Productos @endslot
        @slot('title') Lista de Productos @endslot
    @endcomponent

    <div class="row mb-3">
        <div class="col-12 text-end">
            <a href="{{ route('productos.create') }}" class="btn btn-primary">Agregar Producto</a>
        </div>
    </div>

    <div class="row">
        @foreach ($productos as $producto)
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm">
                    @if ($producto->imagen)
                        <img src="{{ asset('storage/' . $producto->imagen) }}" class="card-img-top" alt="Imagen del producto" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <span class="text-muted">Sin imagen</span>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $producto->nombre }}</h5>
                        <p class="card-text text-truncate">{{ $producto->descripcion }}</p>
                        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#productoModal{{ $producto->id }}">Ver Detalles</button>
                        <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este producto?');">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal de detalles -->
            <div class="modal fade" id="productoModal{{ $producto->id }}" tabindex="-1" aria-labelledby="productoModalLabel{{ $producto->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="productoModalLabel{{ $producto->id }}">{{ $producto->nombre }}</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-5">
                                    @if ($producto->imagen)
                                        <img src="{{ asset('storage/' . $producto->imagen) }}" class="img-fluid rounded" alt="Imagen del producto">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                                            <span class="text-muted">Sin imagen</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-7">
                                    <p><strong>Descripción:</strong> {{ $producto->descripcion }}</p>
                                    <p><strong>Precio:</strong> Bs. {{ number_format($producto->precio, 2) }}</p>
                                    <p><strong>Tamaño:</strong> {{ $producto->tamano }}</p>
                                    <p><strong>Categoría:</strong> {{ $producto->categoria->nombre ?? 'Sin categoría' }}</p>
                                    <p><strong>Registrado:</strong> {{ $producto->created_at->format('d/m/Y H:i') }}</p>
                                    <p><strong>Última Actualización:</strong> {{ $producto->updated_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-warning">Editar</a>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Fin del Modal -->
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
            window.addEventListener('DOMContentLoaded', (event) => {
                const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            });
        </script>
    @endif
@endsection

@section('script')
    <script src="{{ URL::asset('/assets/libs/bootstrap/bootstrap.bundle.min.js') }}"></script>
@endsection
