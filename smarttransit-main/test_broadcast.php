<?php

use Illuminate\Http\Request;
use App\Events\UbicacionEnTiempoReal;

Route::post('/test-broadcast', function (Request $request) {
    // Simular datos de ubicación
    $testData = [
        'turno_id' => 999,
        'conductor_id' => 1,
        'vehiculo_id' => 1,
        'ruta_id' => 1,
        'ubicacion' => [
            'latitud' => -17.8000000,
            'longitud' => -63.1239000,
        ],
        'timestamp' => now()->toISOString(),
    ];

    // Enviar broadcast de prueba
    broadcast(new UbicacionEnTiempoReal($testData));

    return response()->json([
        'message' => 'Test broadcast sent',
        'data' => $testData,
        'channel' => 'ruta.1'
    ]);
});

echo "Test route added\n";
