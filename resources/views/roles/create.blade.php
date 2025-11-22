@extends('layouts.master')

@section('title') Crear Rol @endsection

@section('content')
    @component('common-components.breadcrumb')
        @slot('pagetitle') Seguridad @endslot
        @slot('title') Crear Rol @endslot
    @endcomponent

    <form action="{{ route('roles.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nombre del Rol</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Permisos:</label>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" id="select_all">
                <label class="form-check-label fw-bold" for="select_all">Seleccionar todos</label>
            </div>

            <div class="row">
                @php
                    $agrupados = $permisos->groupBy(function($permiso) {
                        return explode('.', $permiso->name)[0]; // agrupa por prefijo (ej: usuarios)
                    });
                @endphp

                @foreach($agrupados as $grupo => $permisosGrupo)
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-2">
                            <strong class="text-capitalize">{{ $grupo }}</strong>
                            @foreach($permisosGrupo as $permiso)
                                <div class="form-check">
                                    <input class="form-check-input permiso-checkbox" type="checkbox" name="permissions[]" value="{{ $permiso->name }}" id="permiso_{{ $permiso->id }}">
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

        <button class="btn btn-success">Guardar</button>
        <a href="{{ route('roles.index') }}" class="btn btn-secondary">Volver</a>
    </form>
@endsection

@push('scripts')
<script>
    document.getElementById('select_all').addEventListener('change', function () {
        const checkboxes = document.querySelectorAll('.permiso-checkbox');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });
</script>
@endpush
