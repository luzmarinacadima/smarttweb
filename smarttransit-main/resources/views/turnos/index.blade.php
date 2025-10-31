{{-- filepath: resources/views/turnos/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Turnos')
@section('content_header')
    <h1>Turnos</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <table id="turnos-table" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Inicio</th>
                    <th>Fin</th>
                    <th>Estado</th>
                    <th>Cant. Pasajes</th>
                    <th>Línea</th>
                    <th>Conductor</th>
                    <th class="noExport">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($turnos as $t)
                <tr>
                    <td>{{ $t->id }}</td>
                    <td>{{ $t->fechaInicio ? $t->fechaInicio->format('d/m/Y H:i') : '-' }}</td>
                    <td>{{ $t->fechaFin ? $t->fechaFin->format('d/m/Y H:i') : '-' }}</td>
                    <td>
                        @if($t->isActive)
                            <span class="badge bg-primary">Activo</span>
                        @else
                            <span class="badge bg-secondary">Finalizado</span>
                        @endif
                    </td>
                    <td>{{ $t->cantidadPasaje }}</td>
                    <td>{{ $t->vehiculo->linea->numero ?? '-' }}</td>
                    <td>{{ $t->conductor->usuario->name ?? '-' }}</td>
                    <td>
                        <a href="{{ route('turnos.show', $t->id) }}" class="btn btn-primary btn-sm">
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
$(function () {
    $('#turnos-table').DataTable({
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
</script>
@endsection