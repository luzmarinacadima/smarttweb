{{-- File: resources\views\lineas\index.blade.php--}}
@extends('adminlte::page')

@section('title', 'Líneas')
@section('content_header')
<h1>Líneas</h1>
@endsection

@section('content')
@auth
@if(auth()->user()->isAdmin)
<a href="{{ route('lineas.create') }}" class="btn btn-success mb-3"><i class="fas fa-plus"></i> Nueva Línea</a>
@endif
@endauth

<div class="card">
    <div class="card-body">
        <table id="lineas-table" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Número</th>
                    <th>Hora Inicio</th>
                    <th>Hora Fin</th>
                    <th>Asociación</th>
                    <th class="noExport">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lineas as $l)
                <tr>
                    <td>{{ $l->id }}</td>
                    <td>{{ $l->numero }}</td>
                    <td>{{ $l->horaInicio }}</td>
                    <td>{{ $l->horaFin }}</td>
                    <td>{{ $l->asociacion->nombre ?? '' }}</td>
                    <td>
                        <a href="{{ route('lineas.show', $l->id) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i> Ver
                        </a>
                        <a href="{{ route('rutas.index', $l->id) }}" class="btn btn-info btn-sm"><i
                                class="fas fa-route"></i> Ver rutas</a>
                        @if(auth()->user()->isAdmin)
                        <a href="{{ route('lineas.edit', $l->id) }}" class="btn btn-warning btn-sm"><i
                                class="fas fa-edit"></i></a>
                        <form action="{{ route('lineas.destroy', $l->id) }}" method="POST" class="delete-form"
                            style="display:inline-block">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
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
    $('#lineas-table').DataTable({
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
</script>
@endsection