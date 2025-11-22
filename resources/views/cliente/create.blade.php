@extends('layouts.master')

@section('title')
    Agregar Cliente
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
            Agregar Cliente
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Formulario para agregar cliente</h4>

                    <form method="POST" action="{{ route('clientes.store') }}">
                        @csrf

                        <div class="form-group">
                            <label for="nombres">Nombres</label>
                            <input type="text" class="form-control @error('nombres') is-invalid @enderror" id="nombres"
                                name="nombres" value="{{ old('nombres') }}" required>
                            @error('nombres')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="primer_apellido">Primer Apellido</label>
                            <input type="text" class="form-control @error('primer_apellido') is-invalid @enderror"
                                id="primer_apellido" name="primer_apellido" value="{{ old('primer_apellido') }}" required>
                            @error('primer_apellido')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="segundo_apellido">Segundo Apellido</label>
                            <input type="text" class="form-control @error('segundo_apellido') is-invalid @enderror"
                                id="segundo_apellido" name="segundo_apellido" value="{{ old('segundo_apellido') }}">
                            @error('segundo_apellido')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tipo_documento">Tipo de Documento</label>
                            <select name="tipo_documento" id="tipo_documento"
                                class="form-control @error('tipo_documento') is-invalid @enderror" required>
                                <option value="">-- Seleccione un tipo --</option>
                                <option value="ci" {{ old('tipo_documento') == 'ci' ? 'selected' : '' }}>C.I.</option>
                                <option value="nit" {{ old('tipo_documento') == 'nit' ? 'selected' : '' }}>NIT</option>
                                <option value="carnet_extranjeria"
                                    {{ old('tipo_documento') == 'carnet_extranjeria' ? 'selected' : '' }}>Carnet de
                                    Extranjería</option>
                            </select>
                            @error('tipo_documento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="numero_documento">Número de Documento</label>
                            <input type="text" name="numero_documento" id="numero_documento"
                                class="form-control @error('numero_documento') is-invalid @enderror"
                                value="{{ old('numero_documento') }}" required>
                            @error('numero_documento')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>



                        <div class="form-group">
                            <label for="direccion">Dirección (Opcional)</label>
                            <input type="text" class="form-control @error('direccion') is-invalid @enderror"
                                id="direccion" name="direccion" value="{{ old('direccion') }}">
                            @error('direccion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="pais">País</label>
                            <select class="form-control" id="pais" name="pais" required>
                                <option value="">Seleccione un país</option>
                                <option value="bo" {{ old('pais') == 'bo' ? 'selected' : '' }}>Bolivia</option>
                                <option value="ar" {{ old('pais') == 'ar' ? 'selected' : '' }}>Argentina</option>
                                <option value="cl" {{ old('pais') == 'cl' ? 'selected' : '' }}>Chile</option>
                                <option value="pe" {{ old('pais') == 'pe' ? 'selected' : '' }}>Perú</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="telefono">Teléfono (Opcional)</label>
                            <input type="text" class="form-control @error('telefono') is-invalid @enderror"
                                id="telefono" name="telefono" value="{{ old('telefono') }}" maxlength="15">
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Guardar Cliente</button>
                        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div> <!-- end col -->
    </div> <!-- end row -->

    @if (session('success'))
        <!-- Modal -->
        <div class="modal fade" id="modalSuccess" tabindex="-1" role="dialog" aria-labelledby="modalSuccessLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content bg-success text-white">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalSuccessLabel">¡Éxito!</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        {{ session('success') }}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('script')
    @if (session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                var modal = new bootstrap.Modal(document.getElementById('modalSuccess'));
                modal.show();
            });
        </script>
    @endif

    <script src="{{ URL::asset('/assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/pages/form-advanced.init.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const paisSelect = document.getElementById("pais");
            const telefonoInput = document.getElementById("telefono");

            const reglasTelefono = {
                bo: 8,
                ar: 10,
                cl: 9,
                pe: 9
            };

            function actualizarLimiteTelefono() {
                const pais = paisSelect.value;
                const maxLength = reglasTelefono[pais] || 15;
                telefonoInput.setAttribute("maxlength", maxLength);
                telefonoInput.placeholder = `Máximo ${maxLength} dígitos`;
            }

            paisSelect.addEventListener("change", actualizarLimiteTelefono);

            // Ejecutar al cargar si hay valor seleccionado
            actualizarLimiteTelefono();
        });
    </script>
@endsection
