{{-- filepath: resources/views/vehiculos/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Detalle Vehículo')

@section('content_header')
    <h1>Detalle del Vehículo</h1>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Volver a vehículos
    </a>
</div>

<div class="row">
    <div class="col-md-6 d-flex align-items-stretch">
        <div class="card shadow w-100">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-car"></i> Información General
            </div>
            <div class="card-body p-3">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th>Modelo:</th>
                        <td>{{ $vehiculo->modelo }}</td>
                    </tr>
                    <tr>
                        <th>Año:</th>
                        <td>{{ $vehiculo->año }}</td>
                    </tr>
                    <tr>
                        <th>Placa:</th>
                        <td>{{ $vehiculo->placa }}</td>
                    </tr>
                    <tr>
                        <th>Color:</th>
                        <td>{{ $vehiculo->color }}</td>
                    </tr>
                    <tr>
                        <th>Línea:</th>
                        <td>{{ $vehiculo->linea->numero ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Asociación:</th>
                        <td>{{ $vehiculo->linea->asociacion->nombre ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Conductor:</th>
                        <td>
                            @if($vehiculo->conductor)
                                {{ $vehiculo->conductor->ci }} - {{ $vehiculo->conductor->usuario->name ?? '' }}
                            @else
                                <span class="text-muted">Sin conductor asignado</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Estado:</th>
                        <td>
                            @if($vehiculo->isApproved)
                                <span class="badge bg-success">Aprobado</span>
                            @else
                                <span class="badge bg-warning text-dark">Pendiente</span>
                            @endif
                            @if($vehiculo->isActive)
                                <span class="badge bg-primary">Activo</span>
                            @else
                                <span class="badge bg-secondary">Inactivo</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6 d-flex align-items-stretch">
        <div class="card shadow w-100">
            <div class="card-header bg-info text-white">
                <i class="fas fa-images"></i> Fotos del Vehículo
            </div>
            <div class="card-body d-flex justify-content-center align-items-center" style="gap: 10px;">
                <div>
                    <div class="mb-2 text-center"><strong>Placa</strong></div>
                    <img src="{{ asset('storage/'.$vehiculo->fotoPlaca) }}" class="img-fluid rounded shadow-sm" style="max-height:180px;">
                </div>
                <div>
                    <div class="mb-2 text-center"><strong>Frontal/Lateral</strong></div>
                    <img src="{{ asset('storage/'.$vehiculo->fotoFrontalLateral) }}" class="img-fluid rounded shadow-sm" style="max-height:180px;">
                </div>
            </div>
        </div>
    </div>
</div>
@endsection