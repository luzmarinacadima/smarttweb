<!-- File: resources/views/asociaciones/index.blade.php -->
@extends('adminlte::page')

@section('title', 'Asociaciones')
@section('content_header')
<h1>Asociaciones</h1>
@endsection

@section('content')
<a href="{{ route('asociaciones.create') }}" class="btn btn-success mb-3">
    <i class="fas fa-plus"></i> Nueva Asociación
</a>

<div class="card">
    <div class="card-body">
        <table id="asociaciones-table" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Ubicación</th>
                    <th>Saldo</th>
                    <th>Gerente</th>
                    <th>Email Gerente</th>
                    <th>Activo</th>
                    <th class="noExport">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($asociaciones as $a)
                <tr>
                    <td>{{ $a->id }}</td>
                    <td>{{ $a->nombre }}</td>
                    <td>{{ $a->ubicacion }}</td>
                    <td>{{ number_format($a->saldo, 2) }} Bs</td>
                    <td>{{ $a->gerente->usuario->name ?? 'No asignado' }}</td>
                    <td>{{ $a->gerente->usuario->email ?? '' }}</td>
                    <td>
                        @if($a->isActive)
                        <span class="badge bg-success">Activo</span>
                        @else
                        <span class="badge bg-danger">Inactivo</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('asociaciones.show', $a->id) }}" class="btn btn-info btn-sm"><i
                                class="fas fa-eye"></i></a>
                        <a href="{{ route('asociaciones.edit', $a->id) }}" class="btn btn-warning btn-sm"><i
                                class="fas fa-edit"></i></a>
                        <form action="{{ route('asociaciones.destroy', $a->id) }}" method="POST" class="delete-form"
                            style="display:inline-block">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                        <form action="{{ route('asociaciones.toggle', $a->id) }}" method="POST" class="toggle-form"
                            style="display:inline-block;">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="btn btn-sm {{ $a->isActive ? 'btn-secondary' : 'btn-success' }}">
                                <i class="fas {{ $a->isActive ? 'fa-ban' : 'fa-check' }}"></i>
                                {{ $a->isActive ? 'Deshabilitar' : 'Habilitar' }}
                            </button>
                        </form>
                        <a href="{{ route('asociaciones.retirar.form', $a->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-money-bill-wave"></i>
                            Retirar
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
    $(function () {
    $('#asociaciones-table').DataTable({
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