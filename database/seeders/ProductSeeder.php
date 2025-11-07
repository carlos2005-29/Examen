<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Smartphone Samsung',
                'description' => 'Teléfono inteligente de última generación',
                'price' => '500000',
                'quantity' => '10',
                'image' => 'smartphone_1.jpg',
                'categories_idcategory' => 1,
                'companies_idcompany' => 1,
            ],
            [
                'name' => 'Camiseta Deportiva',
                'description' => 'Camiseta de algodón para deportes',
                'price' => '50000',
                'quantity' => '25',
                'image' => 'camiseta_1.jpg',
                'categories_idcategory' => 2,
                'companies_idcompany' => 2,
            ],
            [
                'name' => 'Arroz Premium',
                'description' => 'Arroz de alta calidad',
                'price' => '15000',
                'quantity' => '50',
                'image' => 'arroz_1.jpg',
                'categories_idcategory' => 3,
                'companies_idcompany' => 3,
            ],
            [
                'name' => 'Sofá Moderno',
                'description' => 'Sofá cómodo para sala',
                'price' => '1200000',
                'quantity' => '5',
                'image' => 'sofa_1.jpg',
                'categories_idcategory' => 4,
                'companies_idcompany' => 4,
            ],
            [
                'name' => 'Balón de Fútbol',
                'description' => 'Balón oficial de fútbol',
                'price' => '80000',
                'quantity' => '15',
                'image' => 'balon_1.jpg',
                'categories_idcategory' => 5,
                'companies_idcompany' => 5,
            ],
            [
                'name' => 'Crema Facial',
                'description' => 'Crema hidratante para el rostro',
                'price' => '45000',
                'quantity' => '30',
                'image' => 'crema_1.jpg',
                'categories_idcategory' => 6,
                'companies_idcompany' => 6,
            ],
            [
                'name' => 'Libro de Programación',
                'description' => 'Guía completa de programación',
                'price' => '75000',
                'quantity' => '20',
                'image' => 'libro_1.jpg',
                'categories_idcategory' => 7,
                'companies_idcompany' => 7,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}

