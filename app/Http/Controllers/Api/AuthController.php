<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Servicio web de autenticación de PetLab: registro, inicio y cierre de sesión.
 */
class AuthController extends Controller
{
    /**
     * POST /api/registro: crea un usuario nuevo.
     */
    public function register(Request $request): JsonResponse
    {
        // Valida los datos: el correo actúa como nombre de usuario y no puede repetirse
        $datos = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        // La contraseña nunca se guarda en texto plano: se cifra con hash
        $usuario = User::create([
            'name'     => $datos['name'],
            'email'    => $datos['email'],
            'password' => Hash::make($datos['password']),
        ]);

        // 201 = recurso creado
        return response()->json([
            'mensaje' => 'Usuario registrado correctamente',
            'usuario' => $usuario,
        ], 201);
    }

    /**
     * POST /api/login: autentica con usuario (correo) y contraseña.
     */
    public function login(Request $request): JsonResponse
    {
        $credenciales = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Busca al usuario y compara la contraseña recibida con el hash guardado
        $usuario = User::where('email', $credenciales['email'])->first();

        if (! $usuario || ! Hash::check($credenciales['password'], $usuario->password)) {
            // 401 = no autenticado: se responde igual si falla el usuario o la clave
            return response()->json([
                'mensaje' => 'Error en la autenticación',
            ], 401);
        }

        // Crea un token de acceso para las siguientes peticiones
        $token = $usuario->createToken('petlab')->plainTextToken;

        // 200 = autenticación correcta
        return response()->json([
            'mensaje' => 'Autenticación satisfactoria',
            'usuario' => $usuario,
            'token'   => $token,
        ], 200);
    }

    /**
     * POST /api/logout: cierra la sesión eliminando el token actual.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['mensaje' => 'Sesión cerrada correctamente']);
    }
}