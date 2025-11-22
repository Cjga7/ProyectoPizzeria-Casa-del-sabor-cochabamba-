@extends('layouts.master')

@section('title')
    Crear Pedido
@endsection

@section('css')
    <link href="{{ URL::asset('/assets/libs/bootstrap/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
@component('common-components.breadcrumb')
    @slot('pagetitle') Pedidos @endslot
    @slot('title') Crear Pedido @endslot
@endcomponent

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title">Formulario para crear pedido</h4>

                <form method="POST" action="{{ route('pedidos.store') }}">
                    @csrf

                    {{-- Cliente --}}
                    <div class="form-group mb-3">
                        <label for="cliente_id">Cliente</label>
                        <select class="form-control @error('cliente_id') is-invalid @enderror" id="cliente_id" name="cliente_id">
                            <option value="">Sin cliente</option>
                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->nombres }}
                                </option>
                            @endforeach
                        </select>
                        @error('cliente_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Campos adicionales de cliente (opcional) --}}
                    <div id="campos-cliente" style="display: none;">
                        {{-- Aquí podrías agregar inputs adicionales de cliente si quieres --}}
                    </div>

                    {{-- Mesa --}}
                    <div class="form-group mb-3">
                        <label for="mesa_id">Mesa</label>
                        <select class="form-control @error('mesa_id') is-invalid @enderror" id="mesa_id" name="mesa_id" required>
                            <option value="">Seleccionar Mesa</option>
                            @foreach ($mesas as $mesa)
                                <option value="{{ $mesa->id }}" {{ old('mesa_id') == $mesa->id ? 'selected' : '' }}>
                                    {{ $mesa->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('mesa_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Mesero --}}
                    <div class="form-group mb-3">
                        <label for="usuario_id">Mesero</label>
                        <select class="form-control @error('usuario_id') is-invalid @enderror" id="usuario_id" name="usuario_id" required>
                            <option value="">Seleccionar Mesero</option>
                            @foreach ($usuarios as $usuario)
                                <option value="{{ $usuario->id }}" {{ old('usuario_id') == $usuario->id ? 'selected' : '' }}>
                                    {{ $usuario->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('usuario_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Estado --}}
                    <div class="form-group mb-3">
                        <label for="estado">Estado</label>
                        <select class="form-control @error('estado') is-invalid @enderror" id="estado" name="estado" required>
                            <option value="pendiente" {{ old('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="finalizado" {{ old('estado') == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                        </select>
                        @error('estado')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Productos --}}
                    <h5 class="mt-4">Productos</h5>
                    <div id="productos-container">
                        <div class="producto-item mb-3">
                            {{-- Categoría --}}
                            <label>Categoria</label>
                            <select name="productos[0][categoria]" class="form-control categoria-select" required onchange="cargarProductos(this, 0)">
                                <option value="">Seleccionar Categoría</option>
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                @endforeach
                            </select>

                            {{-- Producto 1 --}}
                            <label class="mt-2">Producto 1</label>
                            <select name="productos[0][sabor1]" class="form-control producto-select" required>
                                <option value="">Seleccionar Producto</option>
                            </select>

                            {{-- Producto 2 (opcional) --}}
                            <label class="mt-2">Producto 2 (opcional)</label>
                            <select name="productos[0][sabor2]" class="form-control producto-select">
                                <option value="">Sin segunda mitad</option>
                            </select>

                            {{-- Cantidad --}}
                            <label class="mt-2">Cantidad</label>
                            <input type="number" name="productos[0][cantidad]" class="form-control" min="1" value="1" required>
                        </div>
                    </div>

                    <button type="button" class="btn btn-success mt-2" onclick="agregarProducto()">Agregar Otro Producto</button>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Guardar Pedido</button>
                        <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
let productoIndex = 1;
let productosPorCategoria = @json($productos->groupBy('categoria_id'));

// Función para agregar más productos
function agregarProducto() {
    const container = document.getElementById('productos-container');
    const newItem = document.createElement('div');
    newItem.classList.add('producto-item', 'mb-3');

    newItem.innerHTML = `
        <label>Categoria</label>
        <select name="productos[${productoIndex}][categoria]" class="form-control categoria-select" required onchange="cargarProductos(this, ${productoIndex})">
            <option value="">Seleccionar Categoría</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
            @endforeach
        </select>

        <label class="mt-2">Producto 1</label>
        <select name="productos[${productoIndex}][sabor1]" class="form-control producto-select" required>
            <option value="">Seleccionar Producto</option>
        </select>

        <label class="mt-2">Producto 2 (opcional)</label>
        <select name="productos[${productoIndex}][sabor2]" class="form-control producto-select">
            <option value="">Sin segunda mitad</option>
        </select>

        <label class="mt-2">Cantidad</label>
        <input type="number" name="productos[${productoIndex}][cantidad]" class="form-control" min="1" value="1" required>
    `;
    container.appendChild(newItem);
    productoIndex++;
}

// Cargar productos por categoría
function cargarProductos(selectCategoria, index) {
    const categoriaId = selectCategoria.value;
    const producto1Select = document.querySelector(`select[name="productos[${index}][sabor1]"]`);
    const producto2Select = document.querySelector(`select[name="productos[${index}][sabor2]"]`);

    producto1Select.innerHTML = `<option value="">Seleccionar Producto</option>`;
    producto2Select.innerHTML = `<option value="">Sin segunda mitad</option>`;

    if (categoriaId && productosPorCategoria[categoriaId]) {
        productosPorCategoria[categoriaId].forEach(p => {
            const option = `<option value="${p.id}">${p.nombre}</option>`;
            producto1Select.innerHTML += option;
            producto2Select.innerHTML += option;
        });
    }
}

// Ocultar campos de cliente si no se selecciona
document.getElementById('cliente_id').addEventListener('change', function() {
    const campos = document.getElementById('campos-cliente');
    campos.style.display = this.value ? 'block' : 'none';
});

// Inicializar la visibilidad al cargar la página
window.addEventListener('load', () => {
    const clienteSelect = document.getElementById('cliente_id');
    document.getElementById('campos-cliente').style.display = clienteSelect.value ? 'block' : 'none';
});
</script>
@endsection
