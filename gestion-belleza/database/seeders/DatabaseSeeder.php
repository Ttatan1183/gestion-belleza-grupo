<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Service;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear el Administrador (RF B2)
        User::create([
            'name' => 'Administrador Principal',
            'email' => 'admin@belleza.com',
            'password' => Hash::make('admin123'), // Contraseña encriptada (RF RNF5)
            'phone' => '3001234567',
            'role' => 'admin',
        ]);

        // 2. Crear Servicios de prueba (Para que la lista no esté vacía - RF C1)
        $servicios = [
            ['name' => 'Manicura Básica', 'price' => 25000, 'duration_minutes' => 30],
            ['name' => 'Pedicura Spa', 'price' => 45000, 'duration_minutes' => 60],
            ['name' => 'Corte de Cabello', 'price' => 35000, 'duration_minutes' => 45],
            ['name' => 'Cepillado', 'price' => 20000, 'duration_minutes' => 30],
        ];

        foreach ($servicios as $s) {
            Service::create($s);
        }
    }
}
