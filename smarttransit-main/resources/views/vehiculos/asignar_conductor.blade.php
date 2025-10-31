{{-- filepath: resources/views/vehiculos/asignar_conductor.blade.php --}}
@extends('adminlte::page')

@section('title', 'Asignar Conductor')
@section('content_header')
<h1>Asignar Conductor a Vehículo</h1>
@endsection

@section('content')
<div class="mb-3">
    <div class="alert alert-info">
        <strong>Asociación:</strong> {{ $asociacion->nombre }}<br>
        <strong>Línea:</strong> {{ $vehiculo->linea->numero ?? '-' }}<br>
        <strong>Vehículo:</strong> {{ $vehiculo->placa }} ({{ $vehiculo->modelo }}, {{ $vehiculo->año }})
    </div>
</div>
<div class="card">
    <div class="card-body">
        <form action="{{ route('vehiculos.asignarConductor', $vehiculo->id) }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="conductor_id">Conductor</label>
                <select name="conductor_id" id="conductor_id" class="form-control">
                    <option value="">-- Sin conductor --</option>
                    @foreach($conductores as $conductor)
                    <option value="{{ $conductor->id }}" {{ $vehiculo->conductor_id == $conductor->id ? 'selected' : '' }}>
                        {{ $conductor->ci }} - {{ $conductor->usuario->name ?? '' }}
                    </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection