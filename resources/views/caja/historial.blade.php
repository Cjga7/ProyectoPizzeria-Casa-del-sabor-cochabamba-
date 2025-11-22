@extends('layouts.master')

@section('title')
    Historial de Caja
@endsection

@section('css')
    <link href="{{ URL::asset('/assets/libs/datatables/datatables.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('/assets/libs/datatables/buttons.dataTables.min.css') }}" rel="stylesheet" />
@endsection

@section('content')
    @component('common-components.breadcrumb')
        @slot('pagetitle')
            Caja
        @endslot
        @slot('title')
            Historial de Caja
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Historial de Cajas Cerradas</h4>

                    <form method="GET" class="row mb-4">
                        <div class="col-md-3">
                            <label for="usuario_id">Usuario</label>
                            <select name="usuario_id" id="usuario_id" class="form-control">
                                <option value="">Todos</option>
                                @foreach ($usuarios as $usuario)
                                    <option value="{{ $usuario->id }}" {{ request('usuario_id') == $usuario->id ? 'selected' : '' }}>
                                        {{ $usuario->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="desde">Desde</label>
                            <input type="date" name="desde" id="desde" value="{{ request('desde') }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label for="hasta">Hasta</label>
                            <input type="date" name="hasta" id="hasta" value="{{ request('hasta') }}" class="form-control">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">Filtrar</button>
                            <a href="{{ route('caja.historial') }}" class="btn btn-secondary">Limpiar</a>
                        </div>
                    </form>

                    <table id="datatable-buttons" class="table table-bordered table-striped dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Usuario</th>
                                <th>Fecha Apertura</th>
                                <th>Fecha Cierre</th>
                                <th>Monto Inicial</th>
                                <th>Monto Final</th>
                                <th>Ganancia</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cajas as $caja)
                                <tr>
                                    <td>{{ $caja->usuario->name }}</td>
                                    <td>{{ $caja->fecha_apertura }}</td>
                                    <td>{{ $caja->fecha_cierre }}</td>
                                    <td>Bs {{ number_format($caja->monto_inicial, 2) }}</td>
                                    <td>Bs {{ number_format($caja->monto_final, 2) }}</td>
                                    <td>Bs {{ number_format($caja->monto_final - $caja->monto_inicial, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-3">
                        {{ $cajas->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ URL::asset('/assets/libs/datatables/datatables.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/libs/jszip/jszip.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/libs/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/libs/pdfmake/vfs_fonts.js') }}"></script>
    <script src="{{ URL::asset('/assets/libs/datatables/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/libs/datatables/buttons.html5.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/libs/datatables/buttons.print.min.js') }}"></script>

    <script>
        $(document).ready(function () {
            $('#datatable-buttons').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    { extend: 'copy', className: 'btn btn-light' },
                    { extend: 'excel', className: 'btn btn-success' },
                    { extend: 'pdf', className: 'btn btn-danger' },
                    { extend: 'print', className: 'btn btn-info' }
                ],
                language: {
                    url: '{{ URL::asset('/assets/libs/datatables/lang/es.json') }}'
                }
            });
        });
    </script>
@endsection
