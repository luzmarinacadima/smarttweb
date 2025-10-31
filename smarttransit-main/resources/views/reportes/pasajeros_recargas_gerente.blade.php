{{-- filepath: resources/views/reportes/pasajeros_recargas_gerente.blade.php --}}
@extends('adminlte::page')

@section('title', 'Reporte de Pasajeros y Recargas')
@section('content_header')
    <h1>Estadísticas de Pasajeros y Recargas</h1>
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
            <div class="col-md-3 mt-4">
                <button type="submit" class="btn btn-success">Filtrar</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Total de Viajes</th>
                    <th>Total de Pasajeros</th>
                    <th>Total Recaudado</th>
                    <th>Promedio Viajes por Pasajero</th>
                    <th>Promedio Monto por Pasajero</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $totalViajes }}</td>
                    <td>{{ $totalPasajeros }}</td>
                    <td>{{ number_format($totalMonto, 2) }}</td>
                    <td>{{ $promedioViajesPorPasajero }}</td>
                    <td>{{ $promedioMontoPorPasajero }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection