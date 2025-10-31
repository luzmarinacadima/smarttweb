{{-- filepath: resources/views/retiros/index.blade.php --}}
@extends('adminlte::page')

@section('title', 'Retiros de Asociación')
@section('content_header')
    <h1>Retiros de Asociación</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <table id="retiros-table" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Asociación</th>
                    <th>Monto</th>
                    <th>Tipo</th>
                    <th>Datos Bancarios</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @foreach($retiros as $r)
                <tr>
                    <td>{{ $r->id }}</td>
                    <td>{{ $r->asociacion->nombre ?? '-' }}</td>
                    <td>{{ number_format($r->monto, 2) }}</td>
                    <td>{{ $r->tipoRetiro }}</td>
                    <td>{{ $r->datosBancarios }}</td>
                    <td>{{ $r->fecha }}</td>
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
    $('#retiros-table').DataTable({
        "responsive": true,
        "autoWidth": false,
        "language": { url: "/vendor/datatables/Spanish.json" },
        "buttons": [
            { extend: 'copy' },
            { extend: 'csv' },
            { extend: 'excel' },
            { extend: 'pdf' },
            { extend: 'print' },
            'colvis'
        ],
        "dom": "<'row'<'col-sm-6'B><'col-sm-6'f>>" +
           "<'row'<'col-sm-12'tr>>" +
           "<'row'<'col-sm-5'i><'col-sm-7'p>>"
    });
});
</script>
@endsection