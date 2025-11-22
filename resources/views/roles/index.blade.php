@extends('layouts.master')

@section('title') Roles @endsection

@section('content')
    @component('common-components.breadcrumb')
        @slot('pagetitle') Gestión @endslot
        @slot('title') Lista de Roles @endslot
    @endcomponent

    <div class="row mb-3">
        <div class="col-12 text-end">
            <a href="{{ route('roles.create') }}" class="btn btn-primary">Crear Rol</a>
        </div>
    </div>

    <div class="row">
        @foreach ($roles as $rol)
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $rol->name }}</h5>
                        <p><strong>Usuarios:</strong> {{ $rol->users->pluck('name')->join(', ') ?: 'Ninguno' }}</p>
                        <a href="{{ route('roles.edit', $rol) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('roles.destroy', $rol) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este rol?')">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
