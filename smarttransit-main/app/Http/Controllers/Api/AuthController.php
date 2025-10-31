<?php
// File: app/Http/Controllers/api/AuthController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'push_token' => 'nullable|string'
        ]);

        // Eager load relaciones necesarias, incluyendo puntos de rutas para conductores
        $user = User::with([
            'conductor.asociacion:id,nombre,isActive',
            'conductor.vehiculo.linea.rutas.puntos:id,ruta_id,latitud,longitud,orden',
            'conductor.vehiculo.linea.rutas:id,linea_id,descripcion,sentido,frecuencia,duracionRecorrido,longitud',
            'conductor.vehiculo:id,modelo,año,placa,color,fotoPlaca,fotoFrontalLateral,isActive,isApproved,linea_id,conductor_id',
            'pasajero.recargas:id,pasajero_id,monto,fecha,created_at',
            'pasajero.solicitudEstudiantes:id,pasajero_id,fotoComprobante,observacion,isPending,isApproved,created_at',
            'pasajero.tarjeta:id,pasajero_id,codigo,isActive', // NUEVA LÍNEA
        ])->where('email', $request->email)
            ->select('id', 'name', 'email', 'sexo', 'isConductor', 'isPasajero', 'isActive', 'password')
            ->first();

        if (
            !$user ||
            !$user->isActive ||
            !Hash::check($request->password, $user->password)
        ) {
            return response()->json(['message' => 'Credenciales inválidas o usuario inactivo'], 401);
        }

        if (!$user->isPasajero && !$user->isConductor) {
            return response()->json(['message' => 'Solo pasajeros y conductores pueden iniciar sesión en la app'], 403);
        }

        // Validación de asociación activa solo si es conductor
        if ($user->isConductor) {
            $conductor = $user->conductor;
            if (
                !$conductor ||
                !$conductor->asociacion ||
                !$conductor->asociacion->isActive
            ) {
                return response()->json(['message' => 'La asociación del conductor está inactiva'], 403);
            }
        }

        // Guarda push_token si corresponde
        if ($request->push_token && $user->isConductor && $user->conductor) {
            $user->conductor->update(['push_token' => $request->push_token]);
        }
        if ($request->push_token && $user->isPasajero && $user->pasajero) {
            $user->pasajero->update(['push_token' => $request->push_token]);
        }

        $token = $user->createToken('mobile')->plainTextToken;

        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'sexo' => $user->sexo,
            'isConductor' => $user->isConductor,
            'isPasajero' => $user->isPasajero,
        ];

        // PASAJERO
        if ($user->isPasajero && $user->pasajero) {
            $pasajero = $user->pasajero;
            $userData['saldo'] = $pasajero->saldo;
            $userData['isEstudiante'] = $pasajero->isEstudiante;
            $userData['fotoCarnet'] = $pasajero->fotoCarnet;

            // Recargas (últimas 50)
            $userData['recargas'] = $pasajero->recargas
                ->sortByDesc('fecha')
                ->take(50)
                ->values()
                ->map(function ($recarga) {
                    return [
                        'id' => $recarga->id,
                        'monto' => $recarga->monto,
                        'fecha' => $recarga->fecha,
                        'created_at' => $recarga->created_at,
                    ];
                })->toArray();

            // Verificación de estudiante (última)
            $ultimaSolicitud = $pasajero->solicitudEstudiantes->sortByDesc('created_at')->first();
            $userData['verificacionEstudiante'] = $ultimaSolicitud
                ? [
                    'id' => $ultimaSolicitud->id,
                    'isPending' => $ultimaSolicitud->isPending,
                    'isApproved' => $ultimaSolicitud->isApproved,
                    'fotoComprobante' => $ultimaSolicitud->fotoComprobante,
                    'observacion' => $ultimaSolicitud->observacion,
                ]
                : null;

            $tarjeta = $pasajero->tarjeta;
            $userData['tarjeta_nfc'] = $tarjeta ? [
                'id' => $tarjeta->id,
                'codigo' => $tarjeta->codigo,
                'isActive' => $tarjeta->isActive,
                'created_at' => $tarjeta->created_at,
            ] : null;
        }

        // CONDUCTOR
        if ($user->isConductor && $user->conductor) {
            $conductor = $user->conductor;
            $asociacion = $conductor->asociacion;

            $userData['ci'] = $conductor->ci;
            $userData['nroLicencia'] = $conductor->nroLicencia;
            $userData['asociacion_id'] = $conductor->asociacion_id;
            $userData['asociacion_nombre'] = $asociacion ? $asociacion->nombre : null;
            $userData['asociacion_activa'] = $asociacion ? $asociacion->isActive : false;

            // Vehículo asignado (solo uno)
            $vehiculo = $conductor->vehiculo;
            if ($vehiculo) {
                $linea = $vehiculo->linea;
                $userData['vehiculo'] = [
                    'id' => $vehiculo->id,
                    'modelo' => $vehiculo->modelo,
                    'anio' => $vehiculo->año,
                    'placa' => $vehiculo->placa,
                    'color' => $vehiculo->color,
                    'foto_placa' => $vehiculo->fotoPlaca,
                    'foto_frontal_lateral' => $vehiculo->fotoFrontalLateral,
                    'isActive' => $vehiculo->isActive,
                    'isApproved' => $vehiculo->isApproved,
                    'linea_id' => $vehiculo->linea_id,
                    'linea_numero' => $linea ? $linea->numero : null,
                    'puedeUsarse' => $vehiculo->isActive && $vehiculo->isApproved,
                    'estado' => $vehiculo->isActive && $vehiculo->isApproved ? 'activo' : 'inactivo',
                ];

                // Línea y rutas de la línea del vehículo
                if ($linea) {
                    $userData['linea'] = [
                        'id' => $linea->id,
                        'numero' => $linea->numero,
                        'horaInicio' => $linea->horaInicio,
                        'horaFin' => $linea->horaFin,
                        'foto' => $linea->foto,
                        'rutas' => $linea->rutas->map(function ($ruta) {
                            return [
                                'id' => $ruta->id,
                                'descripcion' => $ruta->descripcion,
                                'sentido' => $ruta->sentido,
                                'frecuencia' => $ruta->frecuencia,
                                'duracionRecorrido' => $ruta->duracionRecorrido,
                                'longitud' => $ruta->longitud,
                                'puntos' => $ruta->puntos->sortBy('orden')->map(function ($punto) {
                                    return [
                                        'id' => $punto->id,
                                        'latitud' => $punto->latitud,
                                        'longitud' => $punto->longitud,
                                        'orden' => $punto->orden,
                                    ];
                                })->values(),
                            ];
                        })->values(),
                    ];
                } else {
                    $userData['linea'] = null;
                }
            } else {
                $userData['vehiculo'] = null;
                $userData['linea'] = null;
            }
        }

        return response()->json([
            'access_token' => $token,
            'user' => $userData,
        ]);
    }

    // El método me() puede optimizarse igual que login() usando eager loading
    public function me(Request $request)
    {
        $user = User::with([
            'conductor.asociacion:id,nombre,isActive',
            'conductor.vehiculo.linea.rutas.puntos:id,ruta_id,latitud,longitud,orden',
            'conductor.vehiculo.linea.rutas:id,linea_id,descripcion,sentido,frecuencia,duracionRecorrido,longitud',
            'conductor.vehiculo:id,modelo,año,placa,color,fotoPlaca,fotoFrontalLateral,isActive,isApproved,linea_id,conductor_id',
            'pasajero.recargas:id,pasajero_id,monto,fecha,created_at',
            'pasajero.solicitudEstudiantes:id,pasajero_id,fotoComprobante,observacion,isPending,isApproved,created_at',
            'pasajero.tarjeta:id,pasajero_id,codigo,isActive', // NUEVA LÍNEA
        ])->find($request->user()->id);

        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'sexo' => $user->sexo,
            'isConductor' => $user->isConductor,
            'isPasajero' => $user->isPasajero,
        ];

        // PASAJERO
        if ($user->isPasajero && $user->pasajero) {
            $pasajero = $user->pasajero;
            $userData['saldo'] = $pasajero->saldo;
            $userData['isEstudiante'] = $pasajero->isEstudiante;
            $userData['fotoCarnet'] = $pasajero->fotoCarnet;

            $userData['recargas'] = $pasajero->recargas
                ->sortByDesc('fecha')
                ->take(50)
                ->values()
                ->map(function ($recarga) {
                    return [
                        'id' => $recarga->id,
                        'monto' => $recarga->monto,
                        'fecha' => $recarga->fecha,
                        'created_at' => $recarga->created_at,
                    ];
                })->toArray();

            $ultimaSolicitud = $pasajero->solicitudEstudiantes->sortByDesc('created_at')->first();
            $userData['verificacionEstudiante'] = $ultimaSolicitud
                ? [
                    'id' => $ultimaSolicitud->id,
                    'isPending' => $ultimaSolicitud->isPending,
                    'isApproved' => $ultimaSolicitud->isApproved,
                    'fotoComprobante' => $ultimaSolicitud->fotoComprobante,
                    'observacion' => $ultimaSolicitud->observacion,
                ]
                : null;

            $tarjeta = $pasajero->tarjeta;
            $userData['tarjeta_nfc'] = $tarjeta ? [
                'id' => $tarjeta->id,
                'codigo' => $tarjeta->codigo,
                'isActive' => $tarjeta->isActive,
                'created_at' => $tarjeta->created_at,
            ] : null;
        }

        // CONDUCTOR
        if ($user->isConductor && $user->conductor) {
            $conductor = $user->conductor;
            $asociacion = $conductor->asociacion;

            $userData['ci'] = $conductor->ci;
            $userData['nroLicencia'] = $conductor->nroLicencia;
            $userData['asociacion_id'] = $conductor->asociacion_id;
            $userData['asociacion_nombre'] = $asociacion ? $asociacion->nombre : null;
            $userData['asociacion_activa'] = $asociacion ? $asociacion->isActive : false;

            $vehiculo = $conductor->vehiculo;
            if ($vehiculo) {
                $linea = $vehiculo->linea;
                $userData['vehiculo'] = [
                    'id' => $vehiculo->id,
                    'modelo' => $vehiculo->modelo,
                    'anio' => $vehiculo->año,
                    'placa' => $vehiculo->placa,
                    'color' => $vehiculo->color,
                    'foto_placa' => $vehiculo->fotoPlaca,
                    'foto_frontal_lateral' => $vehiculo->fotoFrontalLateral,
                    'isActive' => $vehiculo->isActive,
                    'isApproved' => $vehiculo->isApproved,
                    'linea_id' => $vehiculo->linea_id,
                    'linea_numero' => $linea ? $linea->numero : null,
                    'puedeUsarse' => $vehiculo->isActive && $vehiculo->isApproved,
                    'estado' => $vehiculo->isActive && $vehiculo->isApproved ? 'activo' : 'inactivo',
                ];

                if ($linea) {
                    $userData['linea'] = [
                        'id' => $linea->id,
                        'numero' => $linea->numero,
                        'horaInicio' => $linea->horaInicio,
                        'horaFin' => $linea->horaFin,
                        'foto' => $linea->foto,
                        'rutas' => $linea->rutas->map(function ($ruta) {
                            return [
                                'id' => $ruta->id,
                                'descripcion' => $ruta->descripcion,
                                'sentido' => $ruta->sentido,
                                'frecuencia' => $ruta->frecuencia,
                                'duracionRecorrido' => $ruta->duracionRecorrido,
                                'longitud' => $ruta->longitud,
                                'puntos' => $ruta->puntos->sortBy('orden')->map(function ($punto) {
                                    return [
                                        'id' => $punto->id,
                                        'latitud' => $punto->latitud,
                                        'longitud' => $punto->longitud,
                                        'orden' => $punto->orden,
                                    ];
                                })->values(),
                            ];
                        })->values(),
                    ];
                } else {
                    $userData['linea'] = null;
                }
            } else {
                $userData['vehiculo'] = null;
                $userData['linea'] = null;
            }
        }

        return response()->json([
            'user' => $userData
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        // Limpia el push_token según el tipo de usuario
        if ($user->isPasajero && $user->pasajero) {
            $user->pasajero->push_token = null;
            $user->pasajero->save();
        }
        if ($user->isConductor && $user->conductor) {
            $user->conductor->push_token = null;
            $user->conductor->save();
        }

        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sesión cerrada']);
    }
}
