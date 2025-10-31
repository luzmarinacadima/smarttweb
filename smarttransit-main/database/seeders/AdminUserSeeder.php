<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@smarttransit.com',
            'password' => Hash::make('1234'), // Cambia esta contraseña en producción
            'isAdmin' => true,
            'isActive' => true,
        ]);
    }
}
