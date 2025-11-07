<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->included()
            ->filter()
            ->sort()
            ->getOrPaginate();

        return response()->json($products);
    }

    // Crear un nuevo producto
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:45',
            'description' => 'required|string|max:45',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|string|max:255',
            'categories_idcategory' => 'required|exists:categories,idcategory',
            'companies_idcompany' => 'required|exists:companies,idcompany',
        ]);

        $product = Product::create($validatedData);

        // Cargar relaciones si se solicitan
        if ($request->has('included')) {
            $relations = explode(',', $request->get('included'));
            $product->load($relations);
        }

        return response()->json($product, 201);
    }

    public function show(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Cargar relaciones si se solicitan
        if ($request->has('included')) {
            $relations = explode(',', $request->get('included'));
            $product->load($relations);
        }

        return response()->json($product);
    }

    // Actualizar un producto existente
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'sometimes|string|max:45',
            'description' => 'sometimes|string|max:45',
            'price' => 'sometimes|numeric|min:0',
            'quantity' => 'sometimes|integer|min:0',
            'image' => 'nullable|string|max:255',
            'categories_idcategory' => 'sometimes|exists:categories,idcategory',
            'companies_idcompany' => 'sometimes|exists:companies,idcompany',
        ]);

        $product->update($validatedData);

        // Cargar relaciones si se solicitan
        if ($request->has('included')) {
            $relations = explode(',', $request->get('included'));
            $product->load($relations);
        }

        return response()->json($product);
    }

    public function destroy($id)
    {
        // 1. Encontrar el producto por ID. Falla con 404 si no existe.
        $product = Product::findOrFail($id);

        // 2. Eliminar el registro.
        $product->delete();

        // 3. Devolver una respuesta 204 (No Content)
        return response()->json(null, 204);
    }
}

