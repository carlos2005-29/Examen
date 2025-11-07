<?php

namespace Database\Seeders;

use App\Models\Delivery;
use Illuminate\Database\Seeder;

class DeliverySeeder extends Seeder
{
    public function run(): void
    {
        $deliveries = [
            [
                'gender' => 'Masculino',
                'birth_date' => '1990-01-15',
                'vehicle_type' => 'Moto',
                'dni_document_front' => 'dni_front_1.jpg',
                'dni_document_back' => 'dni_back_1.jpg',
                'driving_license' => 'license_1.jpg',
                'transit_license' => 'transit_1.jpg',
                'mandatory_insurance' => 'insurance_1.pdf',
                'profile_photo' => 'profile_1.jpg',
                'users_iduser' => 1,
            ],
            [
                'gender' => 'Femenino',
                'birth_date' => '1992-03-20',
                'vehicle_type' => 'Bicicleta',
                'dni_document_front' => 'dni_front_2.jpg',
                'dni_document_back' => 'dni_back_2.jpg',
                'driving_license' => 'license_2.jpg',
                'transit_license' => 'transit_2.jpg',
                'mandatory_insurance' => 'insurance_2.pdf',
                'profile_photo' => 'profile_2.jpg',
                'users_iduser' => 2,
            ],
            [
                'gender' => 'Masculino',
                'birth_date' => '1988-05-10',
                'vehicle_type' => 'Carro',
                'dni_document_front' => 'dni_front_3.jpg',
                'dni_document_back' => 'dni_back_3.jpg',
                'driving_license' => 'license_3.jpg',
                'transit_license' => 'transit_3.jpg',
                'mandatory_insurance' => 'insurance_3.pdf',
                'profile_photo' => 'profile_3.jpg',
                'users_iduser' => 3,
            ],
            [
                'gender' => 'Femenino',
                'birth_date' => '1995-07-25',
                'vehicle_type' => 'Moto',
                'dni_document_front' => 'dni_front_4.jpg',
                'dni_document_back' => 'dni_back_4.jpg',
                'driving_license' => 'license_4.jpg',
                'transit_license' => 'transit_4.jpg',
                'mandatory_insurance' => 'insurance_4.pdf',
                'profile_photo' => 'profile_4.jpg',
                'users_iduser' => 4,
            ],
            [
                'gender' => 'Masculino',
                'birth_date' => '1991-09-30',
                'vehicle_type' => 'Bicicleta',
                'dni_document_front' => 'dni_front_5.jpg',
                'dni_document_back' => 'dni_back_5.jpg',
                'driving_license' => 'license_5.jpg',
                'transit_license' => 'transit_5.jpg',
                'mandatory_insurance' => 'insurance_5.pdf',
                'profile_photo' => 'profile_5.jpg',
                'users_iduser' => 5,
            ],
            [
                'gender' => 'Femenino',
                'birth_date' => '1993-11-12',
                'vehicle_type' => 'Moto',
                'dni_document_front' => 'dni_front_6.jpg',
                'dni_document_back' => 'dni_back_6.jpg',
                'driving_license' => 'license_6.jpg',
                'transit_license' => 'transit_6.jpg',
                'mandatory_insurance' => 'insurance_6.pdf',
                'profile_photo' => 'profile_6.jpg',
                'users_iduser' => 6,
            ],
            [
                'gender' => 'Masculino',
                'birth_date' => '1989-12-05',
                'vehicle_type' => 'Carro',
                'dni_document_front' => 'dni_front_7.jpg',
                'dni_document_back' => 'dni_back_7.jpg',
                'driving_license' => 'license_7.jpg',
                'transit_license' => 'transit_7.jpg',
                'mandatory_insurance' => 'insurance_7.pdf',
                'profile_photo' => 'profile_7.jpg',
                'users_iduser' => 7,
            ],
        ];

        foreach ($deliveries as $delivery) {
            Delivery::create($delivery);
        }
    }
}

