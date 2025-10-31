<?php
// File: app/Http/Controllers/PasajeroController.php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pasajero;
use App\Models\Tarjeta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class PasajeroController extends Controller
{
    public function index()
    {
        // Eager loading de usuario y tarjeta
        $pasajeros = Pasajero::with(['usuario', 'tarjeta'])->paginate(20);
        return view('pasajeros.index', compact('pasajeros'));
    }

    public function create()
    {
        return view('pasajeros.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:6',
            'sexo'      => 'nullable|string|in:M,F',
            'fotoCarnet' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name'        => $request->name,
                'email'       => $request->email,
                'password'    => Hash::make($request->password),
                'sexo'        => $request->sexo,
                'isPasajero'  => true,
                'isActive'    => true,
            ]);

            $rutaCarnet = null;
            $isEstudiante = false;
            if ($request->hasFile('fotoCarnet')) {
                $rutaCarnet = $request->file('fotoCarnet')->store('pasajeros/carnet', 'public');
                $isEstudiante = true;
            }

            Pasajero::create([
                'id'           => $user->id,
                'saldo'        => 0,
                'isEstudiante' => $isEstudiante,
                'fotoCarnet'   => $rutaCarnet,
            ]);

            DB::commit();
            return redirect()->route('pasajeros.index')->with('success', 'Pasajero registrado correctamente.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error al registrar pasajero: ' . $e->getMessage());
        }
    }

    public function show(Pasajero $pasajero)
    {
        $pasajero->load(['usuario', 'tarjeta', 'solicitudEstudiantePendiente']);
        return view('pasajeros.show', compact('pasajero'));
    }


    public function edit(Pasajero $pasajero)
    {
        $pasajero->load('usuario');
        return view('pasajeros.edit', compact('pasajero'));
    }

    public function update(Request $request, Pasajero $pasajero)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email,' . $pasajero->id,
            'sexo'      => 'nullable|string|in:M,F',
            'password'  => 'nullable|string|min:6',
        ]);

        $usuario = $pasajero->usuario;
        $usuario->name = $request->name;
        $usuario->email = $request->email;
        $usuario->sexo = $request->sexo;
        if ($request->filled('password')) {
            $usuario->password = Hash::make($request->password);
        }
        $usuario->save();

        return redirect()->route('pasajeros.index')->with('success', 'Pasajero actualizado correctamente.');
    }

    public function destroy(Pasajero $pasajero)
    {
        // Elimina usuario y pasajero (cascade)
        $user = $pasajero->user;
        $pasajero->delete();
        if ($user) $user->delete();
        return back()->with('success', 'Pasajero eliminado correctamente.');
    }

    public function toggleActive(Pasajero $pasajero)
    {
        $usuario = $pasajero->usuario;
        $usuario->isActive = !$usuario->isActive;
        $usuario->save();
        return back()->with('success', 'Estado actualizado.');
    }

    public function toggleEstudiante(Pasajero $pasajero)
    {
        // Quitar condición de estudiante y borrar comprobante
        $pasajero->isEstudiante = false;
        if ($pasajero->fotoCarnet) {
            Storage::disk('public')->delete($pasajero->fotoCarnet);
            $pasajero->fotoCarnet = null;
        }
        $pasajero->save();
        return back()->with('success', 'El pasajero ya no es estudiante.');
    }

    // Acción para mostrar formulario de "hacer estudiante"
    public function estudianteForm(Pasajero $pasajero)
    {
        // Solo si no es estudiante y no tiene solicitud pendiente
        if ($pasajero->isEstudiante || $pasajero->solicitudEstudiantePendiente) {
            return redirect()->route('pasajeros.index')->with('error', 'No se puede realizar esta acción.');
        }
        return view('pasajeros.estudiante', compact('pasajero'));
    }

    // Acción para registrar comprobante de estudiante
    public function hacerEstudiante(Request $request, Pasajero $pasajero)
    {
        $request->validate([
            'fotoCarnet' => 'required|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        // Si ya es estudiante o tiene solicitud pendiente, no permitir
        if ($pasajero->isEstudiante || $pasajero->solicitudEstudiantePendiente) {
            return redirect()->route('pasajeros.index')->with('error', 'No se puede realizar esta acción.');
        }

        $rutaCarnet = $request->file('fotoCarnet')->store('pasajeros/carnet', 'public');
        // Aquí puedes decidir si lo marcas como estudiante directo o creas una solicitud pendiente
        // Si es directo:
        $pasajero->isEstudiante = true;
        $pasajero->fotoCarnet = $rutaCarnet;
        $pasajero->save();

        return redirect()->route('pasajeros.show', $pasajero)->with('success', 'El pasajero ahora es estudiante.');
    }
}
