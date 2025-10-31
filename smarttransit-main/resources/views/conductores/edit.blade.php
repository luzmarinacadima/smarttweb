{{-- filepath: resources/views/conductores/edit.blade.php --}}
@extends('adminlte::page')

@section('title', 'Editar Conductor')

@section('content_header')
    <h1>Editar Conductor</h1>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-body">
                <form action="{{ route('conductores.update', $conductor->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Nombre</label>
                                <input type="text" name="name" class="form-control" required value="{{ old('name', $conductor->usuario->name) }}">
                                @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="email">Correo electrónico</label>
                                <input type="email" name="email" class="form-control" required value="{{ old('email', $conductor->usuario->email) }}">
                                @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="ci">CI</label>
                                <input type="text" name="ci" class="form-control" required value="{{ old('ci', $conductor->ci) }}">
                                @error('ci') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="nroLicencia">Nro de Licencia</label>
                                <input type="text" name="nroLicencia" class="form-control" required value="{{ old('nroLicencia', $conductor->nroLicencia) }}">
                                @error('nroLicencia') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @if(auth()->user()->isAdmin)
                    <div class="form-group">
                        <label for="asociacion_id">Asociación</label>
                        <select name="asociacion_id" class="form-control" required>
                            @foreach($asociaciones as $a)
                                <option value="{{ $a->id }}" @if($a->id == $conductor->asociacion_id) selected @endif>{{ $a->nombre }}</option>
                            @endforeach
                        </select>
                        @error('asociacion_id') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    @elseif(isset($asociacion))
                        <input type="hidden" name="asociacion_id" value="{{ $asociacion->id }}">
                        <div class="alert alert-info">
                            Asociación: <b>{{ $asociacion->nombre }}</b>
                        </div>
                    @endif
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar cambios</button>
                        <a href="{{ route('conductores.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection