<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // funcion para registrar nuevos usuarios en el sistema
    public function register(Request $request)
    {
        // validamos que los datos vengan correctos antes de crear nada
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        // creamos el usuario en la base de datos
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            // encriptamos la contrasena por seguridad
            'password' => Hash::make($validatedData['password']),
        ]);

        // generamos un token de acceso para este usuario
        $token = $user->createToken('auth_token')->plainTextToken;

        // retornamos la respuesta en formato json con el token
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    // funcion para iniciar sesion y obtener un token
    public function login(Request $request)
    {
        // intentamos autenticar con el email y contrasena proporcionados
        if (!Auth::attempt($request->only('email', 'password'))) {
            // si fallan las credenciales, retornamos error 401 (no autorizado)
            return response()->json([
                'message' => 'Credenciales invalidas'
            ], 401);
        }

        // si la autenticacion es exitosa, buscamos al usuario
        $user = User::where('email', $request['email'])->firstOrFail();

        // generamos un nuevo token para esta sesion
        $token = $user->createToken('auth_token')->plainTextToken;

        // retornamos el token al usuario
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }
}