@extends('layouts.master')

@section('title', 'Editar Pedido')

@section('content')
    @component('common-components.breadcrumb')
        @slot('pagetitle') Pedidos @endslot
        @slot('title') Editar Pedido @endslot
    @endcomponent

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('pedidos.update', $pedido->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Mesa:</label>
            <select name="mesa_id" class="form-control" required>
                @foreach($mesas as $mesa)
                    <option value="{{ $mesa->id }}" {{ $pedido->mesa_id == $mesa->id ? 'selected' : '' }}>
                        Mesa {{ $mesa->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Cliente:</label>
            <select name="cliente_id" class="form-control" required>
                @foreach($clientes as $cliente)
                    <option value="{{ $cliente->id }}" {{ $pedido->cliente_id == $cliente->id ? 'selected' : '' }}>
                        {{ $cliente->nombres }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Mesero:</label>
            <select name="usuario_id" class="form-control" required>
                @foreach($usuarios as $usuario)
                    <option value="{{ $usuario->id }}" {{ $pedido->usuario_id == $usuario->id ? 'selected' : '' }}>
                        {{ $usuario->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Estado:</label>
            <select name="estado" class="form-control" required>
                <option value="pendiente" {{ $pedido->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                <option value="finalizado" {{ $pedido->estado == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
            </select>
        </div>

        <h5>Productos</h5>
        <div id="productos-container">
            @foreach ($pedido->detalles as $index => $detalle)
                @php
                    // Detectar si es mitad-mitad por descripción "Mitad: sabor1 / sabor2"
                    $sabor2Id = null;
                    if ($detalle->descripcion && str_starts_with($detalle->descripcion, 'Mitad:')) {
                        $partes = explode('/', $detalle->descripcion);
                        if (count($partes) == 2) {
                            $nombreSabor2 = trim($partes[1]);
                            $prodSabor2 = $productos->firstWhere('nombre', $nombreSabor2);
                            $sabor2Id = $prodSabor2 ? $prodSabor2->id : null;
                        }
                    }
                @endphp
                <div class="row mb-2 producto-item">
                    <div class="col-md-4">
                        <select name="productos[{{ $index }}][sabor1]" class="form-control" required>
                            <option value="">Seleccionar Sabor 1</option>
                            @foreach ($productos as $producto)
                                <option value="{{ $producto->id }}" {{ $detalle->producto_id == $producto->id ? 'selected' : '' }}>
                                    {{ $producto->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select name="productos[{{ $index }}][sabor2]" class="form-control">
                            <option value="">Sin mitad 2</option>
                            @foreach ($productos as $producto)
                                <option value="{{ $producto->id }}" {{ $sabor2Id == $producto->id ? 'selected' : '' }}>
                                    {{ $producto->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="productos[{{ $index }}][cantidad]" value="{{ $detalle->cantidad }}" class="form-control" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm" onclick="eliminarProducto(this)">Eliminar</button>
                    </div>
                </div>
            @endforeach
        </div>

        <button type="button" class="btn btn-success mb-3" onclick="agregarProducto()">Agregar Otro Producto</button>

        <div>
            <button type="submit" class="btn btn-primary">Actualizar Pedido</button>
            <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
@endsection

@section('script')
<script>
    let productoIndex = {{ count($pedido->detalles) }};

    function agregarProducto() {
        const container = document.getElementById('productos-container');
        const newItem = document.createElement('div');
        newItem.classList.add('row', 'mb-2', 'producto-item');

        newItem.innerHTML = `
            <div class="col-md-4">
                <select name="productos[\${productoIndex}][sabor1]" class="form-control" required>
                    <option value="">Seleccionar Sabor 1</option>
                    @foreach ($productos as $producto)
                        <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="productos[\${productoIndex}][sabor2]" class="form-control">
                    <option value="">Sin mitad 2</option>
                    @foreach ($productos as $producto)
                        <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="productos[\${productoIndex}][cantidad]" class="form-control" min="1" value="1" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-sm" onclick="eliminarProducto(this)">Eliminar</button>
            </div>
        `;

        container.appendChild(newItem);
        productoIndex++;
    }

    function eliminarProducto(button) {
        button.closest('.producto-item').remove();
    }
</script>
@endsection
