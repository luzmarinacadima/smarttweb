{{-- filepath: resources/views/reportes/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Reportes')
@section('content_header')
<h1>Reportes</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <ul class="list-group">
            <li class="list-group-item"><a href="{{ route('reportes.recaudacion_actividad') }}">Reporte General de
                    Recaudación y Actividad</a></li>
            <li class="list-group-item"><a href="{{ route('reportes.pasajeros_recargas') }}">Reporte de Pasajeros y Recargas</a></li>
        </ul>
    </div>
</div>
@endsection