<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Juan',
                'lastname' => 'Pérez',
                'email' => 'juan.perez@example.com',
                'country' => 'Colombia',
                'phone' => '3001234567',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'María',
                'lastname' => 'González',
                'email' => 'maria.gonzalez@example.com',
                'country' => 'México',
                'phone' => '3002345678',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Carlos',
                'lastname' => 'Rodríguez',
                'email' => 'carlos.rodriguez@example.com',
                'country' => 'Argentina',
                'phone' => '3003456789',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Ana',
                'lastname' => 'Martínez',
                'email' => 'ana.martinez@example.com',
                'country' => 'España',
                'phone' => '3004567890',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Luis',
                'lastname' => 'Sánchez',
                'email' => 'luis.sanchez@example.com',
                'country' => 'Chile',
                'phone' => '3005678901',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Laura',
                'lastname' => 'López',
                'email' => 'laura.lopez@example.com',
                'country' => 'Perú',
                'phone' => '3006789012',
                'password' => Hash::make('password123'),
            ],
            [
                'name' => 'Pedro',
                'lastname' => 'Fernández',
                'email' => 'pedro.fernandez@example.com',
                'country' => 'Ecuador',
                'phone' => '3007890123',
                'password' => Hash::make('password123'),
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}

