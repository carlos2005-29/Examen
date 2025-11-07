<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        // Asignar roles a usuarios
        $users = User::all();
        $roles = Role::all();

        // Asignar roles aleatorios a cada usuario
        foreach ($users as $index => $user) {
            // Cada usuario tiene al menos un rol
            $role = $roles->random();
            $user->roles()->attach($role->idrole);

            // Algunos usuarios tienen múltiples roles
            if ($index % 2 == 0 && $roles->count() > 1) {
                $secondRole = $roles->where('idrole', '!=', $role->idrole)->random();
                $user->roles()->attach($secondRole->idrole);
            }
        }
    }
}

