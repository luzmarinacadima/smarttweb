<?php
// File: routes/web.php

use App\Http\Controllers\AsociacionController;
use App\Http\Controllers\ConductorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GerenteController;
use App\Http\Controllers\LineaController;
use App\Http\Controllers\PasajeroController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RetiroController;
use App\Http\Controllers\RutaController;
use App\Http\Controllers\SolicitudVehiculoController;
use App\Http\Controllers\TarjetaController;
use App\Http\Controllers\TurnoController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\VerificacionEstudianteController;

// Ruta raíz: redirige al dashboard si autenticado, sino al login
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    } else {
        return redirect()->route('login');
    }
});

// Dashboard - solo autenticados
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Perfil de usuario (editar, actualizar, eliminar)
Route::middleware('auth')->group(function () {
    Route::get('dashboard/actividad-semanal', [DashboardController::class, 'actividadSemanal']);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rutas de administración de asociaciones
    Route::resource('asociaciones', AsociacionController::class);
    Route::patch('asociaciones/{asociacion}/toggle', [AsociacionController::class, 'toggleActive'])->name('asociaciones.toggle');
    Route::get('asociaciones/{asociacion}/retirar', [AsociacionController::class, 'retirarForm'])->name('asociaciones.retirar.form');
    Route::post('asociaciones/{asociacion}/retirar', [AsociacionController::class, 'retirar'])->name('asociaciones.retirar');

    // Rutas de administración de gerentes
    Route::resource('gerentes', GerenteController::class);
    // Ruta extra para activar/desactivar gerente:
    Route::patch('gerentes/{gerente}/toggle', [GerenteController::class, 'toggleActive'])->name('gerentes.toggle');

    // Rutas de administración de conductores
    Route::resource('conductores', ConductorController::class)->except(['show']);
    // Habilitar/deshabilitar
    Route::patch('conductores/{conductor}/toggle', [ConductorController::class, 'toggleActive'])->name('conductores.toggle');

    // Rutas de administración de líneas
    Route::resource('lineas', LineaController::class);

    // Rutas de administración de rutas (dentro de una línea)
    Route::get('lineas/{linea}/rutas', [RutaController::class, 'index'])->name('rutas.index');
    Route::resource('rutas', RutaController::class)->except(['index']);

    // Rutas de administración de vehículos
    Route::resource('vehiculos', VehiculoController::class);
    Route::patch('vehiculos/{vehiculo}/toggle', [VehiculoController::class, 'toggleActive'])->name('vehiculos.toggle');
    Route::get('vehiculos/{vehiculo}/asignar-conductor', [VehiculoController::class, 'asignarConductorForm'])->name('vehiculos.asignarConductor.form');
    Route::post('vehiculos/{vehiculo}/asignar-conductor', [VehiculoController::class, 'asignarConductor'])->name('vehiculos.asignarConductor');

    // Rutas de solicitudes de vehículos
    Route::resource('solicitud-vehiculos', SolicitudVehiculoController::class);
    Route::post('solicitud-vehiculos/{id}/aprobar', [SolicitudVehiculoController::class, 'aprobar'])->name('solicitud-vehiculos.aprobar');
    Route::post('solicitud-vehiculos/{id}/rechazar', [SolicitudVehiculoController::class, 'rechazar'])->name('solicitud-vehiculos.rechazar');

    // Rutas de verificación de estudiantes
    Route::resource('verificacion-estudiantes', VerificacionEstudianteController::class);
    Route::post('verificacion-estudiantes/{id}/aprobar', [VerificacionEstudianteController::class, 'aprobar'])->name('verificacion-estudiantes.aprobar');
    Route::post('verificacion-estudiantes/{id}/rechazar', [VerificacionEstudianteController::class, 'rechazar'])->name('verificacion-estudiantes.rechazar');

    // Rutas de administración de pasajeros
    Route::resource('pasajeros', PasajeroController::class);
    Route::patch('pasajeros/{pasajero}/toggle', [PasajeroController::class, 'toggleActive'])->name('pasajeros.toggle');
    Route::get('pasajeros/{pasajero}/estudiante', [PasajeroController::class, 'estudianteForm'])->name('pasajeros.estudiante');
    Route::post('pasajeros/{pasajero}/estudiante', [PasajeroController::class, 'hacerEstudiante'])->name('pasajeros.hacerEstudiante');

    // Tarjetas NFC
    Route::resource('tarjetas', TarjetaController::class)->except(['create']);
    Route::get('tarjetas/create/{pasajero}', [TarjetaController::class, 'create'])->name('tarjetas.create');
    Route::patch('tarjetas/{tarjeta}/toggle', [TarjetaController::class, 'toggle'])->name('tarjetas.toggle');

    // Rutas de administración de turnos
    Route::resource('turnos', TurnoController::class)->only(['index', 'show']);

    // Rutas de retiros
    Route::get('retiros', [RetiroController::class, 'index'])->name('retiros.index');

    // Rutas de reportes
    Route::get('reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('reportes/recaudacion-actividad', [ReporteController::class, 'recaudacionActividad'])->name('reportes.recaudacion_actividad');
    Route::get('reportes/pasajeros-recargas', [ReporteController::class, 'pasajerosRecargas'])->name('reportes.pasajeros_recargas');
});

// Rutas de autenticación (login, logout, etc.)
require __DIR__ . '/auth.php';
