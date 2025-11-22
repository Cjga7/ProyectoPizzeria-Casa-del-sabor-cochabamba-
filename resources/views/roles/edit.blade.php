@extends('layouts.master')

@section('title') Editar Rol @endsection

@section('content')
    @component('common-components.breadcrumb')
        @slot('pagetitle') Gestión @endslot
        @slot('title') Editar Rol @endslot
    @endcomponent

    <div class="row">
        <div class="col-md-10 offset-md-1">
            <form action="{{ route('roles.update', $role) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Nombre del Rol</label>
                    <input type="text" name="name" class="form-control" value="{{ $role->name }}" required>
                </div>

                {{-- Permisos --}}
                <div class="mb-4">
                    <label class="form-label">Permisos:</label>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="select_all">
                        <label class="form-check-label fw-bold" for="select_all">Seleccionar todos</label>
                    </div>

                    <div class="row">
                        @php
                            $agrupados = $permisos->groupBy(function($permiso) {
                                return explode('.', $permiso->name)[0];
                            });
                        @endphp

                        @foreach($agrupados as $grupo => $permisosGrupo)
                            <div class="col-md-4 mb-3">
                                <div class="border rounded p-2">
                                    <strong class="text-capitalize">{{ $grupo }}</strong>
                                    @foreach($permisosGrupo as $permiso)
                                        <div class="form-check">
                                            <input class="form-check-input permiso-checkbox"
                                                type="checkbox"
                                                name="permissions[]"
                                                value="{{ $permiso->name }}"
                                                id="permiso_{{ $permiso->id }}"
                                                {{ $role->hasPermissionTo($permiso->name) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="permiso_{{ $permiso->id }}">
                                                {{ Str::after($permiso->name, '.') }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Usuarios asignados --}}
                <div class="mb-4">
                    <label class="form-label">Asignar Usuarios:</label>
                    <div class="row">
                        @foreach($users as $user)
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox"
                                        name="user_ids[]" value="{{ $user->id }}"
                                        id="user_{{ $user->id }}"
                                        {{ in_array($user->id, $roleUsers) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="user_{{ $user->id }}">
                                        {{ $user->name }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <button class="btn btn-success">Actualizar</button>
                <a href="{{ route('roles.index') }}" class="btn btn-secondary">Volver</a>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Seleccionar todos los permisos
    document.getElementById('select_all').addEventListener('change', function () {
        document.querySelectorAll('.permiso-checkbox').forEach(cb => cb.checked = this.checked);
    });
</script>
@endpush
