{{-- filepath: resources/views/tarjetas/edit.blade.php --}}
@extends('adminlte::page')

@section('title', 'Editar Tarjeta NFC')
@section('content_header')
    <h1>Editar Tarjeta NFC</h1>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('tarjetas.show', $tarjeta) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Volver a la tarjeta
    </a>
</div>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body">
                <form action="{{ route('tarjetas.update', $tarjeta) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="codigo">Código UID de la tarjeta</label>
                        <input type="text" name="codigo" class="form-control" required maxlength="50" value="{{ old('codigo', $tarjeta->codigo) }}">
                        @error('codigo') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection