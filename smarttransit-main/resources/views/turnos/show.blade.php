{{-- filepath: resources/views/turnos/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Detalle de Turno')
@section('content_header')
    <h1>Detalle de Turno</h1>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('turnos.index') }}" class="btn btn-secondary me-2 mb-2">
        <i class="fas fa-arrow-left"></i> Volver a turnos
    </a>
</div>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th>ID:</th>
                        <td>{{ $turno->id }}</td>
                    </tr>
                    <tr>
                        <th>Inicio:</th>
                        <td>{{ $turno->fechaInicio ? $turno->fechaInicio->format('d/m/Y H:i') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Fin:</th>
                        <td>{{ $turno->fechaFin ? $turno->fechaFin->format('d/m/Y H:i') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Estado:</th>
                        <td>
                            @if($turno->isActive)
                                <span class="badge bg-primary">Activo</span>
                            @else
                                <span class="badge bg-secondary">Finalizado</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Cantidad de pasajes:</th>
                        <td>{{ $turno->cantidadPasaje }}</td>
                    </tr>
                    <tr>
                        <th>Total recaudado:</th>
                        <td>{{ $turno->totalPasaje }}</td>
                    </tr>
                    <tr>
                        <th>Conductor:</th>
                        <td>{{ $turno->conductor->usuario->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Vehículo:</th>
                        <td>
                            @if($turno->vehiculo)
                                {{ $turno->vehiculo->placa ?? '-' }}<br>
                                Marca: {{ $turno->vehiculo->marca ?? '-' }}<br>
                                Línea: {{ $turno->vehiculo->linea->numero ?? '-' }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Ruta:</th>
                        <td>
                            @if($turno->ruta)
                                {{ $turno->ruta->nombre ?? '-' }}<br>
                                Línea: {{ $turno->ruta->linea->numero ?? '-' }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Asociación:</th>
                        <td>
                            @if($turno->vehiculo && $turno->vehiculo->linea && $turno->vehiculo->linea->asociacion)
                                {{ $turno->vehiculo->linea->asociacion->nombre }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection