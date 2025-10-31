<!-- File: resources/views/vehiculos/index.blade.php -->
@extends('adminlte::page')

@section('title', 'Vehículos')
@section('content_header')
<h1>Vehículos</h1>
@endsection

@section('content')
<a href="{{ route('vehiculos.create') }}" class="btn btn-success mb-3"><i class="fas fa-plus"></i> Nuevo Vehículo</a>

<div class="card">
    <div class="card-body">
        <table id="vehiculos-table" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Modelo</th>
                    <th>Año</th>
                    <th>Placa</th>
                    <th>Línea</th>
                    <th>Asociación</th>
                    <th>Aprobado</th>
                    <th>Activo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vehiculos as $v)
                <tr>
                    <td>{{ $v->id }}</td>
                    <td>{{ $v->modelo }}</td>
                    <td>{{ $v->año }}</td>
                    <td>{{ $v->placa }}</td>
                    <td>{{ $v->linea->numero ?? '' }}</td>
                    <td>{{ $v->linea->asociacion->nombre ?? '-' }}</td>
                    <td>
                        @if($v->isApproved)
                        <span class="badge badge-success">Sí</span>
                        @else
                        <span class="badge badge-warning">No</span>
                        @endif
                    </td>
                    <td>
                        @if($v->isActive)
                        <span class="badge badge-success">Activo</span>
                        @else
                        <span class="badge badge-secondary">Inactivo</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('vehiculos.show', $v->id) }}" class="btn btn-info btn-sm"><i
                                class="fas fa-eye"></i></a>

                        @if($v->isApproved)
                        <a href="{{ route('vehiculos.edit', $v->id) }}" class="btn btn-warning btn-sm"><i
                                class="fas fa-edit"></i></a>
                        @if(auth()->user()->isAdmin)
                        <form action="{{ route('vehiculos.destroy', $v->id) }}" method="POST"
                            style="display:inline-block" class="delete-form">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                        @endif
                        <form action="{{ route('vehiculos.toggle', $v->id) }}" method="POST"
                            style="display:inline-block;" class="toggle-form">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="btn btn-sm {{ $v->isActive ? 'btn-secondary' : 'btn-success' }}">
                                <i class="fas {{ $v->isActive ? 'fa-ban' : 'fa-check' }}"></i>
                                {{ $v->isActive ? 'Deshabilitar' : 'Habilitar' }}
                            </button>
                        </form>

                        @if($v->isActive)
                        <a href="{{ route('vehiculos.asignarConductor.form', $v->id) }}" class="btn btn-dark btn-sm">
                            <i class="fas fa-user"></i> Asignar Conductor
                        </a>
                        @endif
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
    $('#vehiculos-table').DataTable({
        "responsive": true,
        "autoWidth": false,
        "language": {
            url: "/vendor/datatables/Spanish.json"
        },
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
            timer: 5000,
            timerProgressBar: true,
            customClass: { popup: 'swal2-toast' }
        });
    @endif
});

// Confirmar eliminación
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
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
</script>
@endsection