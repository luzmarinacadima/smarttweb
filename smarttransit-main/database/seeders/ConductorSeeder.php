<?php

namespace Database\Seeders;

use App\Models\Conductor;
use App\Models\User;
use App\Models\Asociacion;
use Illuminate\Database\Seeder;

class ConductorSeeder extends Seeder
{
    public function run(): void
    {
        $asociaciones = Asociacion::whereIn('nombre', ['28 de Junio', 'Asociación Ejemplo'])->get()->keyBy('nombre');

        $conductores = [
            // Para "28 de Junio"
            [
                'name' => 'Carlos Pérez',
                'email' => 'carlos@demo.com',
                'ci' => '100001',
                'nroLicencia' => 'LIC-1001',
                'asociacion' => '28 de Junio',
            ],
            [
                'name' => 'Ana López',
                'email' => 'ana@demo.com',
                'ci' => '100002',
                'nroLicencia' => 'LIC-1002',
                'asociacion' => '28 de Junio',
            ],
            [
                'name' => 'Luis Gómez',
                'email' => 'luis@demo.com',
                'ci' => '100003',
                'nroLicencia' => 'LIC-1003',
                'asociacion' => '28 de Junio',
            ],
            // Para "Asociación Ejemplo"
            [
                'name' => 'María Ruiz',
                'email' => 'maria@demo.com',
                'ci' => '200001',
                'nroLicencia' => 'LIC-2001',
                'asociacion' => 'Asociación Ejemplo',
            ],
            [
                'name' => 'Pedro Sánchez',
                'email' => 'pedro@demo.com',
                'ci' => '200002',
                'nroLicencia' => 'LIC-2002',
                'asociacion' => 'Asociación Ejemplo',
            ],
            [
                'name' => 'Lucía Torres',
                'email' => 'lucia@demo.com',
                'ci' => '200003',
                'nroLicencia' => 'LIC-2003',
                'asociacion' => 'Asociación Ejemplo',
            ],
        ];

        foreach ($conductores as $data) {
            $asociacion = $asociaciones[$data['asociacion']] ?? null;
            if (!$asociacion) {
                $this->command->warn('No se encontró la asociación: ' . $data['asociacion']);
                continue;
            }

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => bcrypt('1234'),
                'isConductor' => true,
            ]);

            Conductor::create([
                'id' => $user->id,
                'ci' => $data['ci'],
                'nroLicencia' => $data['nroLicencia'],
                'asociacion_id' => $asociacion->id,
            ]);
        }
    }
}