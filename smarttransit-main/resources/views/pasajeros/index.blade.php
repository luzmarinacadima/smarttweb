{{-- filepath: resources/views/pasajeros/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Pasajeros')
@section('content_header')
<h1>Pasajeros</h1>
@endsection

@section('content')
<a href="{{ route('pasajeros.create') }}" class="btn btn-success mb-3">
    <i class="fas fa-plus"></i> Nuevo Pasajero
</a>
<div class="card">
    <div class="card-body">
        <table id="pasajeros-table" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Estudiante</th>
                    <th>Activo</th>
                    <th>Tarjeta NFC</th>
                    <th class="noExport">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pasajeros as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->usuario->name ?? '-' }}</td>
                    <td>{{ $p->usuario->email ?? '-' }}</td>
                    <td>
                        @if($p->isEstudiante)
                        <span class="badge bg-success">Sí</span>
                        @elseif($p->solicitudEstudiantePendiente)
                        <span class="badge bg-warning">Pendiente</span>
                        @else
                        <span class="badge bg-secondary">No</span>
                        @endif
                    </td>
                    <td>
                        @if($p->usuario->isActive)
                        <span class="badge bg-success">Activo</span>
                        @else
                        <span class="badge bg-danger">Inactivo</span>
                        @endif
                    </td>
                    <td>
                        @if($p->tarjeta)
                        <span class="badge bg-success">Sí</span>
                        @else
                        <span class="badge bg-secondary">No</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('pasajeros.show', $p) }}" class="btn btn-primary btn-sm"><i
                                class="fas fa-eye"></i> Ver</a>
                        <a href="{{ route('pasajeros.edit', $p) }}" class="btn btn-warning btn-sm"><i
                                class="fas fa-edit"></i></a>
                        <form action="{{ route('pasajeros.toggle', $p) }}" method="POST" class="toggle-form d-inline">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="btn btn-sm {{ $p->usuario->isActive ? 'btn-secondary' : 'btn-success' }}">
                                <i class="fas {{ $p->usuario->isActive ? 'fa-ban' : 'fa-check' }}"></i>
                                {{ $p->usuario->isActive ? 'Deshabilitar' : 'Habilitar' }}
                            </button>
                        </form>
                        <form action="{{ route('pasajeros.destroy', $p) }}" method="POST" class="delete-form d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                        <a href="{{ $p->tarjeta ? route('tarjetas.show', $p->tarjeta) : route('tarjetas.create', ['pasajero' => $p->id]) }}"
                            class="btn btn-primary btn-sm">
                            {{ $p->tarjeta ? 'Gestionar Tarjeta' : 'Registrar Tarjeta' }}
                        </a>
                        @if(!$p->isEstudiante && !$p->solicitudEstudiantePendiente)
                        <a href="{{ route('pasajeros.estudiante', $p) }}" class="btn btn-success btn-sm">Hacer
                            estudiante</a>
                        @elseif($p->solicitudEstudiantePendiente)
                        <a href="{{ route('verificacion-estudiantes.show', $p->solicitudEstudiantePendiente->id) }}"
                            class="btn btn-info btn-sm">Ver solicitud</a>
                        @endif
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
    $(function () {
    $('#pasajeros-table').DataTable({
        "responsive": true,
        "autoWidth": false,
        "language": { url: "/vendor/datatables/Spanish.json" },
        "buttons": [
            { extend: 'copy', exportOptions: { columns: ':not(.noExport)' }},
            { extend: 'csv', exportOptions: { columns: ':not(.noExport)' }},
            { extend: 'excel', exportOptions: { columns: ':not(.noExport)' }},
            { extend: 'pdf', exportOptions: { columns: ':not(.noExport)' }},
            { extend: 'print', exportOptions: { columns: ':not(.noExport)' }},
            'colvis'
        ],
        "dom": "<'row'<'col-sm-6'B><'col-sm-6'f>>" +
           "<'row'<'col-sm-12'tr>>" +
           "<'row'<'col-sm-5'i><'col-sm-7'p>>"
    });

    @if(session('success'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            customClass: { popup: 'swal2-toast' }
        });
    @endif

    @if(session('error'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: '{{ session('error') }}',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            customClass: { popup: 'swal2-toast' }
        });
    @endif
});

// Confirmar eliminación pasajero
$('.delete-form').on('submit', function(e) {
    e.preventDefault();
    const form = this;
    Swal.fire({
        title: '¿Seguro que quieres eliminar?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) { form.submit(); }
    });
});

// Confirmar eliminación tarjeta
$('.delete-tarjeta-form').on('submit', function(e) {
    e.preventDefault();
    const form = this;
    Swal.fire({
        title: '¿Seguro que quieres eliminar la tarjeta?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) { form.submit(); }
    });
});

// Confirmar toggle activo/inactivo
$('.toggle-form').on('submit', function(e) {
    e.preventDefault();
    const form = this;
    const isActive = $(form).find('button[type="submit"]').hasClass('btn-secondary');
    Swal.fire({
        title: isActive ? '¿Seguro que quieres deshabilitar?' : '¿Seguro que quieres habilitar?',
        icon: isActive ? 'warning' : 'question',
        showCancelButton: true,
        confirmButtonColor: isActive ? '#d33' : '#28a745',
        cancelButtonColor: '#3085d6',
        confirmButtonText: isActive ? 'Sí, deshabilitar' : 'Sí, habilitar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) { form.submit(); }
    });
});

// Confirmar toggle estudiante
$('.toggle-estudiante-form').on('submit', function(e) {
    e.preventDefault();
    const form = this;
    Swal.fire({
        title: '¿Seguro que quieres quitar la condición de estudiante?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, quitar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) { form.submit(); }
    });
});

// Confirmar toggle tarjeta
$('.toggle-tarjeta-form').on('submit', function(e) {
    e.preventDefault();
    const form = this;
    const isActive = $(form).find('button[type="submit"]').hasClass('btn-warning');
    Swal.fire({
        title: isActive ? '¿Seguro que quieres desactivar la tarjeta?' : '¿Seguro que quieres activar la tarjeta?',
        icon: isActive ? 'warning' : 'question',
        showCancelButton: true,
        confirmButtonColor: isActive ? '#d33' : '#28a745',
        cancelButtonColor: '#3085d6',
        confirmButtonText: isActive ? 'Sí, desactivar' : 'Sí, activar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) { form.submit(); }
    });
});
</script>
@endsection