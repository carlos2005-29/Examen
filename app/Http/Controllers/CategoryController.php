<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::included()->filter()->sort()->getOrPaginate();

        return response()->json($categories);
    }

    // Crear una nueva categoría
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:45',
            'description' => 'required|string|max:45',
            'companies_idcompany' => 'required|exists:companies,idcompany',
        ]);

        $category = Category::create($validatedData);

        return response()->json($category, 201);
    }

    public function show($id)
    {
        $category = Category::findOrFail($id);

        return response()->json($category);
    }

    // Actualizar una categoría existente
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'sometimes|string|max:45',
            'description' => 'sometimes|string|max:45',
            'companies_idcompany' => 'sometimes|exists:companies,idcompany',
        ]);

        $category->update($validatedData);

        return response()->json($category);
    }

    public function destroy($id)
    {
        // 1. Encontrar la categoría por ID. Falla con 404 si no existe.
        $category = Category::findOrFail($id);

        // 2. Eliminar el registro.
        $category->delete();

        // 3. Devolver una respuesta 204 (No Content)
        return response()->json(null, 204);
    }
}

