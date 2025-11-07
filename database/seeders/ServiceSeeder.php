<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Reparación de Celulares',
                'description' => 'Servicio de reparación de dispositivos móviles',
                'price' => '50000',
                'image' => 'reparacion_1.jpg',
                'categories_idcategory' => 1,
                'companies_idcompany' => 1,
            ],
            [
                'name' => 'Diseño de Moda',
                'description' => 'Servicio de diseño personalizado de ropa',
                'price' => '150000',
                'image' => 'diseno_1.jpg',
                'categories_idcategory' => 2,
                'companies_idcompany' => 2,
            ],
            [
                'name' => 'Catering para Eventos',
                'description' => 'Servicio de catering para eventos',
                'price' => '300000',
                'image' => 'catering_1.jpg',
                'categories_idcategory' => 3,
                'companies_idcompany' => 3,
            ],
            [
                'name' => 'Diseño de Interiores',
                'description' => 'Servicio de diseño y decoración de interiores',
                'price' => '500000',
                'image' => 'interiores_1.jpg',
                'categories_idcategory' => 4,
                'companies_idcompany' => 4,
            ],
            [
                'name' => 'Entrenamiento Personal',
                'description' => 'Servicio de entrenamiento personalizado',
                'price' => '80000',
                'image' => 'entrenamiento_1.jpg',
                'categories_idcategory' => 5,
                'companies_idcompany' => 5,
            ],
            [
                'name' => 'Tratamiento Facial',
                'description' => 'Servicio de tratamiento facial profesional',
                'price' => '120000',
                'image' => 'tratamiento_1.jpg',
                'categories_idcategory' => 6,
                'companies_idcompany' => 6,
            ],
            [
                'name' => 'Clases de Programación',
                'description' => 'Servicio de clases personalizadas de programación',
                'price' => '100000',
                'image' => 'clases_1.jpg',
                'categories_idcategory' => 7,
                'companies_idcompany' => 7,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}

