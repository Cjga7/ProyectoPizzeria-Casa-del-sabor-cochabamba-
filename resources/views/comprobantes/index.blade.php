@extends('layouts.master')

@section('title')
    Lista de Comprobantes
@endsection

@section('css')
    <!-- DataTables -->
    <link href="{{ URL::asset('/assets/libs/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    @component('common-components.breadcrumb')
        @slot('pagetitle')
            Comprobantes
        @endslot
        @slot('title')
            Lista de Comprobantes
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Listado de Comprobantes</h4>
                    <a href="{{ route('comprobantes.create') }}" class="btn btn-primary mb-3">Agregar Comprobante</a>
                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pedido</th>
                                <th>Tipo de Comprobante</th>
                                <th>Total (Bs)</th>
                                <th>Fecha</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($comprobantes as $comp)
                                <tr>
                                    <td>{{ $comp->id }}</td>
                                    <td>#{{ $comp->pedido->id }}</td>
                                    <td>{{ $comp->tipo_comprobante }}</td>
                                    <td>{{ number_format($comp->total, 2) }}</td>
                                    <td>{{ $comp->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('comprobantes.show', $comp->id) }}"
                                            class="btn btn-info btn-sm">Ver</a>

                                        <a href="{{ route('comprobantes.ticket', $comp->id) }}" target="_blank"
                                            class="btn btn-secondary btn-sm">
                                            Ticket
                                        </a>
                                        <a href="{{ route('comprobantes.preview', $comp->id) }}"
                                            class="btn btn-outline-secondary btn-sm">
                                            Vista previa
                                        </a>


                                        <form action="{{ route('comprobantes.destroy', $comp->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('¿Estás seguro de eliminar este comprobante?');">Eliminar</button>
                                        </form>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div> <!-- end col -->
    </div> <!-- end row -->

    @if (session('success'))
        <div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-bottom-right" role="document"
                style="position: fixed; bottom: 1rem; right: 1rem; z-index: 1050;">
                <div class="modal-content bg-success text-white">
                    <div class="modal-header border-0">
                        <h5 class="modal-title" id="successModalLabel">¡Éxito!</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        {{ session('success') }}
                    </div>
                </div>
            </div>
        </div>

        <script>
            window.addEventListener('DOMContentLoaded', () => {
                const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            });
        </script>
    @endif
@endsection

@section('script')
    <script src="{{ URL::asset('/assets/libs/datatables/datatables.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/libs/jszip/jszip.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/libs/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/pages/datatables.init.js') }}"></script>
@endsection
