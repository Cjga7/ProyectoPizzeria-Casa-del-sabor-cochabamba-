@extends('layouts.master')

@section('title', 'Editar Usuario')

@section('content')
    <div class="container mt-4">
        <div class="card p-4 shadow-sm" style="max-width: 500px; margin: auto;">
            <h4>Editar Usuario</h4>
            <form method="POST" action="{{ route('usuarios.update', $usuario) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nombre</label>
                    <input type="text" name="name" class="form-control" value="{{ $usuario->name }}" required>
                </div>

                <div class="mb-3">
                    <label>Correo</label>
                    <input type="email" name="email" class="form-control" value="{{ $usuario->email }}" required>
                </div>

                <div class="mb-3">
                    <label>Nueva Contraseña (opcional)</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="roles">Roles</label>
                    <select name="roles[]" id="roles" class="form-select @error('roles') is-invalid @enderror" multiple
                        required>
                        @foreach ($roles as $role)
                            <option value="{{ $role->name }}"
                                {{ $usuario->roles->pluck('name')->contains($role->name) ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('roles')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary">Actualizar</button>
                <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </form>
        </div>
    </div>
@endsection
