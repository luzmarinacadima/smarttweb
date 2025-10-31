{{-- filepath: resources/views/pasajeros/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Detalle de Pasajero')
@section('content_header')
    <h1>Detalle de Pasajero</h1>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('pasajeros.index') }}" class="btn btn-secondary me-2 mb-2">
        <i class="fas fa-arrow-left"></i> Volver a pasajeros
    </a>
    @if($pasajero->tarjeta)
        <a href="{{ route('tarjetas.show', $pasajero->tarjeta) }}" class="btn btn-primary me-2 mb-2">
            <i class="fas fa-credit-card"></i> Gestionar Tarjeta
        </a>
    @else
        <a href="{{ route('tarjetas.create', ['pasajero' => $pasajero->id]) }}" class="btn btn-success me-2 mb-2">
            <i class="fas fa-plus"></i> Registrar Tarjeta
        </a>
    @endif
    @if($pasajero->solicitudEstudiantePendiente)
        <a href="{{ route('verificacion-estudiantes.show', $pasajero->solicitudEstudiantePendiente->id) }}" class="btn btn-info me-2 mb-2">
            <i class="fas fa-eye"></i> Ver solicitud de estudiante
        </a>
    @endif
</div>
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th>Nombre:</th>
                        <td>{{ $pasajero->usuario->name }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $pasajero->usuario->email }}</td>
                    </tr>
                    <tr>
                        <th>Sexo:</th>
                        <td>
                            @if($pasajero->usuario->sexo === 'M')
                                Masculino
                            @elseif($pasajero->usuario->sexo === 'F')
                                Femenino
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Saldo:</th>
                        <td>{{ $pasajero->saldo }}</td>
                    </tr>
                    <tr>
                        <th>Activo:</th>
                        <td>
                            @if($pasajero->usuario->isActive)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-danger">Inactivo</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Estudiante:</th>
                        <td>
                            @if($pasajero->isEstudiante)
                                <span class="badge bg-success">Sí</span>
                                @if($pasajero->fotoCarnet)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/'.$pasajero->fotoCarnet) }}"
                                             alt="Comprobante estudiante"
                                             class="img-thumbnail"
                                             style="max-width: 220px;">
                                    </div>
                                @endif
                            @elseif($pasajero->solicitudEstudiantePendiente)
                                <span class="badge bg-warning">Pendiente</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Tarjeta NFC:</th>
                        <td>
                            @if($pasajero->tarjeta)
                                UID: <b>{{ $pasajero->tarjeta->codigo }}</b>
                                <span class="badge {{ $pasajero->tarjeta->isActive ? 'bg-success' : 'bg-danger' }} ms-2">
                                    {{ $pasajero->tarjeta->isActive ? 'Activa' : 'Inactiva' }}
                                </span>
                            @else
                                <span class="badge bg-secondary">No asignada</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection