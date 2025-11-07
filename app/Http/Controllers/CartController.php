<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::included()->filter()->sort()->getOrPaginate();

        return response()->json($carts);
    }

    // Crear un nuevo carrito
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'quantity' => 'required|integer',
            'users_iduser' => 'required|exists:users,id',
            'products_idproduct' => 'nullable|exists:products,idproduct',
            'services_idservice' => 'nullable|exists:services,idservice',
        ]);

        $cart = Cart::create($validatedData);

        return response()->json($cart, 201);
    }

    public function show($id)
    {
        $cart = Cart::findOrFail($id);

        return response()->json($cart);
    }

    // Actualizar un carrito existente
    public function update(Request $request, $id)
    {
        $cart = Cart::findOrFail($id);

        $validatedData = $request->validate([
            'quantity' => 'sometimes|integer',
            'users_iduser' => 'sometimes|exists:users,id',
            'products_idproduct' => 'nullable|exists:products,idproduct',
            'services_idservice' => 'nullable|exists:services,idservice',
        ]);

        $cart->update($validatedData);

        return response()->json($cart);
    }

    public function destroy($id)
    {
        // 1. Encontrar el carrito por ID. Falla con 404 si no existe.
        $cart = Cart::findOrFail($id);

        // 2. Eliminar el registro.
        $cart->delete();

        // 3. Devolver una respuesta 204 (No Content)
        return response()->json(null, 204);
    }
}

