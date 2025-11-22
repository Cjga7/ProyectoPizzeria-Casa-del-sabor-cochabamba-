@extends('layouts.master')

@section('title')
    Editar Cliente
@endsection

@section('css')
    <link href="{{ URL::asset('/assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" rel="stylesheet"
        type="text/css" />
@endsection

@section('content')
    @component('common-components.breadcrumb')
        @slot('pagetitle')
            Clientes
        @endslot
        @slot('title')
            Editar Cliente
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Formulario para editar cliente</h4>

                    <form method="POST" action="{{ route('clientes.update', $cliente->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="nombres">Nombres</label>
                            <input type="text" class="form-control @error('nombres') is-invalid @enderror" id="nombres"
                                name="nombres" value="{{ old('nombres', $cliente->nombres) }}" required>
                            @error('nombres')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="primer_apellido">Primer Apellido</label>
                            <input type="text" class="form-control @error('primer_apellido') is-invalid @enderror"
                                id="primer_apellido" name="primer_apellido"
                                value="{{ old('primer_apellido', $cliente->primer_apellido) }}" required>
                            @error('primer_apellido')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="segundo_apellido">Segundo Apellido</label>
                            <input type="text" class="form-control @error('segundo_apellido') is-invalid @enderror"
                                id="segundo_apellido" name="segundo_apellido"
                                value="{{ old('segundo_apellido', $cliente->segundo_apellido) }}">
                            @error('segundo_apellido')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tipo_documento">Tipo de Documento</label>
                            <select class="form-control @error('tipo_documento') is-invalid @enderror" name="tipo_documento"
                                id="tipo_documento" required>
                                <option value="">-- Seleccione tipo de documento --</option>
                                <option value="ci"
                                    {{ old('tipo_documento', $cliente->tipo_documento) == 'ci' ? 'selected' : '' }}>C.I.
                                </option>
                                <option value="nit"
                                    {{ old('tipo_documento', $cliente->tipo_documento) == 'nit' ? 'selected' : '' }}>NIT
                                </option>
                                <option value="carnet_extranjeria"
                                    {{ old('tipo_documento', $cliente->tipo_documento) == 'carnet_extranjeria' ? 'selected' : '' }}>
                                    Carnet de Extranjería</option>
                            </select>
                            @error('tipo_documento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="numero_documento">Número de Documento</label>
                            <input type="text" class="form-control @error('numero_documento') is-invalid @enderror"
                                id="numero_documento" name="numero_documento"
                                value="{{ old('numero_documento', $cliente->numero_documento) }}" required>
                            @error('numero_documento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="form-group">
                            <label for="direccion">Dirección (Opcional)</label>
                            <input type="text" class="form-control @error('direccion') is-invalid @enderror"
                                id="direccion" name="direccion" value="{{ old('direccion', $cliente->direccion) }}">
                            @error('direccion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="pais">País</label>
                            <select class="form-control @error('pais') is-invalid @enderror" name="pais" id="pais"
                                required>
                                <option value="">-- Seleccione un país --</option>
                                <option value="bo" {{ old('pais', $cliente->pais) == 'bo' ? 'selected' : '' }}>Bolivia
                                </option>
                                <option value="ar" {{ old('pais', $cliente->pais) == 'ar' ? 'selected' : '' }}>
                                    Argentina</option>
                                <option value="cl" {{ old('pais', $cliente->pais) == 'cl' ? 'selected' : '' }}>Chile
                                </option>
                                <option value="pe" {{ old('pais', $cliente->pais) == 'pe' ? 'selected' : '' }}>Perú
                                </option>
                            </select>
                            @error('pais')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="telefono">Teléfono (Opcional)</label>
                            <input type="text" class="form-control @error('telefono') is-invalid @enderror"
                                id="telefono" name="telefono" value="{{ old('telefono', $cliente->telefono) }}">
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Actualizar Cliente</button>
                        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ URL::asset('/assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/pages/form-advanced.init.js') }}"></script>
@endsection
