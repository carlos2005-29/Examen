<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::included()->filter()->sort()->getOrPaginate();

        return response()->json($orders);
    }

    // Crear una nueva orden
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'date' => 'required|date',
            'name_customer' => 'required|string|max:45',
            'address' => 'required|string|max:45',
            'phone' => 'required|string|max:45',
            'status' => 'required|string|max:45',
            'quantity' => 'required|string|max:45',
            'products_idproduct' => 'nullable|exists:products,idproduct',
            'services_idservice' => 'nullable|exists:services,idservice',
            'companies_idcompany' => 'required|exists:companies,idcompany',
            'users_iduser' => 'required|exists:users,id',
        ]);

        $order = Order::create($validatedData);

        return response()->json($order, 201);
    }

    public function show($id)
    {
        $order = Order::findOrFail($id);

        return response()->json($order);
    }

    // Actualizar una orden existente
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validatedData = $request->validate([
            'date' => 'sometimes|date',
            'name_customer' => 'sometimes|string|max:45',
            'address' => 'sometimes|string|max:45',
            'phone' => 'sometimes|string|max:45',
            'status' => 'sometimes|string|max:45',
            'quantity' => 'sometimes|string|max:45',
            'products_idproduct' => 'nullable|exists:products,idproduct',
            'services_idservice' => 'nullable|exists:services,idservice',
            'companies_idcompany' => 'sometimes|exists:companies,idcompany',
            'users_iduser' => 'sometimes|exists:users,id',
        ]);

        $order->update($validatedData);

        return response()->json($order);
    }

    public function destroy($id)
    {
        // 1. Encontrar la orden por ID. Falla con 404 si no existe.
        $order = Order::findOrFail($id);

        // 2. Eliminar el registro.
        $order->delete();

        // 3. Devolver una respuesta 204 (No Content)
        return response()->json(null, 204);
    }
}

