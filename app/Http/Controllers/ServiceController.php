<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::included()->filter()->sort()->getOrPaginate();

        return response()->json($services);
    }

    // Crear un nuevo servicio
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:45',
            'description' => 'required|string|max:45',
            'price' => 'required|string|max:45',
            'image' => 'required|string|max:45',
            'categories_idcategory' => 'required|exists:categories,idcategory',
            'companies_idcompany' => 'required|exists:companies,idcompany',
        ]);

        $service = Service::create($validatedData);

        return response()->json($service, 201);
    }

    public function show($id)
    {
        $service = Service::findOrFail($id);

        return response()->json($service);
    }

    // Actualizar un servicio existente
    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'sometimes|string|max:45',
            'description' => 'sometimes|string|max:45',
            'price' => 'sometimes|string|max:45',
            'image' => 'sometimes|string|max:45',
            'categories_idcategory' => 'sometimes|exists:categories,idcategory',
            'companies_idcompany' => 'sometimes|exists:companies,idcompany',
        ]);

        $service->update($validatedData);

        return response()->json($service);
    }

    public function destroy($id)
    {
        // 1. Encontrar el servicio por ID. Falla con 404 si no existe.
        $service = Service::findOrFail($id);

        // 2. Eliminar el registro.
        $service->delete();

        // 3. Devolver una respuesta 204 (No Content)
        return response()->json(null, 204);
    }
}

