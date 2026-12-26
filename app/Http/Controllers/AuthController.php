<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        //validar datos
        $credentials = $request->validate([
            "email" => "required|email",
            "password" => "required"
        ]);
        //autenticar
        if(!Auth::attempt($credentials)){
            return response()->json(["message" => "Credenciales Incorrecta"], 401);
        }
        //generar Token
        $token = $request->user()->createToken("Token Auth")->plainTextToken;

        return response()->json(["access_token" => $token, "user" => $request->user()]);
    }

    public function register(Request $request)
    {

    }

    public function profile(Request $request)
    {
        $user = $request->user();
        return response()->json($user, 200);
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        $user->tokens()->delete();
        return response()->json(["message"=>"Sesion cerrada"],200);
    }

}
