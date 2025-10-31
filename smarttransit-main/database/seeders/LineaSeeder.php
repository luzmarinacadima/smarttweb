<?php

namespace Database\Seeders;

use App\Models\Asociacion;
use App\Models\Gerente;
use App\Models\Linea;
use App\Models\Ruta;
use Illuminate\Database\Seeder;
use App\Models\User;

class LineaSeeder extends Seeder
{
    public function run()
    {
        $user = User::create([
            'name' => 'Jorge Ortiz',
            'email' => 'jorge@gmail.com',
            'password' => bcrypt('1234'),
            'isGerente' => true,
        ]);

        $gerente = Gerente::create([
            'id' => $user->id,
            'ci' => '513513',
        ]);

        $asociacion = Asociacion::create([
            'nombre' => '28 de Junio',
            'ubicacion' => 'Calle Falsa 5151',
            'saldo' => 0,
            'isActive' => true,
            'gerente_id' => $gerente->id,
        ]);

        // Crea 2 líneas para esa asociación
        $linea1 = Linea::create([
            'numero' => 'Línea 1 Central',
            'horaInicio' => '05:00:00',
            'horaFin' => '23:00:00',
            'asociacion_id' => $asociacion->id
        ]);
        $linea2 = Linea::create([
            'numero' => 'Línea 2 Sur',
            'horaInicio' => '06:00:00',
            'horaFin' => '22:00:00',
            'asociacion_id' => $asociacion->id
        ]);

        // Crea 2 rutas para cada línea
        $ruta1 = Ruta::create([
            'linea_id' => $linea1->id,
            'descripcion' => 'Ruta ida central',
            'longitud' => 4500,
            'frecuencia' => 10,
            'duracionRecorrido' => 40,
            'sentido' => 'ida',
        ]);
        $ruta2 = Ruta::create([
            'linea_id' => $linea1->id,
            'descripcion' => 'Ruta vuelta central',
            'longitud' => 4600,
            'frecuencia' => 10,
            'duracionRecorrido' => 42,
            'sentido' => 'vuelta',
        ]);
        $ruta3 = Ruta::create([
            'linea_id' => $linea2->id,
            'descripcion' => 'Ruta ida sur',
            'longitud' => 4000,
            'frecuencia' => 15,
            'duracionRecorrido' => 38,
            'sentido' => 'ida',
        ]);
        $ruta4 = Ruta::create([
            'linea_id' => $linea2->id,
            'descripcion' => 'Ruta vuelta sur',
            'longitud' => 4100,
            'frecuencia' => 15,
            'duracionRecorrido' => 39,
            'sentido' => 'vuelta',
        ]);
    }
}
