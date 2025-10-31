<?php

namespace Database\Seeders;

use App\Models\Asociacion;
use App\Models\Gerente;
use Illuminate\Database\Seeder;
use App\Models\User;

class AsociacionSeeder extends Seeder
{
    public function run(): void
    {

        $user = User::create([
            'name' => 'Gerente Prueba',
            'email' => 'gerente@prueba.com',
            'password' => bcrypt('1234'),
            'isGerente' => true,
        ]);

        $gerente = Gerente::create([
            'id' => $user->id,
            'ci' => '1234567',
        ]);

        $asociacion = Asociacion::create([
            'nombre' => 'Asociación Ejemplo',
            'ubicacion' => 'Calle Falsa 123',
            'saldo' => 0,
            'isActive' => true,
            'gerente_id' => $gerente->id,
        ]);
    }
}
