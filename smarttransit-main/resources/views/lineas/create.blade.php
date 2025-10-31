@extends('adminlte::page')

@section('title', 'Nueva Línea')

@section('content_header')
<h1>Nueva Línea</h1>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-body">
                <form action="{{ route('lineas.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="numero">Número o Nombre de Línea</label>
                        <input type="text" name="numero" class="form-control" required maxlength="20"
                            value="{{ old('numero') }}">
                        @error('numero') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="horaInicio">Hora de Inicio</label>
                        <input type="time" name="horaInicio" class="form-control"
                            value="{{ old('horaInicio', '05:00') }}">
                        @error('horaInicio') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="horaFin">Hora de Fin</label>
                        <input type="time" name="horaFin" class="form-control" value="{{ old('horaFin', '23:00') }}">
                        @error('horaFin') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="asociacion_id">Asociación</label>
                        <select name="asociacion_id" class="form-control" required>
                            <option value="">Seleccione una asociación</option>
                            @foreach($asociaciones as $a)
                            <option value="{{ $a->id }}" {{ old('asociacion_id')==$a->id ? 'selected' : '' }}>
                                {{ $a->nombre }}
                            </option>
                            @endforeach
                        </select>
                        @error('asociacion_id') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="foto">Foto de la Línea (opcional)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                        <img id="foto-preview" src="#" alt="Vista previa" style="display:none;max-width:160px;margin-top:10px;" class="img-thumbnail mb-2">
                        @error('foto') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
                        <a href="{{ route('lineas.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.querySelector('input[name="foto"]');
    const preview = document.getElementById('foto-preview');

    if (input) {
        input.addEventListener('change', function (e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    if (preview) {
                        preview.src = ev.target.result;
                        preview.style.display = 'block';
                    }
                }
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    }
});
</script>
@endsection