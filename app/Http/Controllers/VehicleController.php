<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::included()->filter()->sort()->getOrPaginate();

        return response()->json($vehicles);
    }

    // Crear un nuevo vehículo
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'brand' => 'required|string|max:45',
            'model' => 'required|string|max:45',
            'year' => 'required|string|max:45',
            'plate' => 'required|string|max:45',
            'type' => 'required|string|max:45',
            'deliveries_iddelivery' => 'required|exists:deliveries,iddelivery',
        ]);

        $vehicle = Vehicle::create($validatedData);

        return response()->json($vehicle, 201);
    }

    public function show($id)
    {
        $vehicle = Vehicle::findOrFail($id);

        return response()->json($vehicle);
    }

    // Actualizar un vehículo existente
    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);

        $validatedData = $request->validate([
            'brand' => 'sometimes|string|max:45',
            'model' => 'sometimes|string|max:45',
            'year' => 'sometimes|string|max:45',
            'plate' => 'sometimes|string|max:45',
            'type' => 'sometimes|string|max:45',
            'deliveries_iddelivery' => 'sometimes|exists:deliveries,iddelivery',
        ]);

        $vehicle->update($validatedData);

        return response()->json($vehicle);
    }

    public function destroy($id)
    {
        // 1. Encontrar el vehículo por ID. Falla con 404 si no existe.
        $vehicle = Vehicle::findOrFail($id);

        // 2. Eliminar el registro.
        $vehicle->delete();

        // 3. Devolver una respuesta 204 (No Content)
        return response()->json(null, 204);
    }
}

