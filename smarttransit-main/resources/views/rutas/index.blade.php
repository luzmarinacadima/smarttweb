{{-- filepath: resources/views/rutas/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Rutas de la Línea ' . $linea->numero)
@section('content_header')
<h1>Rutas de la Línea {{ $linea->numero }}</h1>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('lineas.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver a
        líneas</a>
    <a href="{{ route('rutas.create', ['linea_id' => $linea->id]) }}" class="btn btn-success"><i
            class="fas fa-plus"></i> Nueva Ruta</a>
</div>

<div class="card">
    <div class="card-body">
        <table id="rutas-table" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Descripción</th>
                    <th>Longitud (m)</th>
                    <th>Frecuencia (min)</th>
                    <th>Duración (min)</th>
                    <th>Sentido</th>
                    <th class="noExport">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($linea->rutas as $ruta)
                <tr>
                    <td>{{ $ruta->id }}</td>
                    <td>{{ $ruta->descripcion }}</td>
                    <td>{{ $ruta->longitud }}</td>
                    <td>{{ $ruta->frecuencia }}</td>
                    <td>{{ $ruta->duracionRecorrido }}</td>
                    <td>{{ ucfirst($ruta->sentido) }}</td>
                    <td>
                        <a href="{{ route('rutas.show', $ruta->id) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i> Ver detalles
                        </a>
                        <a href="{{ route('rutas.edit', $ruta->id) }}" class="btn btn-warning btn-sm"><i
                                class="fas fa-edit"></i></a>
                        <form action="{{ route('rutas.destroy', $ruta->id) }}" method="POST"
                            class="delete-form d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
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
    $('#rutas-table').DataTable({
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