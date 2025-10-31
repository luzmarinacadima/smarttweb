<?php

namespace App\Http\Controllers;

use App\Models\Turno;
use App\Models\Gerente;
use Illuminate\Support\Facades\Auth;

class TurnoController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin) {
            $turnos = Turno::with(['vehiculo.linea', 'conductor.usuario'])->orderByDesc('fechaInicio')->get();
        } elseif ($user->isGerente) {
            $gerente = Gerente::find($user->id);
            $asociacion = $gerente->asociacion;
            $lineasIds = $asociacion->lineas->pluck('id');
            $turnos = Turno::whereHas('vehiculo.linea', function($q) use ($lineasIds) {
                    $q->whereIn('id', $lineasIds);
                })
                ->with(['vehiculo.linea', 'conductor.usuario'])
                ->orderByDesc('fechaInicio')
                ->get();
        } else {
            abort(403);
        }

        return view('turnos.index', compact('turnos'));
    }

    public function show($id)
    {
        $user = Auth::user();
        $turno = Turno::with([
            'vehiculo.linea.asociacion',
            'conductor.usuario',
            'ruta.linea',
            'ruta.puntos'
        ])->findOrFail($id);

        if ($user->isAdmin) {
            // ok
        } elseif ($user->isGerente) {
            $gerente = Gerente::find($user->id);
            if ($turno->vehiculo->linea->asociacion_id !== $gerente->asociacion->id) {
                abort(403);
            }
        } else {
            abort(403);
        }

        return view('turnos.show', compact('turno'));
    }
}