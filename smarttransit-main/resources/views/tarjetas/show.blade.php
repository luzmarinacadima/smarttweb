{{-- filepath: resources/views/tarjetas/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Tarjeta NFC')
@section('content_header')
    <h1>Tarjeta NFC</h1>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('pasajeros.show', $tarjeta->pasajero) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Volver al pasajero
    </a>
</div>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th>UID:</th>
                        <td>{{ $tarjeta->codigo }}</td>
                    </tr>
                    <tr>
                        <th>Estado:</th>
                        <td>
                            <span class="badge {{ $tarjeta->isActive ? 'bg-success' : 'bg-danger' }}">
                                {{ $tarjeta->isActive ? 'Activa' : 'Inactiva' }}
                            </span>
                        </td>
                    </tr>
                </table>
                <div class="mt-3">
                    <a href="{{ route('tarjetas.edit', $tarjeta) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Editar código
                    </a>
                    <form action="{{ route('tarjetas.toggle', $tarjeta) }}" method="POST" class="d-inline toggle-tarjeta-form">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn {{ $tarjeta->isActive ? 'btn-secondary' : 'btn-success' }}">
                            <i class="fas {{ $tarjeta->isActive ? 'fa-ban' : 'fa-check' }}"></i>
                            {{ $tarjeta->isActive ? 'Deshabilitar' : 'Habilitar' }}
                        </button>
                    </form>
                    <form action="{{ route('tarjetas.destroy', $tarjeta) }}" method="POST" class="d-inline delete-tarjeta-form">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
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
$('.toggle-tarjeta-form').on('submit', function(e) {
    e.preventDefault();
    const form = this;
    const isActive = $(form).find('button[type="submit"]').hasClass('btn-secondary');
    Swal.fire({
        title: isActive ? '¿Seguro que quieres deshabilitar la tarjeta?' : '¿Seguro que quieres habilitar la tarjeta?',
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