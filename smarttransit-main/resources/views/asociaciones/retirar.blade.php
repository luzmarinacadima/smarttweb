<!-- resources/views/asociaciones/retirar.blade.php -->
@extends('adminlte::page')

@section('title', 'Retirar Saldo Asociación')
@section('content_header')
    <h1>Retirar Saldo de {{ $asociacion->nombre }}</h1>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body">
                <form action="{{ route('asociaciones.retirar', $asociacion->id) }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label>Saldo actual:</label>
                        <span class="badge badge-info" style="font-size:1.1em;">
                            {{ number_format($asociacion->saldo, 2) }} Bs
                        </span>
                    </div>
                    <div class="form-group">
                        <label for="monto">Monto a retirar</label>
                        <input type="number" step="0.01" min="0.01" max="{{ $asociacion->saldo }}" class="form-control"
                            name="monto" required value="{{ old('monto') }}">
                        @error('monto')
                        <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="tipoRetiro">Tipo de retiro</label>
                        <select name="tipoRetiro" id="tipoRetiro" class="form-control" required>
                            <option value="">Seleccione...</option>
                            <option value="efectivo" {{ old('tipoRetiro') == 'efectivo' ? 'selected' : '' }}>Efectivo</option>
                            <option value="deposito" {{ old('tipoRetiro') == 'deposito' ? 'selected' : '' }}>Depósito bancario</option>
                            <option value="qr" {{ old('tipoRetiro') == 'qr' ? 'selected' : '' }}>QR</option>
                        </select>
                        @error('tipoRetiro')
                        <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group" id="datosBancariosGroup" style="display:none;">
                        <label for="datosBancarios">Datos bancarios</label>
                        <input type="text" class="form-control" name="datosBancarios" id="datosBancarios" maxlength="255" value="{{ old('datosBancarios') }}">
                        @error('datosBancarios')
                        <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-warning"><i class="fas fa-minus"></i> Retirar</button>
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
    document.getElementById('tipoRetiro').addEventListener('change', function() {
        const tipo = this.value;
        const datosGroup = document.getElementById('datosBancariosGroup');
        if (tipo === 'deposito' || tipo === 'qr') {
            datosGroup.style.display = '';
            document.getElementById('datosBancarios').required = true;
        } else {
            datosGroup.style.display = 'none';
            document.getElementById('datosBancarios').required = false;
        }
    });
    // Mostrar campo si ya había error y se quedó seleccionado
    window.addEventListener('DOMContentLoaded', function() {
        const tipo = document.getElementById('tipoRetiro').value;
        if (tipo === 'deposito' || tipo === 'qr') {
            document.getElementById('datosBancariosGroup').style.display = '';
            document.getElementById('datosBancarios').required = true;
        }
    });
</script>
@endsection