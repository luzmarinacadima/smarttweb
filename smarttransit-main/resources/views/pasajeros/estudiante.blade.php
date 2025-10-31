{{-- filepath: resources/views/pasajeros/estudiante.blade.php --}}
@extends('adminlte::page')

@section('title', 'Hacer Estudiante')
@section('content_header')
    <h1>Registrar como Estudiante</h1>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-body">
                <form action="{{ route('pasajeros.hacerEstudiante', $pasajero) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="fotoCarnet">Comprobante de estudiante</label>
                        <input type="file" name="fotoCarnet" class="form-control" accept="image/*" required>
                        <img id="fotoCarnet-preview" src="#" alt="Vista previa" style="display:none;max-width:160px;" class="img-thumbnail mb-2">
                        @error('fotoCarnet') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-success"><i class="fas fa-user-graduate"></i> Registrar como estudiante</button>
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
    const preview = document.getElementById('fotoCarnet-preview');
    if (input) {
        input.addEventListener('change', function (e) {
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