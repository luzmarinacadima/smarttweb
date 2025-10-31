{{-- filepath: resources/views/dashboard.blade.php --}}
@extends('adminlte::page')

@section('title', 'Panel SmartTransit')

@section('content_header')
<h1>Panel de Administración</h1>
@stop

@section('content')
<div class="row">
    @if(Auth::user()->isAdmin)
    <div class="col-md-3">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ \App\Models\Asociacion::count() }}</h3>
                <p>Asociaciones</p>
            </div>
            <div class="icon"><i class="fas fa-building"></i></div>
        </div>
    </div>
    @endif
    <div class="col-md-3">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>
                    @if(Auth::user()->isAdmin)
                    {{ \App\Models\Linea::count() }}
                    @else
                    {{ optional(optional(Auth::user()->gerente)->asociacion)->lineas->count() ?? 0 }}
                    @endif
                </h3>
                <p>Líneas</p>
            </div>
            <div class="icon"><i class="fas fa-road"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>
                    @if(Auth::user()->isAdmin)
                    {{ \App\Models\Vehiculo::count() }}
                    @else
                    @php
                    $asociacion = optional(Auth::user()->gerente)->asociacion;
                    $vehiculosCount = 0;
                    if ($asociacion) {
                    foreach ($asociacion->lineas as $linea) {
                    $vehiculosCount += $linea->vehiculos->count();
                    }
                    }
                    @endphp
                    {{ $vehiculosCount }}
                    @endif
                </h3>
                <p>Vehículos</p>
            </div>
            <div class="icon"><i class="fas fa-bus"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>
                    @if(Auth::user()->isAdmin)
                    {{ \App\Models\Conductor::count() }}
                    @else
                    {{ optional(optional(Auth::user()->gerente)->asociacion)->conductores->count() ?? 0 }}
                    @endif
                </h3>
                <p>Conductores</p>
            </div>
            <div class="icon"><i class="fas fa-user-tie"></i></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3>
                    @php
                    $user = Auth::user();
                    if ($user->isAdmin) {
                    $turnosHoy = \App\Models\Turno::whereDate('fechaInicio', today())->count();
                    } else {
                    $asociacionId = optional($user->gerente)->asociacion_id;
                    $turnosHoy = \App\Models\Turno::whereDate('fechaInicio', today())
                    ->whereHas('ruta.linea', function($q) use ($asociacionId) {
                    $q->where('asociacion_id', $asociacionId);
                    })->count();
                    }
                    @endphp
                    {{ $turnosHoy }}
                </h3>
                <p>Turnos activos hoy</p>
            </div>
            <div class="icon"><i class="fas fa-clock"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>
                    @php
                    if ($user->isAdmin) {
                    $pasajesHoy = \App\Models\Pasaje::whereDate('created_at', today())->count();
                    } else {
                    $asociacionId = optional($user->gerente)->asociacion_id;
                    $pasajesHoy = \App\Models\Pasaje::whereDate('created_at', today())
                    ->whereHas('turno.ruta.linea', function($q) use ($asociacionId) {
                    $q->where('asociacion_id', $asociacionId);
                    })->count();
                    }
                    @endphp
                    {{ $pasajesHoy }}
                </h3>
                <p>Pasajes vendidos hoy</p>
            </div>
            <div class="icon"><i class="fas fa-ticket-alt"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>
                    @php
                    if ($user->isAdmin) {
                    $recaudadoHoy = \App\Models\Pasaje::whereDate('created_at', today())->sum('costo');
                    } else {
                    $asociacionId = optional($user->gerente)->asociacion_id;
                    $recaudadoHoy = \App\Models\Pasaje::whereDate('created_at', today())
                    ->whereHas('turno.ruta.linea', function($q) use ($asociacionId) {
                    $q->where('asociacion_id', $asociacionId);
                    })->sum('costo');
                    }
                    @endphp
                    {{ number_format($recaudadoHoy, 2) }}
                </h3>
                <p>Recaudado hoy</p>
            </div>
            <div class="icon"><i class="fas fa-dollar-sign"></i></div>
        </div>
    </div>
    @if(Auth::user()->isAdmin)
    <div class="col-md-3">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ \App\Models\Pasajero::count() }}</h3>
                <p>Pasajeros</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
        </div>
    </div>
    @endif
</div>

<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">Actividad semanal (turnos y pasajes)</h3>
    </div>
    <div class="card-body">
        <canvas id="actividadChart"></canvas>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    fetch('/dashboard/actividad-semanal')
        .then(res => res.json())
        .then(data => {
            const ctx = document.getElementById('actividadChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [
                        {
                            label: 'Turnos',
                            data: data.turnos,
                            borderColor: 'blue',
                            fill: false
                        },
                        {
                            label: 'Pasajes',
                            data: data.pasajes,
                            borderColor: 'green',
                            fill: false
                        }
                    ]
                }
            });
        });
</script>
@endsection