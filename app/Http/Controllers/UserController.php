<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    use ApiResponse;

    public function __invoke():JsonResponse
    {
        $user = User::get();
        return $this->successResponse(data: $user, message: "Lista de usuarios");

    }

    public function create(Request $request){
        $validated = $request->validate([
            'ci' => ['required', 'string', 'unique:users,ci'],
            'name' => ['required', 'string', 'max:255'],
            'first_surname' => ['required', 'string', 'max:255'],
            'second_surname' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::create([
            'ci' => $validated['ci'],
            'name' => $validated['name'],
            'first_surname' => $validated['first_surname'],
            'second_surname' => $validated['second_surname'] ?? null,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json($user, 201);
    }

    public function show(int|string $id): JsonResponse
    {
        $user = User::findOrFail($id);
        return response()->json($user, 200);
    }

    public function update(Request $request, int|string $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'ci' => ['sometimes', 'string', 'unique:users,ci,' . $user->id],
            'name' => ['sometimes', 'string', 'max:255'],
            'first_surname' => ['sometimes', 'string', 'max:255'],
            'second_surname' => ['nullable', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'unique:users,email,' . $user->id],
            'password' => ['sometimes', 'string', 'min:6'],
        ]);

        if (array_key_exists('password', $validated)) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        return response()->json($user);
    }


    public function delete(Request $request, int|string $id): JsonResponse
    {
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(["message" => "Usuario eliminado"]);
    }
}
