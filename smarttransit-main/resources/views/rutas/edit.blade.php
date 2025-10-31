{{-- filepath: resources/views/rutas/edit.blade.php --}}
@extends('adminlte::page')

@section('title', 'Editar Ruta')
@section('content_header')
    <h1>Editar Ruta para la Línea {{ $ruta->linea->numero }}</h1>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('rutas.update', $ruta->id) }}" method="POST" id="ruta-form">
                @csrf
                @method('PUT')
                <input type="hidden" name="linea_id" value="{{ $ruta->linea_id }}">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="descripcion">Descripción</label>
                            <input type="text" name="descripcion" class="form-control" value="{{ $ruta->descripcion }}" required>
                        </div>
                        <div class="form-group">
                            <label for="longitud">Longitud (m)</label>
                            <input type="number" name="longitud" id="longitud" class="form-control" value="{{ $ruta->longitud }}" readonly>
                        </div>
                        <div class="form-group">
                            <label for="frecuencia">Frecuencia (min)</label>
                            <input type="number" name="frecuencia" class="form-control" min="1" value="{{ $ruta->frecuencia }}" required>
                        </div>
                        <div class="form-group">
                            <label for="duracionRecorrido">Duración Recorrido (min) <small class="text-muted">(estimado: <span id="duracion-estimada">0</span> min)</small></label>
                            <input type="number" name="duracionRecorrido" class="form-control" min="1" value="{{ $ruta->duracionRecorrido }}" required>
                        </div>
                        <div class="form-group">
                            <label for="sentido">Sentido</label>
                            <select name="sentido" id="sentido" class="form-control" required>
                                <option value="">Seleccione el sentido</option>
                                <option value="ida" {{ $ruta->sentido == 'ida' ? 'selected' : '' }}>Ida</option>
                                <option value="vuelta" {{ $ruta->sentido == 'vuelta' ? 'selected' : '' }}>Vuelta</option>
                            </select>
                        </div>
                        <input type="hidden" name="puntos" id="puntos">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar Cambios</button>
                        <a href="{{ route('rutas.index', $ruta->linea_id) }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                    <div class="col-md-8">
                        <label>Puntos de la Ruta (haz clic en el mapa para agregar puntos, arrástralos para moverlos)</label>
                        <div>
                            <button type="button" class="btn btn-warning mb-1" id="limpiar-mapa"><i class="fas fa-eraser"></i> Limpiar Puntos</button>
                            <button type="button" class="btn btn-info mb-1" id="rehacer-original"><i class="fas fa-history"></i> Mostrar Original</button>
                            <button type="button" class="btn btn-danger mb-1" id="quitar-ultimo"><i class="fas fa-undo"></i> Quitar último punto</button>
                        </div>
                        <div id="map" style="height: 500px; width: 100%; border-radius: 8px; overflow: hidden;"></div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('css')
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
@endsection

@section('js')
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
let puntosOriginal = @json($ruta->puntos->sortBy('orden')->values()->map(function($p) {
    return ['lat' => $p->latitud, 'lng' => $p->longitud];
}));
let puntos = JSON.parse(JSON.stringify(puntosOriginal));
let markers = [];
let map = L.map('map').setView(puntos.length ? [puntos[0].lat, puntos[0].lng] : [-17.7833, -63.1821], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors',
    maxZoom: 19
}).addTo(map);
let polyline = L.polyline([], {color: 'blue'}).addTo(map);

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
const iconNormal = L.icon({
    iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
    shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
    iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
});

// Agregar punto al hacer clic
map.on('click', function(e) {
    puntos.push({ lat: e.latlng.lat, lng: e.latlng.lng });
    actualizarMarkersYPolyline();
    actualizarInput();
});

// Botón limpiar
document.getElementById('limpiar-mapa').addEventListener('click', function() {
    puntos = [];
    markers.forEach(m => map.removeLayer(m));
    markers = [];
    polyline.setLatLngs([]);
    document.getElementById('longitud').value = '';
    document.getElementById('duracion-estimada').innerText = '0';
    actualizarInput();
});

// Botón rehacer/mostrar original
document.getElementById('rehacer-original').addEventListener('click', function() {
    puntos = JSON.parse(JSON.stringify(puntosOriginal));
    actualizarMarkersYPolyline();
    actualizarInput();
});

// Botón quitar último punto
document.getElementById('quitar-ultimo').addEventListener('click', function() {
    if (puntos.length > 0) {
        puntos.pop();
        actualizarMarkersYPolyline();
        actualizarInput();
    }
});

// Cálculo de longitud y duración
const VELOCIDAD_PROMEDIO = 5; // m/s (ajusta según tu contexto)

function calcularLongitudMetros(puntos) {
    let total = 0;
    for (let i = 1; i < puntos.length; i++) {
        total += haversine(puntos[i-1], puntos[i]);
    }
    return Math.round(total);
}
function haversine(p1, p2) {
    const R = 6371000;
    const toRad = x => x * Math.PI / 180;
    const dLat = toRad(p2.lat - p1.lat);
    const dLng = toRad(p2.lng - p1.lng);
    const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
              Math.cos(toRad(p1.lat)) * Math.cos(toRad(p2.lat)) *
              Math.sin(dLng/2) * Math.sin(dLng/2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    return R * c;
}

function actualizarMarkersYPolyline() {
    markers.forEach(m => map.removeLayer(m));
    markers = [];
    puntos.forEach((p, i) => {
        let icon = iconNormal;
        if (i === 0) icon = iconInicio;
        else if (i === puntos.length - 1) icon = iconFin;
        let marker = L.marker([p.lat, p.lng], { draggable: true, icon: icon }).addTo(map);
        markers.push(marker);
        marker.on('drag', function(ev) {
            let idx = markers.indexOf(marker);
            if (idx !== -1) {
                puntos[idx] = { lat: ev.latlng.lat, lng: ev.latlng.lng };
                // Solo actualiza la polyline y el input, NO recrees los marcadores aquí
                let latlngs = puntos.map(p => [p.lat, p.lng]);
                polyline.setLatLngs(latlngs);
                document.getElementById('puntos').value = JSON.stringify(puntos);
                // También actualiza longitud y duración estimada
                let longitud = calcularLongitudMetros(puntos);
                document.getElementById('longitud').value = longitud;
                let duracionEstimada = longitud > 0 ? Math.round(longitud / VELOCIDAD_PROMEDIO / 60) : 0;
                document.getElementById('duracion-estimada').innerText = duracionEstimada;
            }
        });
        marker.on('contextmenu', function() {
            let idx = markers.indexOf(marker);
            if (idx !== -1) {
                puntos.splice(idx, 1);
                actualizarMarkersYPolyline();
                actualizarInput();
            }
        });
    });
    let latlngs = puntos.map(p => [p.lat, p.lng]);
    polyline.setLatLngs(latlngs);
    if (latlngs.length > 0) {
        map.panTo(latlngs[latlngs.length - 1]);
    }
    let longitud = calcularLongitudMetros(puntos);
    document.getElementById('longitud').value = longitud;
    let duracionEstimada = longitud > 0 ? Math.round(longitud / VELOCIDAD_PROMEDIO / 60) : 0;
    document.getElementById('duracion-estimada').innerText = duracionEstimada;
}
function actualizarInput() {
    document.getElementById('puntos').value = JSON.stringify(puntos);
}

// Inicializar mapa con los puntos originales
actualizarMarkersYPolyline();
actualizarInput();

// SweetAlert al guardar
document.getElementById('ruta-form').addEventListener('submit', function(e) {
    e.preventDefault();
    Swal.fire({
        title: '¿Guardar cambios en la ruta?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, guardar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            e.target.submit();
        }
    });
});
</script>
@endsection