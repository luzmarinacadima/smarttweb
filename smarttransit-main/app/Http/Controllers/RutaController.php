<?php
// File: app/Http/Controllers/RutaController.php
namespace App\Http\Controllers;

use App\Models\Linea;
use App\Models\Ruta;
use Illuminate\Http\Request;

class RutaController extends Controller
{
    // Mostrar las rutas de una línea específica
    public function index($linea_id)
    {
        $linea = Linea::with('rutas')->findOrFail($linea_id);
        return view('rutas.index', compact('linea'));
    }

    public function create(Request $request)
    {
        $linea_id = $request->get('linea_id');
        $linea = Linea::findOrFail($linea_id);
        return view('rutas.create', compact('linea'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'linea_id' => 'required|exists:lineas,id',
            'descripcion' => 'required|string|max:255',
            'longitud' => 'required|integer|min:1',
            'frecuencia' => 'required|integer|min:1',
            'duracionRecorrido' => 'required|integer|min:1',
            'sentido' => 'required|string|max:50',
            'puntos' => 'required|string', // JSON
        ]);

        $ruta = Ruta::create($request->only([
            'linea_id',
            'descripcion',
            'longitud',
            'frecuencia',
            'duracionRecorrido',
            'sentido'
        ]));

        $puntos = json_decode($request->puntos, true);
        foreach ($puntos as $i => $punto) {
            $ruta->puntos()->create([
                'orden' => $i + 1,
                'latitud' => $punto['lat'],
                'longitud' => $punto['lng'],
                'nombre' => null, // O puedes pedir el nombre en el frontend si lo deseas
            ]);
        }

        return redirect()->route('rutas.index', $ruta->linea_id)
            ->with('success', 'Ruta creada correctamente.');
    }


    public function show(Ruta $ruta)
    {
        $ruta->load('puntos', 'linea');
        return view('rutas.show', compact('ruta'));
    }

    public function edit(Ruta $ruta)
    {
        $ruta->load('puntos', 'linea');
        return view('rutas.edit', compact('ruta'));
    }

    public function update(Request $request, Ruta $ruta)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'longitud' => 'required|integer|min:1',
            'frecuencia' => 'required|integer|min:1',
            'duracionRecorrido' => 'required|integer|min:1',
            'sentido' => 'required|string|max:50',
            'puntos' => 'required|string', // JSON
        ]);

        $ruta->update($request->only([
            'descripcion',
            'longitud',
            'frecuencia',
            'duracionRecorrido',
            'sentido'
        ]));

        // Eliminar puntos anteriores y guardar los nuevos
        $ruta->puntos()->delete();
        $puntos = json_decode($request->puntos, true);
        foreach ($puntos as $i => $punto) {
            $ruta->puntos()->create([
                'orden' => $i + 1,
                'latitud' => $punto['lat'],
                'longitud' => $punto['lng'],
                'nombre' => null,
            ]);
        }

        return redirect()->route('rutas.index', $ruta->linea_id)
            ->with('success', 'Ruta actualizada correctamente.');
    }

    public function destroy(Ruta $ruta)
    {
        $linea_id = $ruta->linea_id;
        $ruta->puntos()->delete();
        $ruta->delete();
        return redirect()->route('rutas.index', $linea_id)
            ->with('success', 'Ruta eliminada correctamente.');
    }
}
