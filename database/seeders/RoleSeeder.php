<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Administrador'],
            ['name' => 'Usuario'],
            ['name' => 'Empresa'],
            ['name' => 'Repartidor'],
            ['name' => 'Cliente'],
            ['name' => 'Moderador'],
            ['name' => 'Editor'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}

