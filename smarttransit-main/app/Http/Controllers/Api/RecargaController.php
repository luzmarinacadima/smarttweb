<?php
// File: app/Http/Controllers/Api/RecargaController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pasajero;
use App\Models\Recarga;
use App\Notifications\RecargaExitosaNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RecargaController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $pasajero = $user->pasajero;
        if (!$pasajero) {
            return response()->json(['message' => 'Solo pasajeros pueden ver recargas.'], 403);
        }

        // Trae las recargas del pasajero más recientes primero
        $recargas = $pasajero->recargas()->orderByDesc('fecha')->get(['id', 'monto', 'fecha', 'created_at']);

        return response()->json([
            'recargas' => $recargas,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'monto' => 'required|numeric|min:1|max:500',
        ]);

        $user = $request->user();
        $pasajero = $user->pasajero;
        if (!$pasajero) return response()->json(['message' => 'Solo pasajeros pueden recargar.'], 403);

        DB::beginTransaction();
        try {
            // Crea la recarga
            $recarga = Recarga::create([
                'pasajero_id' => $pasajero->id,
                'monto' => $request->monto,
                'fecha' => now(),
            ]);
            // Suma al saldo
            $pasajero->saldo += $request->monto;
            $pasajero->save();

            // Notifica push
            if ($pasajero->push_token) {
                try {
                    $pasajero->notify(new RecargaExitosaNotification($request->monto));
                } catch (\Throwable $e) {
                    Log::warning('Error enviando notificación de recarga', [
                        'error' => $e->getMessage(),
                        'pasajero_id' => $pasajero->id,
                    ]);
                }
            }

            DB::commit();
            return response()->json(['success' => true, 'nuevo_saldo' => $pasajero->saldo], 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => 'No se pudo procesar la recarga', 'error' => $e->getMessage()], 500);
        }
    }
}
