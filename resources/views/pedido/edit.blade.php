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
                <option value="servido" {{ $pedido->estado == 'servido' ? 'selected' : '' }}>Servido</option>
                <option value="pagado" {{ $pedido->estado == 'pagado' ? 'selected' : '' }}>Pagado</option>
            </select>
        </div>

        <h5>Productos</h5>
        <div id="productos-container">
            @foreach ($pedido->detalles as $index => $detalle)
                <div class="row mb-2">
                    <div class="col-md-6">
                        <select name="productos[{{ $index }}][producto_id]" class="form-control" required>
                            @foreach ($productos as $producto)
                                <option value="{{ $producto->id }}" {{ $detalle->producto_id == $producto->id ? 'selected' : '' }}>
                                    {{ $producto->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="number" name="productos[{{ $index }}][cantidad]" value="{{ $detalle->cantidad }}" class="form-control" min="1" required>
                    </div>
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Pedido</button>
        <a href="{{ route('pedidos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
