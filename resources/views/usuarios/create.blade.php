@extends('layouts.master')

@section('title', 'Crear Usuario')

@section('content')
<div class="container mt-4">
    <div class="card p-4 shadow-sm" style="max-width: 500px; margin: auto;">
        <h4>Nuevo Usuario</h4>
        <form method="POST" action="{{ route('usuarios.store') }}">
            @csrf

            <div class="mb-3">
                <label for="name">Nombre</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email">Correo</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password">Contraseña</label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required minlength="6">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')">Ver</button>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation">Repetir Contraseña</label>
                <div class="input-group">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required minlength="6">
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_confirmation')">Ver</button>
                </div>
            </div>
            <div class="mb-3">
    <label for="roles">Roles</label>
    <select name="roles[]" id="roles" class="form-select @error('roles') is-invalid @enderror" multiple required>
        @foreach($roles as $role)
            <option value="{{ $role->name }}" {{ collect(old('roles'))->contains($role->name) ? 'selected' : '' }}>
                {{ $role->name }}
            </option>
        @endforeach
    </select>
    @error('roles')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


            <button class="btn btn-primary">Guardar</button>
            <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
    function togglePassword(id) {
        const input = document.getElementById(id);
        if (input.type === "password") {
            input.type = "text";
        } else {
            input.type = "password";
        }
    }
</script>
@endsection
