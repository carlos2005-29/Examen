<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [
            [
                'date' => '2025-01-15',
                'name_customer' => 'Juan Pérez',
                'address' => 'Calle 123 #45-67',
                'phone' => '3001234567',
                'status' => 'Pendiente',
                'quantity' => '2',
                'products_idproduct' => 1,
                'services_idservice' => null,
                'companies_idcompany' => 1,
                'users_iduser' => 1,
            ],
            [
                'date' => '2025-01-16',
                'name_customer' => 'María González',
                'address' => 'Avenida Principal 789',
                'phone' => '3002345678',
                'status' => 'En proceso',
                'quantity' => '1',
                'products_idproduct' => null,
                'services_idservice' => 1,
                'companies_idcompany' => 1,
                'users_iduser' => 2,
            ],
            [
                'date' => '2025-01-17',
                'name_customer' => 'Carlos Rodríguez',
                'address' => 'Carrera 50 #30-20',
                'phone' => '3003456789',
                'status' => 'Completado',
                'quantity' => '3',
                'products_idproduct' => 2,
                'services_idservice' => null,
                'companies_idcompany' => 2,
                'users_iduser' => 3,
            ],
            [
                'date' => '2025-01-18',
                'name_customer' => 'Ana Martínez',
                'address' => 'Calle 80 #10-15',
                'phone' => '3004567890',
                'status' => 'Pendiente',
                'quantity' => '1',
                'products_idproduct' => null,
                'services_idservice' => 2,
                'companies_idcompany' => 2,
                'users_iduser' => 4,
            ],
            [
                'date' => '2025-01-19',
                'name_customer' => 'Luis Sánchez',
                'address' => 'Avenida 68 #25-40',
                'phone' => '3005678901',
                'status' => 'En proceso',
                'quantity' => '5',
                'products_idproduct' => 3,
                'services_idservice' => null,
                'companies_idcompany' => 3,
                'users_iduser' => 5,
            ],
            [
                'date' => '2025-01-20',
                'name_customer' => 'Laura López',
                'address' => 'Calle 100 #50-30',
                'phone' => '3006789012',
                'status' => 'Completado',
                'quantity' => '2',
                'products_idproduct' => null,
                'services_idservice' => 3,
                'companies_idcompany' => 3,
                'users_iduser' => 6,
            ],
            [
                'date' => '2025-01-21',
                'name_customer' => 'Pedro Fernández',
                'address' => 'Carrera 15 #20-10',
                'phone' => '3007890123',
                'status' => 'Pendiente',
                'quantity' => '1',
                'products_idproduct' => 4,
                'services_idservice' => null,
                'companies_idcompany' => 4,
                'users_iduser' => 7,
            ],
        ];

        foreach ($orders as $order) {
            Order::create($order);
        }
    }
}

