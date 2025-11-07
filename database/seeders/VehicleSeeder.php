<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;


class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = [
            [
                'brand' => 'Yamaha',
                'model' => 'FZ 2.0',
                'year' => '2020',
                'plate' => 'ABC123',
                'type' => 'Moto',
                'deliveries_iddelivery' => 1,
            ],
            [
                'brand' => 'Trek',
                'model' => 'Mountain Bike',
                'year' => '2021',
                'plate' => 'BIC001',
                'type' => 'Bicicleta',
                'deliveries_iddelivery' => 2,
            ],
            [
                'brand' => 'Toyota',
                'model' => 'Corolla',
                'year' => '2019',
                'plate' => 'XYZ789',
                'type' => 'Carro',
                'deliveries_iddelivery' => 3,
            ],
            [
                'brand' => 'Honda',
                'model' => 'CBR 150',
                'year' => '2022',
                'plate' => 'DEF456',
                'type' => 'Moto',
                'deliveries_iddelivery' => 4,
            ],
            [
                'brand' => 'Specialized',
                'model' => 'Road Bike',
                'year' => '2023',
                'plate' => 'BIC002',
                'type' => 'Bicicleta',
                'deliveries_iddelivery' => 5,
            ],
            [
                'brand' => 'Suzuki',
                'model' => 'GSX-R 150',
                'year' => '2021',
                'plate' => 'GHI789',
                'type' => 'Moto',
                'deliveries_iddelivery' => 6,
            ],
            [
                'brand' => 'Nissan',
                'model' => 'Sentra',
                'year' => '2020',
                'plate' => 'JKL012',
                'type' => 'Carro',
                'deliveries_iddelivery' => 7,
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}

