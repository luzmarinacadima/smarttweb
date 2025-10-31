{{-- filepath: resources/views/verificacion_estudiantes/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Verificación de Estudiantes')
@section('content_header')
<h1>Solicitudes de Verificación de Estudiante</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-striped" id="verificaciones-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pasajero</th>
                    <th>Email</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach($solicitudes as $solicitud)
                <tr>
                    <td>{{ $solicitud->id }}</td>
                    <td>{{ $solicitud->pasajero->usuario->name ?? '-' }}</td>
                    <td>{{ $solicitud->pasajero->usuario->email ?? '-' }}</td>
                    <td>
                        @if($solicitud->isPending)
                        <span class="badge badge-warning">Pendiente</span>
                        @elseif($solicitud->isApproved)
                        <span class="badge badge-success">Aprobada</span>
                        @else
                        <span class="badge badge-danger">Rechazada</span>
                        @endif
                    </td>
                    <td>{{ $solicitud->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('verificacion-estudiantes.show', $solicitud->id) }}"
                            class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i> Ver
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('js')
<script>
    $('#verificaciones-table').DataTable({
        "order": [[0, "desc"]],
        "language": { url: "/vendor/datatables/Spanish.json" }
    });
</script>
@endsection