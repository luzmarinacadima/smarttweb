<?php
// File: routes/api.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PasajeroController;
use App\Http\Controllers\Api\RecargaController;
use App\Http\Controllers\Api\SolicitudEstudianteController;
use App\Http\Controllers\Api\LineaController;
use App\Http\Controllers\Api\PagoNFCController;
use App\Http\Controllers\Api\TarjetaController;
use App\Http\Controllers\Api\TurnoController;
use App\Http\Controllers\Api\WebSocketController;

// --- Rutas públicas ---
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [PasajeroController::class, 'register']);

// Debug route
Route::get('/debug-reverb', function () {
    return response()->json([
        'reverb_apps' => config('reverb.apps'),
        'env_values' => [
            'REVERB_APP_ID' => env('REVERB_APP_ID'),
            'REVERB_APP_KEY' => env('REVERB_APP_KEY'),
            'REVERB_APP_SECRET' => env('REVERB_APP_SECRET'),
            'REVERB_HOST' => env('REVERB_HOST'),
            'REVERB_PORT' => env('REVERB_PORT'),
            'REVERB_SCHEME' => env('REVERB_SCHEME'),
        ]
    ]);
});

Route::middleware('auth:sanctum')->group(function () {
    // --- Perfil y logout (usuario general) ---
    Route::get('/user', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // --- PASAJERO ---
    Route::post('/pasajero/profile', [PasajeroController::class, 'update']);
    Route::post('/verificacion-estudiante', [SolicitudEstudianteController::class, 'store']);
    Route::post('/pasajero/recarga', [RecargaController::class, 'store']);

    // --- LÍNEAS (accesibles para todos los autenticados) ---
    Route::get('/lineas', [LineaController::class, 'index']);
    Route::get('/lineas/{id}', [LineaController::class, 'show']);

    // TURNOS (Solo conductores)
    Route::post('/turnos/iniciar', [TurnoController::class, 'iniciar']);
    Route::post('/turnos/{id}/finalizar', [TurnoController::class, 'finalizar']);

    Route::post('/turnos/{id}/finalizar-forzado', [TurnoController::class, 'finalizarForzado']);
    Route::get('/turnos/activo', [TurnoController::class, 'obtenerTurnoActivo']);
    Route::post('/turnos/finalizar-activo-forzado', [TurnoController::class, 'finalizarTurnoActivoForzado']);

    Route::get('/turnos/historial', [TurnoController::class, 'historial']);
    Route::get('/turnos/estadisticas', [TurnoController::class, 'estadisticas']);

    // WEBSOCKET UBICACIÓN (Solo conductores)
    Route::post('/ubicacion/transmitir', [WebSocketController::class, 'transmitirUbicacion']);

    // PAGOS
    Route::post('/pagos/nfc', [PagoNFCController::class, 'pagar']);

    Route::prefix('tarjeta')->group(function () {
        Route::post('/toggle-status', [TarjetaController::class, 'toggleStatus']);
        Route::get('/historial-pagos', [TarjetaController::class, 'historialPagos']);
    });
});
