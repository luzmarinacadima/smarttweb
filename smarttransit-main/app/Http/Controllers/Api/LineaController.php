<?php
// File: app/Http/Controllers/Api/LineaController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Linea;

class LineaController extends Controller
{
    // Listar todas las líneas
    public function index()
    {
        $lineas = Linea::select('id', 'numero', 'foto', 'horaInicio', 'horaFin')->get();

        return response()->json([
            'lineas' => $lineas
        ]);
    }

    // Detalle de línea con asociación, rutas y puntos
    public function show($id)
    {
        $linea = Linea::with([
            'asociacion:id,nombre',
            'rutas' => function ($q) {
                $q->select('id', 'linea_id', 'descripcion', 'longitud', 'frecuencia', 'duracionRecorrido', 'sentido')
                    ->orderBy('id');
            },
            'rutas.puntos' => function ($q) {
                $q->select('id', 'ruta_id', 'orden', 'latitud', 'longitud', 'nombre')
                    ->orderBy('orden');
            }
        ])->select('id', 'numero', 'foto', 'horaInicio', 'horaFin', 'asociacion_id')
            ->findOrFail($id);

        // Formatea la respuesta para Flutter
        return response()->json([
            'id' => $linea->id,
            'numero' => $linea->numero,
            'foto' => $linea->foto,
            'horaInicio' => $linea->horaInicio,
            'horaFin' => $linea->horaFin,
            'asociacion' => [
                'id' => $linea->asociacion->id,
                'nombre' => $linea->asociacion->nombre,
            ],
            'rutas' => $linea->rutas->map(function ($ruta) {
                return [
                    'id' => $ruta->id,
                    'descripcion' => $ruta->descripcion,
                    'longitud' => $ruta->longitud,
                    'frecuencia' => $ruta->frecuencia,
                    'duracionRecorrido' => $ruta->duracionRecorrido,
                    'sentido' => $ruta->sentido,
                    'puntos' => $ruta->puntos->map(function ($p) {
                        return [
                            'id' => $p->id,
                            'orden' => $p->orden,
                            'latitud' => $p->latitud,
                            'longitud' => $p->longitud,
                            'nombre' => $p->nombre,
                        ];
                    })->values(),
                ];
            })->values(),
        ]);
    }
}
