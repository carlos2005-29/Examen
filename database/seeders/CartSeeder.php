<?php

namespace Database\Seeders;

use App\Models\Cart;
use Illuminate\Database\Seeder;

class CartSeeder extends Seeder
{
    public function run(): void
    {
        $carts = [
            [
                'quantity' => 2,
                'users_iduser' => 1,
                'products_idproduct' => 1,
                'services_idservice' => null,
            ],
            [
                'quantity' => 1,
                'users_iduser' => 2,
                'products_idproduct' => null,
                'services_idservice' => 1,
            ],
            [
                'quantity' => 3,
                'users_iduser' => 3,
                'products_idproduct' => 2,
                'services_idservice' => null,
            ],
            [
                'quantity' => 1,
                'users_iduser' => 4,
                'products_idproduct' => null,
                'services_idservice' => 2,
            ],
            [
                'quantity' => 5,
                'users_iduser' => 5,
                'products_idproduct' => 3,
                'services_idservice' => null,
            ],
            [
                'quantity' => 2,
                'users_iduser' => 6,
                'products_idproduct' => null,
                'services_idservice' => 3,
            ],
            [
                'quantity' => 1,
                'users_iduser' => 7,
                'products_idproduct' => 4,
                'services_idservice' => null,
            ],
        ];

        foreach ($carts as $cart) {
            Cart::create($cart);
        }
    }
}

