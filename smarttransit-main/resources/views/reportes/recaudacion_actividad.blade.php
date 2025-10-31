{{-- filepath: resources/views/reportes/recaudacion_actividad.blade.php --}}
@extends('adminlte::page')

@section('title', 'Reporte General de Recaudación y Actividad')
@section('content_header')
    <h1>Recaudación y Actividad</h1>
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('reportes.recaudacion_actividad') }}" class="row g-2">
            <div class="col-md-2">
                <label>Fecha Inicio</label>
                <input type="date" name="fecha_inicio" value="{{ request('fecha_inicio') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label>Fecha Fin</label>
                <input type="date" name="fecha_fin" value="{{ request('fecha_fin') }}" class="form-control">
            </div>
            <div class="col-md-2">
                <label>Línea</label>
                <select name="linea_id" class="form-control" onchange="this.form.submit()">
                    <option value="">Todas</option>
                    @foreach($lineas as $l)
                        <option value="{{ $l->id }}" @selected(request('linea_id') == $l->id)>{{ $l->numero }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label>Ruta</label>
                <select name="ruta_id" class="form-control">
                    <option value="">Todas</option>
                    @foreach($rutas as $r)
                        <option value="{{ $r->id }}" @selected(request('ruta_id') == $r->id)>{{ $r->descripcion }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label>Conductor</label>
                <select name="conductor_id" class="form-control">
                    <option value="">Todos</option>
                    @foreach($conductores as $c)
                        <option value="{{ $c->id }}" @selected(request('conductor_id') == $c->id)>{{ $c->usuario->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label>Vehículo</label>
                <select name="vehiculo_id" class="form-control">
                    <option value="">Todos</option>
                    @foreach($vehiculos as $v)
                        <option value="{{ $v->id }}" @selected(request('vehiculo_id') == $v->id)>{{ $v->placa }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-12 mt-2">
                <button type="submit" class="btn btn-success">Filtrar</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5>Resumen por Línea</h5>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Línea</th>
                    <th>Cantidad Turnos</th>
                    <th>Cantidad Pasajes</th>
                    <th>Total Recaudado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($resumen as $linea => $datos)
                <tr>
                    <td>{{ $linea }}</td>
                    <td>{{ $datos['cantidad_turnos'] }}</td>
                    <td>{{ $datos['cantidad_pasajes'] }}</td>
                    <td>{{ number_format($datos['total_recaudado'], 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <hr>
        <h5>Detalle de Turnos</h5>
        <table id="turnos-table" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID Turno</th>
                    <th>Ruta</th>
                    <th>Línea</th>
                    <th>Conductor</th>
                    <th>Vehículo</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th>Cantidad Pasajes</th>
                    <th>Total Recaudado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($turnos as $t)
                <tr>
                    <td>{{ $t->id }}</td>
                    <td>{{ $t->ruta->descripcion ?? '' }}</td>
                    <td>{{ $t->ruta->linea->numero ?? '' }}</td>
                    <td>{{ $t->conductor->usuario->name ?? '' }}</td>
                    <td>{{ $t->vehiculo->placa ?? '' }}</td>
                    <td>{{ $t->fechaInicio ? $t->fechaInicio->format('Y-m-d H:i') : '' }}</td>
                    <td>{{ $t->fechaFin ? $t->fechaFin->format('Y-m-d H:i') : '' }}</td>
                    <td>{{ $t->cantidadPasaje ?? $t->pasajes->count() }}</td>
                    <td>{{ number_format($t->totalPasaje ?? $t->pasajes->sum('costo'), 2) }}</td>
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
    $('#turnos-table').DataTable({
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