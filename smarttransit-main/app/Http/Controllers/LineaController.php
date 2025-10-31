<?php
// File: app/Http/Controllers/LineaController.php
namespace App\Http\Controllers;

use App\Models\Asociacion;
use App\Models\Gerente;
use App\Models\Linea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LineaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->isAdmin) {
            $lineas = Linea::with('asociacion')->get();
        } elseif ($user->isGerente) {
            $gerente = Gerente::find($user->id);
            $lineas = Linea::where('asociacion_id', $gerente->asociacion->id)->with('asociacion')->get();
        } else {
            abort(403);
        }
        return view('lineas.index', compact('lineas'));
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user->isAdmin) abort(403);

        $asociaciones = Asociacion::all();
        return view('lineas.create', compact('asociaciones'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin) abort(403);

        $request->validate([
            'numero' => 'required|string|max:30|unique:lineas,numero',
            'horaInicio' => 'nullable|date_format:H:i',
            'horaFin' => 'nullable|date_format:H:i',
            'asociacion_id' => 'required|exists:asociacions,id',
            'foto' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('lineas', 'public');
        }

        Linea::create($data);
        return redirect()->route('lineas.index')->with('success', 'Línea creada correctamente.');
    }

    public function edit($id)
    {
        $user = Auth::user();
        $linea = Linea::findOrFail($id);
        if (!$user->isAdmin) abort(403);

        $asociaciones = Asociacion::all();
        return view('lineas.edit', compact('linea', 'asociaciones'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->isAdmin) abort(403);

        $linea = Linea::findOrFail($id);

        // --- Normaliza horaInicio y horaFin ---
        $data = $request->all();
        if (!empty($data['horaInicio'])) {
            // Si viene con segundos, trunca
            $data['horaInicio'] = substr($data['horaInicio'], 0, 5);
        }
        if (!empty($data['horaFin'])) {
            $data['horaFin'] = substr($data['horaFin'], 0, 5);
        }
        $request->merge($data);

        $request->validate([
            'numero' => 'required|string|max:30|unique:lineas,numero,' . $id,
            'horaInicio' => 'nullable|date_format:H:i',
            'horaFin' => 'nullable|date_format:H:i',
            'asociacion_id' => 'required|exists:asociacions,id',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // Elimina la foto anterior si existe
            if ($linea->foto && Storage::disk('public')->exists($linea->foto)) {
                Storage::disk('public')->delete($linea->foto);
            }
            $data['foto'] = $request->file('foto')->store('lineas', 'public');
        }
        $linea->update($data);
        return redirect()->route('lineas.index')->with('success', 'Línea actualizada correctamente.');
    }


    public function show($id)
    {
        $user = Auth::user();
        // Permite ver solo a admin o gerente de la asociacion
        $linea = Linea::with('asociacion')->findOrFail($id);

        if ($user->isAdmin) {
            // ok
        } elseif ($user->isGerente) {
            $gerente = Gerente::find($user->id);
            if ($linea->asociacion_id !== $gerente->asociacion->id) {
                abort(403);
            }
        } else {
            abort(403);
        }

        return view('lineas.show', compact('linea'));
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin) abort(403);

        $linea = Linea::findOrFail($id);
        // Elimina la foto si existe
        if ($linea->foto && Storage::disk('public')->exists($linea->foto)) {
            Storage::disk('public')->delete($linea->foto);
        }
        $linea->delete();
        return redirect()->route('lineas.index')->with('success', 'Línea eliminada correctamente.');
    }
}
