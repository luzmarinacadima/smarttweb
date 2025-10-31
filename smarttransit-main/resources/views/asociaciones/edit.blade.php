<!-- resources/views/asociaciones/edit.blade.php -->
@extends('adminlte::page')

@section('title', 'Editar Asociación')

@section('content_header')
    <h1>Editar Asociación</h1>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-body">
                <form action="{{ route('asociaciones.update', $asociacion->id) }}" method="POST" id="form-asociacion">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="nombre">Nombre de la Asociación</label>
                        <input type="text" name="nombre" class="form-control" required value="{{ old('nombre', $asociacion->nombre) }}">
                        @error('nombre')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="ubicacion">Ubicación</label>
                        <input type="text" name="ubicacion" class="form-control" value="{{ old('ubicacion', $asociacion->ubicacion) }}">
                        @error('ubicacion')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <hr>
                    <h5 class="mb-2 mt-4">Asignar Gerente</h5>
                    <div class="form-group">
                        <label>¿Cómo desea asignar el gerente?</label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gerente_option" id="select_gerente" value="select"
                                {{ old('gerente_option', 'select') == 'select' ? 'checked' : '' }}>
                            <label class="form-check-label" for="select_gerente">Escoger existente</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gerente_option" id="create_gerente" value="create"
                                {{ old('gerente_option') == 'create' ? 'checked' : '' }}>
                            <label class="form-check-label" for="create_gerente">Crear nuevo</label>
                        </div>
                    </div>

                    <div id="gerente-select" class="form-group">
                        <label for="gerente_id">Gerente existente</label>
                        <select name="gerente_id" id="gerente_id" class="form-control">
                            <option value="">-- Seleccione un gerente --</option>
                            @foreach($gerentes as $gerente)
                                <option value="{{ $gerente->id }}"
                                    @if(old('gerente_id', $asociacion->gerente_id) == $gerente->id) selected @endif>
                                    {{ $gerente->usuario->name }} ({{ $gerente->usuario->email }}) - CI: {{ $gerente->ci }}
                                </option>
                            @endforeach
                        </select>
                        @error('gerente_id')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <div id="gerente-create" class="border p-3 mb-3" style="display:none;">
                        <div class="form-group">
                            <label for="nombre_gerente">Nombre del Gerente</label>
                            <input type="text" name="nombre_gerente" class="form-control" value="{{ old('nombre_gerente') }}">
                            @error('nombre_gerente')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="email_gerente">Email del Gerente</label>
                            <input type="email" name="email_gerente" class="form-control" value="{{ old('email_gerente') }}">
                            @error('email_gerente')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="ci">CI del Gerente</label>
                            <input type="text" name="ci" class="form-control" value="{{ old('ci') }}">
                            @error('ci')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <hr>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Actualizar</button>
                        <a href="{{ route('asociaciones.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(function () {
    $('input[name="gerente_option"]').change(function() {
        if ($(this).val() === 'select') {
            $('#gerente-select').show();
            $('#gerente-create').hide();
        } else {
            $('#gerente-select').hide();
            $('#gerente-create').show();
        }
    });
    // Inicia con la opción por defecto
    $('input[name="gerente_option"]:checked').trigger('change');
});
</script>
@endsection