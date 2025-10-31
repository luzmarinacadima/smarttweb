<?php

namespace App\Http\Controllers;

use App\Models\Tarjeta;
use App\Models\Pasajero;
use Illuminate\Http\Request;

class TarjetaController extends Controller
{
    public function create(Pasajero $pasajero)
    {
        // Solo si no tiene tarjeta
        if ($pasajero->tarjeta) {
            return redirect()->route('tarjetas.show', $pasajero->tarjeta)->with('error', 'El pasajero ya tiene una tarjeta.');
        }
        return view('tarjetas.create', compact('pasajero'));
    }

    // Registrar tarjeta NFC
    public function store(Request $request)
    {
        $request->validate([
            'pasajero_id' => 'required|exists:pasajeros,id',
            'codigo' => 'required|string|max:50|unique:tarjetas,codigo',
        ]);

        $pasajero = Pasajero::findOrFail($request->pasajero_id);

        // Solo una tarjeta por pasajero
        if ($pasajero->tarjeta) {
            return back()->with('error', 'El pasajero ya tiene una tarjeta registrada.');
        }

        Tarjeta::create([
            'pasajero_id' => $pasajero->id,
            'codigo' => $request->codigo,
            'isActive' => true,
        ]);

        return back()->with('success', 'Tarjeta registrada correctamente.');
    }

    public function edit(Tarjeta $tarjeta)
    {
        return view('tarjetas.edit', compact('tarjeta'));
    }

    public function update(Request $request, Tarjeta $tarjeta)
    {
        $request->validate([
            'codigo' => 'required|string|max:50|unique:tarjetas,codigo,' . $tarjeta->id,
        ]);
        $tarjeta->codigo = $request->codigo;
        $tarjeta->save();
        return redirect()->route('tarjetas.show', $tarjeta)->with('success', 'Tarjeta actualizada correctamente.');
    }

    public function show(Tarjeta $tarjeta)
    {
        $tarjeta->load('pasajero.usuario');
        return view('tarjetas.show', compact('tarjeta'));
    }

    // Activar/desactivar tarjeta
    public function toggle(Tarjeta $tarjeta)
    {
        $tarjeta->isActive = !$tarjeta->isActive;
        $tarjeta->save();

        return back()->with('success', 'Estado de la tarjeta actualizado.');
    }

    // Eliminar tarjeta
    public function destroy(Tarjeta $tarjeta)
    {
        $tarjeta->delete();
        return back()->with('success', 'Tarjeta eliminada correctamente.');
    }
}
