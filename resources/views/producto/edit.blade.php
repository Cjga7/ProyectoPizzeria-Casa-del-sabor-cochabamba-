@extends('layouts.master')

@section('title')
    Editar Producto
@endsection

@section('content')
    @component('common-components.breadcrumb')
        @slot('pagetitle') Productos @endslot
        @slot('title') Editar Producto @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0">Editar Producto</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', $producto->nombre) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea name="descripcion" id="descripcion" class="form-control" rows="3" required>{{ old('descripcion', $producto->descripcion) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="precio" class="form-label">Precio (Bs)</label>
                            <input type="number" step="0.01" name="precio" id="precio" class="form-control" value="{{ old('precio', $producto->precio) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="tamano" class="form-label">Tamaño</label>
                            <input type="text" name="tamano" id="tamano" class="form-control" value="{{ old('tamano', $producto->tamano) }}">
                        </div>

                        <div class="mb-3">
                            <label for="categoria_id" class="form-label">Categoría</label>
                            <select name="categoria_id" id="categoria_id" class="form-control" required>
                                <option value="">-- Selecciona una categoría --</option>
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ $producto->categoria_id == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="imagen" class="form-label">Imagen</label>
                            @if ($producto->imagen)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $producto->imagen) }}" class="img-thumbnail" style="max-height: 200px;" alt="Imagen actual del producto">
                                </div>
                            @endif
                            <input type="file" name="imagen" id="imagen" class="form-control">
                            <small class="text-muted">Opcional. Si seleccionas una nueva imagen, se reemplazará la actual.</small>
                        </div>

                        <div class="text-end">
                            <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-warning">Actualizar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
