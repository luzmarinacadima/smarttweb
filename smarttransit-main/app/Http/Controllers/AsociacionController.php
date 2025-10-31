<?php
// File: app/Http/Controllers/AsociacionController.php
namespace App\Http\Controllers;

use App\Models\Asociacion;
use App\Models\Gerente;
use App\Models\Retiro;
use App\Models\User;
use Illuminate\Http\Request;

class AsociacionController extends Controller
{
    public function index()
    {
        $asociaciones = Asociacion::with('gerente.usuario')->get();
        return view('asociaciones.index', compact('asociaciones'));
    }


    public function create()
    {
        //$gerentes = Gerente::with('usuario')->get();
        $gerentes = Gerente::whereDoesntHave('asociacion')->with('usuario')->get();
        return view('asociaciones.create', compact('gerentes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:asociacions,nombre',
            'ubicacion' => 'nullable|string|max:200',
            'gerente_option' => 'required|in:select,create',
            'gerente_id' => 'required_if:gerente_option,select|nullable|exists:gerentes,id',
            'nombre_gerente' => 'required_if:gerente_option,create|string|max:100|nullable',
            'email_gerente' => 'required_if:gerente_option,create|email|unique:users,email|nullable',
            'ci' => 'required_if:gerente_option,create|string|max:30|unique:gerentes,ci|nullable',
        ]);

        // Opción 1: seleccionar gerente existente
        if ($request->gerente_option === 'select') {
            $asociacion = Asociacion::create([
                'nombre' => $request->nombre,
                'ubicacion' => $request->ubicacion,
                'gerente_id' => $request->gerente_id,
            ]);
        }
        // Opción 2: crear nuevo gerente y user
        else {
            $usuario = User::create([
                'name' => $request->nombre_gerente,
                'email' => $request->email_gerente,
                'password' => bcrypt($request->ci),
                'isGerente' => true,
            ]);
            $gerente = Gerente::create([
                'id' => $usuario->id,
                'ci' => $request->ci,
            ]);
            $asociacion = Asociacion::create([
                'nombre' => $request->nombre,
                'ubicacion' => $request->ubicacion,
                'gerente_id' => $gerente->id,
            ]);
        }

        return redirect()->route('asociaciones.index')->with('success', 'Asociación registrada correctamente.');
    }


    public function show($id)
    {
        $asociacion = Asociacion::with('gerente.usuario')->findOrFail($id);
        return view('asociaciones.show', compact('asociacion'));
    }

    public function edit($id)
    {
        $asociacion = Asociacion::findOrFail($id);
        $gerentes = Gerente::where(function ($query) use ($asociacion) {
            $query->whereDoesntHave('asociacion')
                ->orWhere('id', $asociacion->gerente_id);
        })->with('usuario')->get();
        return view('asociaciones.edit', compact('asociacion', 'gerentes'));
    }

    public function update(Request $request, $id)
    {
        $asociacion = Asociacion::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:100|unique:asociacions,nombre,' . $asociacion->id,
            'ubicacion' => 'nullable|string|max:200',
            'gerente_option' => 'required|in:select,create',
            'gerente_id' => 'required_if:gerente_option,select|nullable|exists:gerentes,id',
            'nombre_gerente' => 'required_if:gerente_option,create|string|max:100|nullable',
            'email_gerente' => 'required_if:gerente_option,create|email|unique:users,email|nullable',
            'ci' => 'required_if:gerente_option,create|string|max:30|unique:gerentes,ci|nullable',
        ]);

        // Opción 1: seleccionar gerente existente
        if ($request->gerente_option === 'select') {
            $asociacion->update([
                'nombre' => $request->nombre,
                'ubicacion' => $request->ubicacion,
                'gerente_id' => $request->gerente_id,
            ]);
        }
        // Opción 2: crear nuevo gerente y user
        else {
            $usuario = User::create([
                'name' => $request->nombre_gerente,
                'email' => $request->email_gerente,
                'password' => bcrypt($request->ci),
                'isGerente' => true,
            ]);
            $gerente = Gerente::create([
                'id' => $usuario->id,
                'ci' => $request->ci,
            ]);
            $asociacion->update([
                'nombre' => $request->nombre,
                'ubicacion' => $request->ubicacion,
                'gerente_id' => $gerente->id,
            ]);
        }

        return redirect()->route('asociaciones.index')->with('success', 'Asociación actualizada correctamente.');
    }


    public function destroy($id)
    {
        $asociacion = Asociacion::findOrFail($id);
        $asociacion->delete();
        return redirect()->route('asociaciones.index')->with('success', 'Asociación eliminada.');
    }

    public function toggleActive($id)
    {
        $asociacion = Asociacion::findOrFail($id);
        $asociacion->isActive = !$asociacion->isActive;
        $asociacion->save();
        return redirect()->route('asociaciones.index')->with('success', 'Estado de la asociación actualizado.');
    }

    public function retirarForm($id)
    {
        $asociacion = Asociacion::findOrFail($id);
        return view('asociaciones.retirar', compact('asociacion'));
    }

    public function retirar(Request $request, $id)
    {
        $asociacion = Asociacion::findOrFail($id);

        $request->validate([
            'monto' => 'required|numeric|min:0.01|max:' . $asociacion->saldo,
            'tipoRetiro' => 'required|in:efectivo,deposito,qr',
            'datosBancarios' => 'required_if:tipoRetiro,deposito,qr|nullable|string|max:255',
        ]);

        // Guardar el retiro
        Retiro::create([
            'asociacion_id' => $asociacion->id,
            'monto' => $request->monto,
            'tipoRetiro' => $request->tipoRetiro,
            'datosBancarios' => $request->tipoRetiro === 'efectivo' ? null : $request->datosBancarios,
            'fecha' => now(),
        ]);

        // Actualizar saldo
        $asociacion->saldo -= $request->monto;
        $asociacion->save();

        return redirect()->route('asociaciones.index')
            ->with('success', 'Se ha retirado ' . number_format($request->monto, 2) . ' Bs correctamente de la asociación.');
    }
}
