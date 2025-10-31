<?php
// File: test_abandoned_turn.php
require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use App\Models\Turno;
use Illuminate\Support\Facades\Artisan;

// Inicializar Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "🧪 Iniciando test de turnos abandonados...\n";

// Buscar turnos activos
$turnosActivos = Turno::where('isActive', true)->get();
echo "📊 Turnos activos encontrados: " . $turnosActivos->count() . "\n";

if ($turnosActivos->count() > 0) {
    foreach ($turnosActivos as $turno) {
        echo "📋 Turno ID: {$turno->id}, Conductor: {$turno->conductor_id}, Última actualización: {$turno->updated_at}\n";
        
        // Simular que el turno es antiguo (más de 2 minutos)
        $turno->updated_at = now()->subMinutes(5);
        $turno->save();
        
        echo "⏰ Turno {$turno->id} marcado como abandonado (simulado)\n";
    }
    
    echo "\n🔄 Ejecutando comando de finalización...\n";
    
    // Ejecutar comando
    Artisan::call('turnos:finalizar-abandonados');
    echo Artisan::output();
    
    echo "\n✅ Test completado\n";
} else {
    echo "ℹ️ No hay turnos activos para probar\n";
}
