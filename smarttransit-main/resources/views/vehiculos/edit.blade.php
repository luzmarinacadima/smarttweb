{{-- filepath: resources/views/vehiculos/edit.blade.php --}}
@extends('adminlte::page')

@section('title', 'Editar Vehículo')

@section('content_header')
<h1>Editar Vehículo</h1>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-body">
                <form action="{{ route('vehiculos.update', $vehiculo->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="modelo">Modelo</label>
                                <input type="text" name="modelo" class="form-control" required value="{{ old('modelo', $vehiculo->modelo) }}">
                                @error('modelo') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="año">Año</label>
                                <input type="text" name="año" class="form-control" required value="{{ old('año', $vehiculo->año) }}">
                                @error('año') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="placa">Placa</label>
                                <input type="text" name="placa" class="form-control" required value="{{ old('placa', $vehiculo->placa) }}">
                                @error('placa') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="color">Color</label>
                                <input type="text" name="color" class="form-control" value="{{ old('color', $vehiculo->color) }}">
                                @error('color') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="linea_id">Línea</label>
                                <select name="linea_id" class="form-control" required>
                                    @foreach($lineas as $l)
                                    <option value="{{ $l->id }}" {{ old('linea_id', $vehiculo->linea_id)==$l->id ? 'selected' : '' }}>
                                        {{ $l->numero }} &mdash; {{ $l->asociacion->nombre ?? 'Sin asociación' }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('linea_id') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fotoPlaca">Foto de la Placa</label>
                                <input type="file" name="fotoPlaca" class="form-control" accept="image/*" onchange="previewImage(event, 'previewPlaca')">
                                <img id="previewPlaca" class="img-thumbnail mt-2" width="180" style="display:none;">
                                @if($vehiculo->fotoPlaca)
                                    <p class="mt-2 mb-0">Foto actual:</p>
                                    <img src="{{ asset('storage/'.$vehiculo->fotoPlaca) }}" width="140" class="img-thumbnail">
                                @endif
                                @error('fotoPlaca') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="fotoFrontalLateral">Foto Frontal/Lateral</label>
                                <input type="file" name="fotoFrontalLateral" class="form-control" accept="image/*" onchange="previewImage(event, 'previewFrontal')">
                                <img id="previewFrontal" class="img-thumbnail mt-2" width="180" style="display:none;">
                                @if($vehiculo->fotoFrontalLateral)
                                    <p class="mt-2 mb-0">Foto actual:</p>
                                    <img src="{{ asset('storage/'.$vehiculo->fotoFrontalLateral) }}" width="140" class="img-thumbnail">
                                @endif
                                @error('fotoFrontalLateral') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Actualizar</button>
                        <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
function previewImage(event, id) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById(id);
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endsection