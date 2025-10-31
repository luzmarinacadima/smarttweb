{{-- filepath: resources/views/rutas/create.blade.php --}}
@extends('adminlte::page')

@section('title', 'Crear Ruta')
@section('content_header')
<h1>Crear Ruta para la Línea {{ $linea->numero }}</h1>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('rutas.store') }}" method="POST" id="ruta-form">
                @csrf
                <input type="hidden" name="linea_id" value="{{ $linea->id }}">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="descripcion">Descripción</label>
                            <input type="text" name="descripcion" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="longitud">Longitud (m)</label>
                            <input type="number" name="longitud" id="longitud" class="form-control" readonly>
                        </div>
                        <div class="form-group">
                            <label for="frecuencia">Frecuencia (min)</label>
                            <input type="number" name="frecuencia" class="form-control" min="1" required>
                        </div>
                        <div class="form-group">
                            <label for="duracionRecorrido">Duración Recorrido (min) <small class="text-muted">(estimado:
                                    <span id="duracion-estimada">0</span> min)</small></label>
                            <input type="number" name="duracionRecorrido" class="form-control" min="1" required>
                        </div>
                        <div class="form-group">
                            <label for="sentido">Sentido</label>
                            <select name="sentido" id="sentido" class="form-control" required>
                                <option value="">Seleccione el sentido</option>
                                <option value="ida">Ida</option>
                                <option value="vuelta">Vuelta</option>
                            </select>
                        </div>
                        <input type="hidden" name="puntos" id="puntos">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar Ruta</button>
                        <a href="{{ route('rutas.index', $linea->id) }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                    <div class="col-md-8">
                        <label>Puntos de la Ruta (haz clic en el mapa para agregar puntos, arrástralos para
                            moverlos)</label>
                        <div>
                            <button type="button" class="btn btn-warning mb-1" id="limpiar-mapa"><i
                                    class="fas fa-eraser"></i> Limpiar Puntos</button>
                            <button type="button" class="btn btn-danger mb-1" id="quitar-ultimo"><i
                                    class="fas fa-undo"></i> Quitar último punto</button>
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
<script>
    let map = L.map('map').setView([-17.7833, -63.1821], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors',
    maxZoom: 19
}).addTo(map);

let puntos = [];
let markers = [];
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

// Velocidad promedio en m/s (18 km/h = 5 m/s)
const VELOCIDAD_PROMEDIO = 5;

function calcularLongitudMetros(puntos) {
    let total = 0;
    for (let i = 1; i < puntos.length; i++) {
        total += haversine(puntos[i-1], puntos[i]);
    }
    return Math.round(total);
}

// Fórmula de Haversine
function haversine(p1, p2) {
    const R = 6371000; // Radio de la Tierra en metros
    const toRad = x => x * Math.PI / 180;
    const dLat = toRad(p2.lat - p1.lat);
    const dLng = toRad(p2.lng - p1.lng);
    const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
              Math.cos(toRad(p1.lat)) * Math.cos(toRad(p2.lat)) *
              Math.sin(dLng/2) * Math.sin(dLng/2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    return R * c;
}

// Actualizar marcadores y polyline
function actualizarMarkersYPolyline() {
    // Eliminar todos los marcadores actuales
    markers.forEach(m => map.removeLayer(m));
    markers = [];

    // Crear nuevos marcadores con iconos según posición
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

    // Actualizar la polyline
    let latlngs = puntos.map(p => [p.lat, p.lng]);
    polyline.setLatLngs(latlngs);

    // Centrar el mapa en el último punto agregado, sin cambiar el zoom
    if (latlngs.length > 0) {
        map.panTo(latlngs[latlngs.length - 1]);
    }

    // Calcular longitud y duración estimada
    let longitud = calcularLongitudMetros(puntos);
    document.getElementById('longitud').value = longitud;

    let duracionEstimada = longitud > 0 ? Math.round(longitud / VELOCIDAD_PROMEDIO / 60) : 0;
    document.getElementById('duracion-estimada').innerText = duracionEstimada;
}

document.getElementById('limpiar-mapa').addEventListener('click', function() {
    puntos = [];
    markers.forEach(m => map.removeLayer(m));
    markers = [];
    polyline.setLatLngs([]);
    document.getElementById('longitud').value = '';
    document.getElementById('duracion-estimada').innerText = '0';
    actualizarInput();
});

function actualizarInput() {
    document.getElementById('puntos').value = JSON.stringify(puntos);
}

document.getElementById('quitar-ultimo').addEventListener('click', function() {
    if (puntos.length > 0) {
        puntos.pop();
        actualizarMarkersYPolyline();
        actualizarInput();
    }
});

document.getElementById('ruta-form').addEventListener('submit', function(e) {
    if (puntos.length < 2) {
        e.preventDefault();
        alert('Debes agregar al menos dos puntos a la ruta.');
    }
});
</script>
@endsection