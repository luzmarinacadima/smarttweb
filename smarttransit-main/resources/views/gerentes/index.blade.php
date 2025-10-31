<!-- resources/views/gerentes/index.blade.php -->
@extends('adminlte::page')

@section('title', 'Gerentes')
@section('content_header')
    <h1>Gerentes</h1>
@endsection

@section('content')
<a href="{{ route('gerentes.create') }}" class="btn btn-success mb-3">
    <i class="fas fa-plus"></i> Nuevo Gerente
</a>
<div class="card">
    <div class="card-body">
        <table id="gerentes-table" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>CI</th>
                    <th>Asociación</th>
                    <th>Estado</th>
                    <th class="noExport">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($gerentes as $g)
                <tr>
                    <td>{{ $g->id }}</td>
                    <td>{{ $g->usuario->name ?? '-' }}</td>
                    <td>{{ $g->usuario->email ?? '-' }}</td>
                    <td>{{ $g->ci }}</td>
                    <td>{{ $g->asociacion->nombre ?? '-' }}</td>
                    <td>
                        @if($g->usuario->isActive)
                            <span class="badge badge-success">Habilitado</span>
                        @else
                            <span class="badge badge-danger">Deshabilitado</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('gerentes.edit', $g->id) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('gerentes.destroy', $g->id) }}" method="POST" class="delete-form" style="display:inline-block">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                        <form action="{{ route('gerentes.toggle', $g->id) }}" method="POST" class="toggle-form" style="display:inline-block;">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $g->usuario->isActive ? 'btn-secondary' : 'btn-success' }}">
                                <i class="fas {{ $g->usuario->isActive ? 'fa-ban' : 'fa-check' }}"></i>
                                {{ $g->usuario->isActive ? 'Deshabilitar' : 'Habilitar' }}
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
    $('#gerentes-table').DataTable({
        "responsive": true,
        "autoWidth": false,
        "language": {
            url: "/vendor/datatables/Spanish.json"
        },
        "buttons": [
            {
                extend: 'copy',
                exportOptions: {
                    columns: ':not(.noExport)'
                }
            },
            {
                extend: 'csv',
                exportOptions: {
                    columns: ':not(.noExport)'
                }
            },
            {
                extend: 'excel',
                exportOptions: {
                    columns: ':not(.noExport)'
                }
            },
            {
                extend: 'pdf',
                exportOptions: {
                    columns: ':not(.noExport)'
                }
            },
            {
                extend: 'print',
                exportOptions: {
                    columns: ':not(.noExport)'
                }
            },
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
            customClass: {
                popup: 'swal2-toast'
            }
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
            customClass: {
                popup: 'swal2-toast'
            }
        });
    @endif
});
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
        if (result.isConfirmed) {
            form.submit();
        }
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
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
</script>
@endsection
