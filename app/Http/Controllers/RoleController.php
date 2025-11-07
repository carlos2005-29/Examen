<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use Illuminate\Validation\Rule;


class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::included()->filter()->sort()->getOrPaginate();

        return response()->json($roles);
    }

    // Crear un nuevo rol
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:45',
        ]);

        $role = Role::create($validatedData);

        return response()->json($role, 201);
    }

    public function show($id)
    {
        $role = Role::findOrFail($id);

        return response()->json($role);
    }

    // Actualizar un rol existente
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'sometimes|string|max:45',
        ]);

        $role->update($validatedData);

        return response()->json($role);
    }

    public function destroy($id)
    {
        // 1. Encontrar el rol por ID. Falla con 404 si no existe.
        $role = Role::findOrFail($id);

        // 2. Eliminar el registro.
        $role->delete();

        // 3. Devolver una respuesta 204 (No Content)
        return response()->json(null, 204);
    }
}

