<!-- File: resources/views/conductores/index.blade.php -->
@extends('adminlte::page')

@section('title', 'Conductores')
@section('content_header')
    <h1>Conductores</h1>
@endsection

@section('content')
<a href="{{ route('conductores.create') }}" class="btn btn-success mb-3"><i class="fas fa-plus"></i> Nuevo Conductor</a>

<div class="card">
    <div class="card-body">
        <table id="conductores-table" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>CI</th>
                    <th>Nro Licencia</th>
                    <th>Asociación</th>
                    <th>Estado</th>
                    <th class="noExport">Acciones</th>
                </tr>
            </thead>
            <tbody>
            @foreach($conductores as $c)
                <tr>
                    <td>{{ $c->id }}</td>
                    <td>{{ $c->usuario->name }}</td>
                    <td>{{ $c->usuario->email }}</td>
                    <td>{{ $c->ci }}</td>
                    <td>{{ $c->nroLicencia }}</td>
                    <td>{{ $c->asociacion->nombre ?? '' }}</td>
                    <td>
                        @if($c->usuario->isActive)
                            <span class="badge badge-success">Activo</span>
                        @else
                            <span class="badge badge-danger">Inactivo</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('conductores.edit', $c->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('conductores.destroy', $c->id) }}" method="POST" class="delete-form" style="display:inline-block">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                        <form action="{{ route('conductores.toggle', $c->id) }}" method="POST" class="toggle-form" style="display:inline-block;">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $c->usuario->isActive ? 'btn-secondary' : 'btn-success' }}">
                                <i class="fas {{ $c->usuario->isActive ? 'fa-ban' : 'fa-check' }}"></i>
                                {{ $c->usuario->isActive ? 'Deshabilitar' : 'Habilitar' }}
                            </button>
                        </form>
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
    $('#conductores-table').DataTable({
        "responsive": true,
        "autoWidth": false,
        "language": {
            url: "/vendor/datatables/Spanish.json"
        },
        "buttons": [
            {
                extend: 'copy',
                exportOptions: { columns: ':not(.noExport)' }
            },
            { extend: 'csv', exportOptions: { columns: ':not(.noExport)' } },
            { extend: 'excel', exportOptions: { columns: ':not(.noExport)' } },
            { extend: 'pdf', exportOptions: { columns: ':not(.noExport)' } },
            { extend: 'print', exportOptions: { columns: ':not(.noExport)' } },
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

// Confirmación para eliminar y habilitar/deshabilitar (igual que con asociaciones)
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
</script>
@endsection
