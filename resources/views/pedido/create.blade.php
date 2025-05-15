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
                                <option value="servido" {{ old('estado') == 'servido' ? 'selected' : '' }}>Servido</option>
                                <option value="cancelado" {{ old('estado') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                            </select>
                            @error('estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Productos --}}
                        <h5 class="mt-4">Productos</h5>
                        <div id="productos-container">
                            <div class="producto-item mb-3">
                                <label>Producto</label>
                                <select name="productos[0][producto_id]" class="form-control" required>
                                    <option value="">Seleccionar Producto</option>
                                    @foreach ($productos as $producto)
                                        <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
                                    @endforeach
                                </select>

                                <label class="mt-2">Cantidad</label>
                                <input type="number" name="productos[0][cantidad]" class="form-control" min="1" value="1" required>
                            </div>
                        </div>

                        <button type="button" class="btn btn-success mt-2" onclick="agregarProducto()">Agregar Otro Producto</button>

                        {{-- Submit --}}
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
    <script src="{{ URL::asset('/assets/libs/bootstrap/bootstrap.bundle.min.js') }}"></script>

    <script>
        let productoIndex = 1;
        function agregarProducto() {
            const container = document.getElementById('productos-container');
            const newItem = document.createElement('div');
            newItem.classList.add('producto-item', 'mb-3');

            newItem.innerHTML = `
                <label>Producto</label>
                <select name="productos[${productoIndex}][producto_id]" class="form-control" required>
                    <option value="">Seleccionar Producto</option>
                    @foreach ($productos as $producto)
                        <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
                    @endforeach
                </select>

                <label class="mt-2">Cantidad</label>
                <input type="number" name="productos[${productoIndex}][cantidad]" class="form-control" min="1" value="1" required>
            `;

            container.appendChild(newItem);
            productoIndex++;
        }
    </script>
@endsection
