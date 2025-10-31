<?php
// File: app/Http/Controllers/ConductorController.php
namespace App\Http\Controllers;

use App\Models\Conductor;
use App\Models\Asociacion;
use App\Models\User;
use App\Models\Gerente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConductorController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->isAdmin) {
            $conductores = Conductor::with(['usuario', 'asociacion'])->get();
        } elseif ($user->isGerente) {
            $gerente = Gerente::find($user->id);
            $conductores = Conductor::where('asociacion_id', $gerente->asociacion->id)
                ->with(['usuario', 'asociacion'])->get();
        } else {
            abort(403);
        }
        return view('conductores.index', compact('conductores'));
    }

    public function create()
    {
        $user = Auth::user();
        if ($user->isAdmin) {
            $asociaciones = Asociacion::all();
            return view('conductores.create', compact('asociaciones'));
        } elseif ($user->isGerente) {
            $gerente = Gerente::find($user->id);
            $asociacion = $gerente->asociacion;
            return view('conductores.create', compact('asociacion'));
        } else {
            abort(403);
        }
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'        => 'required|string|max:100',
            'email'       => 'required|email|unique:users,email',
            'ci'          => 'required|string|max:30|unique:conductors,ci',
            'nroLicencia' => 'required|string|max:50|unique:conductors,nroLicencia',
        ]);

        if ($user->isAdmin) {
            $request->validate([
                'asociacion_id' => 'required|exists:asociacions,id',
            ]);
            $asociacion_id = $request->asociacion_id;
        } elseif ($user->isGerente) {
            $gerente = Gerente::find($user->id);
            $asociacion_id = $gerente->asociacion->id;
        } else {
            abort(403);
        }

        // Crear el usuario
        $nuevoUser = User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => bcrypt($request->ci), // O genera una contraseña segura luego
            'isConductor' => true,
        ]);
        // Crear el conductor
        Conductor::create([
            'id'           => $nuevoUser->id,
            'ci'           => $request->ci,
            'nroLicencia'  => $request->nroLicencia,
            'asociacion_id'=> $asociacion_id,
        ]);

        return redirect()->route('conductores.index')->with('success', 'Conductor creado correctamente.');
    }

    public function edit($id)
    {
        $user = Auth::user();
        $conductor = Conductor::with('usuario', 'asociacion')->findOrFail($id);

        if ($user->isAdmin) {
            $asociaciones = Asociacion::all();
            return view('conductores.edit', compact('conductor', 'asociaciones'));
        } elseif ($user->isGerente) {
            $gerente = Gerente::find($user->id);
            if ($conductor->asociacion_id != $gerente->asociacion->id) {
                abort(403);
            }
            $asociacion = $gerente->asociacion;
            return view('conductores.edit', compact('conductor', 'asociacion'));
        } else {
            abort(403);
        }
    }

    public function update(Request $request, $id)
    {
        $conductor = Conductor::findOrFail($id);
        $user = $conductor->usuario;
        $authUser = Auth::user();

        $request->validate([
            'name'        => 'required|string|max:100',
            'email'       => 'required|email|unique:users,email,'.$user->id,
            'ci'          => 'required|string|max:30|unique:conductors,ci,'.$id,
            'nroLicencia' => 'required|string|max:50|unique:conductors,nroLicencia,'.$id,
        ]);

        if ($authUser->isAdmin) {
            $request->validate([
                'asociacion_id' => 'required|exists:asociacions,id',
            ]);
            $asociacion_id = $request->asociacion_id;
        } elseif ($authUser->isGerente) {
            $gerente = Gerente::find($authUser->id);
            $asociacion_id = $gerente->asociacion->id;
        } else {
            abort(403);
        }

        // Actualizar usuario
        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);
        // Actualizar conductor
        $conductor->update([
            'ci'            => $request->ci,
            'nroLicencia'   => $request->nroLicencia,
            'asociacion_id' => $asociacion_id,
        ]);

        return redirect()->route('conductores.index')->with('success', 'Conductor actualizado correctamente.');
    }

    public function destroy($id)
    {
        $conductor = Conductor::findOrFail($id);
        // Eliminar usuario también (por onDelete cascade)
        $conductor->delete();
        return redirect()->route('conductores.index')->with('success', 'Conductor eliminado correctamente.');
    }

    public function toggleActive($id)
    {
        $conductor = Conductor::with('usuario')->findOrFail($id);
        $usuario = $conductor->usuario;
        $usuario->isActive = !$usuario->isActive;
        $usuario->save();
        return redirect()->route('conductores.index')->with('success', 'Estado actualizado correctamente.');
    }
}
