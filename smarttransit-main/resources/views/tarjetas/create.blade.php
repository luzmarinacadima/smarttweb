{{-- filepath: resources/views/tarjetas/create.blade.php --}}
@extends('adminlte::page')

@section('title', 'Registrar Tarjeta NFC')
@section('content_header')
    <h1>Registrar Tarjeta NFC</h1>
@endsection

@section('content')
<div class="mb-3">
    <a href="{{ route('pasajeros.show', $pasajero) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Volver al pasajero
    </a>
</div>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body">
                <form action="{{ route('tarjetas.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="pasajero_id" value="{{ $pasajero->id }}">
                    <div class="form-group">
                        <label for="codigo">Código UID de la tarjeta</label>
                        <input type="text" name="codigo" class="form-control" required maxlength="50" autofocus>
                        @error('codigo') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Registrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection