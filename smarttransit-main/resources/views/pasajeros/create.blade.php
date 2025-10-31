{{-- filepath: resources/views/pasajeros/create.blade.php --}}
@extends('adminlte::page')

@section('title', 'Nuevo Pasajero')
@section('content_header')
<h1>Registrar Pasajero</h1>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-body">
                <form action="{{ route('pasajeros.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="name">Nombre</label>
                        <input type="text" name="name" class="form-control" required maxlength="100"
                            value="{{ old('name') }}">
                        @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="email">Correo electrónico</label>
                        <input type="email" name="email" class="form-control" required maxlength="100"
                            value="{{ old('email') }}">
                        @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="sexo">Sexo</label>
                        <select name="sexo" class="form-control">
                            <option value="">Sin especificar</option>
                            <option value="M" {{ old('sexo')=='M' ? 'selected' : '' }}>Masculino</option>
                            <option value="F" {{ old('sexo')=='F' ? 'selected' : '' }}>Femenino</option>
                        </select>
                        @error('sexo') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                        @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="fotoCarnet">Comprobante de estudiante (opcional)</label>
                        <input type="file" name="fotoCarnet" class="form-control" accept="image/*">
                        <img id="fotoCarnet-preview" src="#" alt="Vista previa" style="display:none;max-width:160px;"
                            class="img-thumbnail mb-2">
                        @error('fotoCarnet') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
                        <a href="{{ route('pasajeros.index') }}" class="btn btn-secondary">Cancelar</a>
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
    const input = document.querySelector('input[name="fotoCarnet"]');
    if (input) {
        input.addEventListener('change', function (e) {
            const previewId = 'fotoCarnet-preview';
            let preview = document.getElementById(previewId);
            if (!preview) {
                preview = document.createElement('img');
                preview.id = previewId;
                preview.className = 'img-thumbnail mt-2 mb-2';
                preview.style.maxWidth = '160px';
                input.parentNode.appendChild(preview);
            }
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    preview.src = ev.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    }
});
</script>
@endsection