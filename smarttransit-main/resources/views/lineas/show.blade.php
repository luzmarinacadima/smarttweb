{{-- filepath: resources/views/lineas/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Detalle Línea')

@section('content_header')
    <h1>Detalle de la Línea</h1>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('lineas.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Volver a líneas
    </a>
    <a href="{{ route('rutas.index', $linea->id) }}" class="btn btn-info">
        <i class="fas fa-route"></i> Ver rutas
    </a>
</div>

<div class="row">
    <div class="col-md-6 d-flex align-items-stretch">
        <div class="card shadow w-100">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-bus"></i> Información de la Línea
            </div>
            <div class="card-body p-3">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th>Número o Nombre:</th>
                        <td>{{ $linea->numero }}</td>
                    </tr>
                    <tr>
                        <th>Hora de Inicio:</th>
                        <td>{{ $linea->horaInicio ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Hora de Fin:</th>
                        <td>{{ $linea->horaFin ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Asociación:</th>
                        <td>{{ $linea->asociacion->nombre ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Creado:</th>
                        <td>{{ $linea->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Actualizado:</th>
                        <td>{{ $linea->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6 d-flex align-items-stretch">
        <div class="card shadow w-100">
            <div class="card-header bg-info text-white">
                <i class="fas fa-image"></i> Foto de la Línea
            </div>
            <div class="card-body text-center d-flex align-items-center justify-content-center" style="min-height:220px;">
                @if($linea->foto)
                    <img src="{{ asset('storage/'.$linea->foto) }}" class="img-fluid rounded shadow-sm" style="max-height:200px;">
                @else
                    <span class="text-muted">Sin foto registrada</span>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection