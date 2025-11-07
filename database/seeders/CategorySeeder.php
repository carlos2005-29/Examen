<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electrónica',
                'description' => 'Productos y servicios electrónicos',
                'companies_idcompany' => 1,
            ],
            [
                'name' => 'Ropa',
                'description' => 'Productos de moda y vestimenta',
                'companies_idcompany' => 2,
            ],
            [
                'name' => 'Alimentos',
                'description' => 'Productos alimenticios',
                'companies_idcompany' => 3,
            ],
            [
                'name' => 'Hogar',
                'description' => 'Artículos para el hogar',
                'companies_idcompany' => 4,
            ],
            [
                'name' => 'Deportes',
                'description' => 'Artículos deportivos',
                'companies_idcompany' => 5,
            ],
            [
                'name' => 'Belleza',
                'description' => 'Productos de belleza y cuidado personal',
                'companies_idcompany' => 6,
            ],
            [
                'name' => 'Libros',
                'description' => 'Libros y material educativo',
                'companies_idcompany' => 7,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}

