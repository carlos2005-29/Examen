<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::included()->filter()->sort()->getOrPaginate();

        return response()->json($users);
    }

    // Crear un nuevo usuario
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:45',
            'lastname' => 'nullable|string|max:45',
            'email' => 'required|email|unique:users,email|max:45',
            'country' => 'nullable|string|max:45',
            'phone' => 'nullable|string|max:45',
            'password' => 'required|string|max:45',
        ]);

        $validatedData['password'] = bcrypt($validatedData['password']);
        $user = User::create($validatedData);

        return response()->json($user, 201);
    }

    public function show($id)
    {
        $user = User::findOrFail($id);

        return response()->json($user);
    }

    // Actualizar un usuario existente
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'sometimes|string|max:45',
            'lastname' => 'nullable|string|max:45',
            'email' => [
                'sometimes',
                'email',
                'max:45',
                Rule::unique('users', 'email')->ignore($user->id)
            ],
            'country' => 'nullable|string|max:45',
            'phone' => 'nullable|string|max:45',
            'password' => 'nullable|string|max:45',
        ]);

        if (isset($validatedData['password'])) {
            $validatedData['password'] = bcrypt($validatedData['password']);
        }

        $user->update($validatedData);

        return response()->json($user);
    }

    public function destroy($id)
    {
        // 1. Encontrar el usuario por ID. Falla con 404 si no existe.
        $user = User::findOrFail($id);

        // 2. Eliminar el registro.
        $user->delete();

        // 3. Devolver una respuesta 204 (No Content)
        return response()->json(null, 204);
    }
}

