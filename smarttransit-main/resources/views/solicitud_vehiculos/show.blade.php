{{-- filepath: resources/views/solicitud_vehiculos/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Detalle de Solicitud de Vehículo')
@section('content_header')
<h1>Detalle de Solicitud de Vehículo</h1>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('solicitud-vehiculos.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Volver a solicitudes
    </a>
</div>
<div class="card">
    <div class="card-body">
        <h5 class="mb-3">Datos de la Solicitud</h5>
        <ul class="list-group mb-3">
            <li class="list-group-item"><strong>ID:</strong> {{ $solicitud->id }}</li>
            <li class="list-group-item"><strong>Tipo:</strong> <span class="badge badge-info">{{
                    ucfirst($solicitud->tipoSolicitud) }}</span></li>
            <li class="list-group-item"><strong>Estado:</strong>
                @if($solicitud->isPending)
                <span class="badge badge-warning">Pendiente</span>
                @elseif($solicitud->isApproved)
                <span class="badge badge-success">Aprobada</span>
                @else
                <span class="badge badge-danger">Rechazada</span>
                @endif
            </li>
            <li class="list-group-item"><strong>Fecha:</strong> {{ $solicitud->created_at->format('d/m/Y H:i') }}</li>
            <li class="list-group-item"><strong>Observación:</strong> {{ $solicitud->observacion ?? '-' }}</li>
        </ul>

        <h5 class="mb-3">Datos del Vehículo</h5>
        @if($solicitud->vehiculo)
        <ul class="list-group mb-3">
            <li class="list-group-item"><strong>Placa:</strong> {{ $solicitud->vehiculo->placa }}</li>
            <li class="list-group-item"><strong>Modelo:</strong> {{ $solicitud->vehiculo->modelo }}</li>
            <li class="list-group-item"><strong>Línea:</strong> {{ $solicitud->vehiculo->linea->numero ?? '-' }}</li>
            <li class="list-group-item"><strong>Asociación:</strong> {{ $solicitud->vehiculo->asociacion->nombre ?? '-'
                }}</li>
        </ul>
        @else
        <ul class="list-group mb-3">
            <li class="list-group-item"><strong>Placa:</strong> {{ $solicitud->placa ?? '-' }}</li>
            <li class="list-group-item"><strong>Modelo:</strong> {{ $solicitud->modelo ?? '-' }}</li>
            <li class="list-group-item"><strong>Línea:</strong> {{ $solicitud->linea_nombre ?? '-' }}</li>
            <li class="list-group-item"><strong>Asociación:</strong> {{ $solicitud->asociacion_nombre ?? '-' }}</li>
        </ul>
        @endif

        <h5 class="mb-3">Fotos</h5>
        <div class="row">
            @if($solicitud->fotoPlacaNueva)
            <div class="col-md-4 mb-2">
                <div class="card">
                    <div class="card-header p-2"><strong>Foto Placa Nueva</strong></div>
                    <img src="{{ asset('storage/'.$solicitud->fotoPlacaNueva) }}" class="img-fluid p-2"
                        alt="Foto Placa Nueva">
                </div>
            </div>
            @endif

            @if($solicitud->fotoFrontalLateralNueva)
            <div class="col-md-4 mb-2">
                <div class="card">
                    <div class="card-header p-2"><strong>Foto Frontal/Lateral Nueva</strong></div>
                    <img src="{{ asset('storage/'.$solicitud->fotoFrontalLateralNueva) }}" class="img-fluid p-2"
                        alt="Foto Frontal/Lateral Nueva">
                </div>
            </div>
            @endif
        </div>

        @if(auth()->user()->isAdmin && $solicitud->isPending)
        <div class="mt-4">
            <form action="{{ route('solicitud-vehiculos.aprobar', $solicitud->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success" onclick="return confirm('¿Aprobar esta solicitud?')">
                    <i class="fas fa-check"></i> Aprobar
                </button>
            </form>
            <button class="btn btn-danger" data-toggle="modal" data-target="#rechazarModal">
                <i class="fas fa-times"></i> Rechazar
            </button>
        </div>
        <!-- Modal para rechazar -->
        <div class="modal fade" id="rechazarModal" tabindex="-1" role="dialog" aria-labelledby="rechazarModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form action="{{ route('solicitud-vehiculos.rechazar', $solicitud->id) }}" method="POST">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="rechazarModalLabel">Rechazar Solicitud</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="observacion">Motivo del rechazo</label>
                                <textarea name="observacion" id="observacion" class="form-control" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">Rechazar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection