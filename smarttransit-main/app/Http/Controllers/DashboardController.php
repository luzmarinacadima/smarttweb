<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Turno;
use App\Models\Pasaje;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function actividadSemanal(Request $request)
    {
        $user = Auth::user();
        $labels = [];
        $turnos = [];
        $pasajes = [];

        // Filtrar por asociación si es gerente
        $asociacionId = $user->isGerente ? optional($user->gerente)->asociacion_id : null;

        for ($i = 6; $i >= 0; $i--) {
            $fecha = Carbon::today()->subDays($i);
            $labels[] = $fecha->format('d/m');

            $turnosQuery = Turno::whereDate('fechaInicio', $fecha);
            $pasajesQuery = Pasaje::whereDate('created_at', $fecha);

            if ($asociacionId) {
                $turnosQuery->whereHas('ruta.linea', function ($q) use ($asociacionId) {
                    $q->where('asociacion_id', $asociacionId);
                });
                $pasajesQuery->whereHas('turno.ruta.linea', function ($q) use ($asociacionId) {
                    $q->where('asociacion_id', $asociacionId);
                });
            }

            $turnos[] = $turnosQuery->count();
            $pasajes[] = $pasajesQuery->count();
        }

        return response()->json([
            'labels' => $labels,
            'turnos' => $turnos,
            'pasajes' => $pasajes,
        ]);
    }
}