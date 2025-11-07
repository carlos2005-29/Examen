<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Delivery;
use Illuminate\Validation\Rule;


class DeliveryController extends Controller
{
    public function index()
    {
        $deliveries = Delivery::included()->filter()->sort()->getOrPaginate();

        return response()->json($deliveries);
    }

    // Crear un nuevo delivery
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'gender' => 'required|string|max:45',
            'birth_date' => 'required|string|max:45',
            'vehicle_type' => 'required|string|max:45',
            'dni_document_front' => 'required|string|max:45',
            'dni_document_back' => 'required|string|max:45',
            'driving_license' => 'required|string|max:45',
            'transit_license' => 'required|string|max:45',
            'mandatory_insurance' => 'required|string|max:45',
            'profile_photo' => 'required|string|max:45',
            'users_iduser' => 'required|exists:users,id',
        ]);

        $delivery = Delivery::create($validatedData);

        return response()->json($delivery, 201);
    }

    public function show($id)
    {
        $delivery = Delivery::findOrFail($id);

        return response()->json($delivery);
    }

    // Actualizar un delivery existente
    public function update(Request $request, $id)
    {
        $delivery = Delivery::findOrFail($id);

        $validatedData = $request->validate([
            'gender' => 'sometimes|string|max:45',
            'birth_date' => 'sometimes|string|max:45',
            'vehicle_type' => 'sometimes|string|max:45',
            'dni_document_front' => 'sometimes|string|max:45',
            'dni_document_back' => 'sometimes|string|max:45',
            'driving_license' => 'sometimes|string|max:45',
            'transit_license' => 'sometimes|string|max:45',
            'mandatory_insurance' => 'sometimes|string|max:45',
            'profile_photo' => 'sometimes|string|max:45',
            'users_iduser' => 'sometimes|exists:users,id',
        ]);

        $delivery->update($validatedData);

        return response()->json($delivery);
    }

    public function destroy($id)
    {
        // 1. Encontrar el delivery por ID. Falla con 404 si no existe.
        $delivery = Delivery::findOrFail($id);

        // 2. Eliminar el registro.
        $delivery->delete();

        // 3. Devolver una respuesta 204 (No Content)
        return response()->json(null, 204);
    }
}

