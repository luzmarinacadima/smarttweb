{{-- filepath: resources/views/pasajeros/edit.blade.php --}}
@extends('adminlte::page')

@section('title', 'Editar Pasajero')
@section('content_header')
    <h1>Editar Pasajero</h1>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-body">
                <form action="{{ route('pasajeros.update', $pasajero) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="form-group">
                        <label for="name">Nombre</label>
                        <input type="text" name="name" class="form-control" required maxlength="100" value="{{ old('name', $pasajero->usuario->name) }}">
                        @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="email">Correo electrónico</label>
                        <input type="email" name="email" class="form-control" required maxlength="100" value="{{ old('email', $pasajero->usuario->email) }}">
                        @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="sexo">Sexo</label>
                        <select name="sexo" class="form-control">
                            <option value="">Sin especificar</option>
                            <option value="M" {{ old('sexo', $pasajero->usuario->sexo)=='M' ? 'selected' : '' }}>Masculino</option>
                            <option value="F" {{ old('sexo', $pasajero->usuario->sexo)=='F' ? 'selected' : '' }}>Femenino</option>
                        </select>
                        @error('sexo') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="password">Nueva contraseña (opcional)</label>
                        <input type="password" name="password" class="form-control" minlength="6">
                        @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar cambios</button>
                        <a href="{{ route('pasajeros.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection