{{-- File: resources/views/lineas/edit.blade.php --}}
@extends('adminlte::page')

@section('title', 'Editar Línea')

@section('content_header')
<h1>Editar Línea</h1>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-body">
                <form action="{{ route('lineas.update', $linea->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="form-group">
                        <label for="numero">Número o Nombre de Línea</label>
                        <input type="text" name="numero" class="form-control" required maxlength="20"
                            value="{{ old('numero', $linea->numero) }}">
                        @error('numero') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="horaInicio">Hora de Inicio</label>
                        <input type="time" name="horaInicio" class="form-control"
                            value="{{ old('horaInicio', $linea->horaInicio) }}">
                        @error('horaInicio') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="horaFin">Hora de Fin</label>
                        <input type="time" name="horaFin" class="form-control"
                            value="{{ old('horaFin', $linea->horaFin) }}">
                        @error('horaFin') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="asociacion_id">Asociación</label>
                        <select name="asociacion_id" class="form-control" required>
                            <option value="">Seleccione una asociación</option>
                            @foreach($asociaciones as $a)
                            <option value="{{ $a->id }}" @if(old('asociacion_id', $linea->asociacion_id) == $a->id)
                                selected @endif>
                                {{ $a->nombre }}
                            </option>
                            @endforeach
                        </select>
                        @error('asociacion_id') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="foto">Foto de la Línea (opcional)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                        <div class="mt-2">
                            <img id="foto-preview" src="{{ $linea->foto ? asset('storage/'.$linea->foto) : '#' }}"
                                alt="Vista previa" style="max-width:160px;{{ $linea->foto ? '' : 'display:none;' }}"
                                class="img-thumbnail mb-2">
                        </div>
                        @error('foto') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar
                            cambios</button>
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