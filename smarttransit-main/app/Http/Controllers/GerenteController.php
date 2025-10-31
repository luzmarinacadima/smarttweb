<?php
// File: app/Http/Controllers/GerenteController.php
namespace App\Http\Controllers;

use App\Models\Gerente;
use App\Models\User;
use Illuminate\Http\Request;

class GerenteController extends Controller
{
    public function index()
    {
        $gerentes = Gerente::with('usuario')->get();
        return view('gerentes.index', compact('gerentes'));
    }

    public function create()
    {
        return view('gerentes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'ci' => 'required|string|max:30|unique:gerentes,ci',
        ]);

        // Crea el usuario y gerente
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->ci),
            'isGerente' => true,
        ]);

        Gerente::create([
            'id' => $user->id,
            'ci' => $request->ci,
        ]);

        return redirect()->route('gerentes.index')->with('success', 'Gerente creado correctamente.');
    }

    public function show($id)
    {
        $gerente = Gerente::with('usuario')->findOrFail($id);
        return view('gerentes.show', compact('gerente'));
    }

    public function edit($id)
    {
        $gerente = Gerente::with('usuario')->findOrFail($id);
        return view('gerentes.edit', compact('gerente'));
    }

    public function update(Request $request, $id)
    {
        $gerente = Gerente::findOrFail($id);
        $user = $gerente->usuario;

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'ci' => 'required|string|max:30|unique:gerentes,ci,' . $gerente->id,
        ]);

        // Actualiza datos
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        $gerente->update([
            'ci' => $request->ci,
        ]);

        return redirect()->route('gerentes.index')->with('success', 'Gerente actualizado.');
    }

    public function destroy($id)
    {
        $gerente = Gerente::findOrFail($id);
        $user = $gerente->usuario;
        $user->delete(); // Elimina el usuario y el gerente (por FK)
        return redirect()->route('gerentes.index')->with('success', 'Gerente eliminado.');
    }

    public function toggleActive($id)
    {
        $gerente = Gerente::findOrFail($id);
        $user = $gerente->usuario;
        $user->isActive = !$user->isActive;
        $user->save();
        return redirect()->route('gerentes.index')->with('success', 'Estado actualizado.');
    }
}
