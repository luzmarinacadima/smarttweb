<?php
// File: app/Http/Controllers/api/PasajeroController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pasajero;
use App\Models\SolicitudEstudiante;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PasajeroController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:6',
            'sexo'      => 'nullable|string|in:M,F',
            'fotoCarnet' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
            'push_token' => 'nullable|string'
        ]);

        // Transacción para evitar registros huérfanos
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
            if ($request->hasFile('fotoCarnet')) {
                $rutaCarnet = $request->file('fotoCarnet')->store('pasajeros/carnet', 'public');
            }

            $pasajero = Pasajero::create([
                'id'          => $user->id,
                'saldo'       => 0,
                'isEstudiante' => false,
                'fotoCarnet'  => $rutaCarnet,
                'push_token'  => $request->push_token,
            ]);

            $verificacionEstudiante = null;
            if ($rutaCarnet) {
                $solicitud = SolicitudEstudiante::create([
                    'pasajero_id' => $pasajero->id,
                    'fotoComprobante' => $rutaCarnet,
                    'isPending' => true,
                    'isApproved' => false,
                ]);
                $verificacionEstudiante = [
                    'id' => $solicitud->id,
                    'isPending' => true,
                    'isApproved' => false,
                    'fotoComprobante' => $rutaCarnet,
                    'observacion' => null,
                ];
            }

            DB::commit();

            $token = $user->createToken('mobile')->plainTextToken;

            $userData = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'sexo' => $user->sexo,
                'isConductor' => false,
                'isPasajero' => true,
                'saldo' => $pasajero->saldo,
                'isEstudiante' => $pasajero->isEstudiante,
                'fotoCarnet' => $pasajero->fotoCarnet,
                'recargas' => [],
                'verificacionEstudiante' => $verificacionEstudiante,
            ];

            return response()->json([
                'access_token' => $token,
                'user' => $userData,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error al registrar pasajero', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'nullable|string|max:100',
            'sexo' => 'nullable|in:M,F',
            'password' => 'nullable|string|min:6|confirmed',
            'push_token' => 'nullable|string',
        ]);

        $updated = false;
        if ($request->name && $user->name !== $request->name) {
            $user->name = $request->name;
            $updated = true;
        }
        if ($request->sexo && $user->sexo !== $request->sexo) {
            $user->sexo = $request->sexo;
            $updated = true;
        }
        if ($request->password) {
            $user->password = Hash::make($request->password);
            $updated = true;
        }
        if ($updated) {
            $user->save();
        }

        if ($request->has('push_token') && $user->isPasajero && $user->pasajero) {
            $user->pasajero->push_token = $request->push_token;
            $user->pasajero->save();
        }

        return response()->json(['message' => 'Perfil actualizado']);
    }
    /*
    public function register(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:6',
            'sexo'      => 'nullable|string|in:M,F',
            'fotoCarnet' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
            'push_token' => 'nullable|string'
        ]);

        $user = User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'sexo'        => $request->sexo,
            'isPasajero'  => true,
            'isActive'    => true,
        ]);

        $rutaCarnet = null;
        if ($request->hasFile('fotoCarnet')) {
            $rutaCarnet = $request->file('fotoCarnet')->store('pasajeros/carnet', 'public');
        }

        $pasajero = Pasajero::create([
            'id'          => $user->id,
            'saldo'       => 0,
            'isEstudiante' => false,
            'fotoCarnet'  => $rutaCarnet,
            'push_token'  => $request->push_token,
        ]);

        // Si subió foto de carnet, crea solicitud de verificación de estudiante
        if ($rutaCarnet) {
            SolicitudEstudiante::create([
                'pasajero_id' => $pasajero->id,
                'fotoComprobante' => $rutaCarnet,
                'isPending' => true,
                'isApproved' => false,
            ]);
        }

        $token = $user->createToken('mobile')->plainTextToken;

        // --- Estructura de respuesta igual que login ---
        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'sexo' => $user->sexo,
            'isConductor' => false,
            'isPasajero' => true,
            'saldo' => $pasajero->saldo,
            'isEstudiante' => $pasajero->isEstudiante,
            'fotoCarnet' => $pasajero->fotoCarnet,
            'recargas' => [], // No tiene recargas al registrarse
            'verificacionEstudiante' => $rutaCarnet ? [
                'id' => $pasajero->solicitudEstudiantes()->latest()->first()->id,
                'isPending' => true,
                'isApproved' => false,
                'fotoComprobante' => $rutaCarnet,
                'observacion' => null,
            ] : null,
        ];

        return response()->json([
            'access_token' => $token,
            'user' => $userData,
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'nullable|string|max:100',
            'sexo' => 'nullable|in:M,F',
            'password' => 'nullable|string|min:6|confirmed',
            'push_token' => 'nullable|string',
        ]);

        if ($request->name) $user->name = $request->name;
        if ($request->sexo) $user->sexo = $request->sexo;
        if ($request->password) $user->password = Hash::make($request->password);

        if ($request->has('push_token') && $user->isPasajero) {
            $user->pasajero->push_token = $request->push_token;
            $user->pasajero->save();
        }

        $user->save();

        return response()->json(['message' => 'Perfil actualizado']);
    }
        */
}
