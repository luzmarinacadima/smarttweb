{{-- file: resources/views/rutas/show.blade.php --}}
@extends('adminlte::page')

@section('title', 'Detalle de Ruta')
@section('content_header')
    <h1>Detalle de Ruta</h1>
@endsection

@section('content')
<div class="container-fluid">
    <div class="mb-3">
        <a href="{{ route('rutas.index', $ruta->linea_id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a rutas
        </a>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-5">
                    <div class="card bg-light shadow-sm mb-3">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-info-circle"></i> Información de la Ruta</h5>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <strong>Línea:</strong>
                                <span class="badge badge-primary">{{ $ruta->linea->numero }}</span>
                            </li>
                            <li class="list-group-item">
                                <strong>Descripción:</strong>
                                <span class="text-muted">{{ $ruta->descripcion }}</span>
                            </li>
                            <li class="list-group-item">
                                <strong>Longitud:</strong>
                                <span class="badge badge-info">{{ $ruta->longitud }} m</span>
                            </li>
                            <li class="list-group-item">
                                <strong>Frecuencia:</strong>
                                <span class="badge badge-success">{{ $ruta->frecuencia }} min</span>
                            </li>
                            <li class="list-group-item">
                                <strong>Duración:</strong>
                                <span class="badge badge-warning">{{ $ruta->duracionRecorrido }} min</span>
                            </li>
                            <li class="list-group-item">
                                <strong>Sentido:</strong>
                                <span class="badge badge-secondary text-capitalize">{{ $ruta->sentido }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <i class="fas fa-map-marked-alt"></i> Mapa de la Ruta
                        </div>
                        <div class="card-body p-0">
                            <div id="map" style="height: 450px; width: 100%; border-radius: 8px;"></div>
                        </div>
                        <div class="card-footer small text-muted">
                            <i class="fas fa-map-pin text-success"></i> Inicio &nbsp;
                            <i class="fas fa-map-pin text-danger"></i> Fin
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<style>
    #map { min-height: 450px; width: 100%; }
</style>
@endsection

@section('js')
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    let puntos = @json($ruta->puntos->sortBy('orden')->values()->map(function($p) {
        return [$p->latitud, $p->longitud];
    }));

    let map = L.map('map').setView(puntos.length ? puntos[0] : [-17.7833, -63.1821], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    if (puntos.length > 1) {
        L.polyline(puntos, {color: 'blue', weight: 5}).addTo(map);
        map.fitBounds(puntos);
    }

    // Iconos personalizados para inicio y fin
    const iconInicio = L.icon({
        iconUrl: 'https://cdn.jsdelivr.net/gh/pointhi/leaflet-color-markers@master/img/marker-icon-green.png',
        shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
        iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
    });
    const iconFin = L.icon({
        iconUrl: 'https://cdn.jsdelivr.net/gh/pointhi/leaflet-color-markers@master/img/marker-icon-red.png',
        shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
        iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
    });

    // Marcador de inicio
    if (puntos.length > 0) {
        L.marker(puntos[0], {icon: iconInicio}).addTo(map).bindPopup('Inicio');
    }
    // Marcador de fin
    if (puntos.length > 1) {
        L.marker(puntos[puntos.length - 1], {icon: iconFin}).addTo(map).bindPopup('Fin');
    }
</script>
@endsection