{{-- filepath: resources/views/reportes/pasajeros_recargas_admin.blade.php --}}
@extends('adminlte::page')

@section('title', 'Reporte de Pasajeros y Recargas')
@section('content_header')
    <h1>Pasajeros y Recargas</h1>
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('reportes.pasajeros_recargas') }}" class="row g-2">
            <div class="col-md-3">
                <label>Fecha Inicio</label>
                <input type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label>Fecha Fin</label>
                <input type="date" name="fecha_fin" value="{{ request('fecha_fin') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label>Tipo de Pasajero</label>
                <select name="tipo" class="form-control">
                    <option value="">Todos</option>
                    <option value="estudiante" @selected(request('tipo') == 'estudiante')>Estudiante</option>
                    <option value="no" @selected(request('tipo') == 'no')>No Estudiante</option>
                </select>
            </div>
            <div class="col-md-3 mt-4">
                <button type="submit" class="btn btn-success">Filtrar</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table id="pasajeros-table" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Cantidad de Viajes</th>
                    <th>Total Recargado</th>
                    <th>Saldo Actual</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pasajeros as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->usuario->name ?? '' }}</td>
                    <td>{{ $p->isEstudiante ? 'Estudiante' : 'No Estudiante' }}</td>
                    <td>{{ $p->pasajes->count() }}</td>
                    <td>{{ number_format($p->recargas->sum('monto'), 2) }}</td>
                    <td>{{ number_format($p->saldo, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('js')
<script>
$(function () {
    $('#pasajeros-table').DataTable({
        "responsive": true,
        "autoWidth": false,
        "language": { url: "/vendor/datatables/Spanish.json" },
        "buttons": [
            { extend: 'copy' },
            { extend: 'csv' },
            { extend: 'excel' },
            { extend: 'pdf' },
            { extend: 'print' },
            'colvis'
        ],
        "dom": "<'row'<'col-sm-6'B><'col-sm-6'f>>" +
           "<'row'<'col-sm-12'tr>>" +
           "<'row'<'col-sm-5'i><'col-sm-7'p>>"
    });
});
</script>
@endsection