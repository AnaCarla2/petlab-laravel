<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MascotaApiController extends Controller
{
    // CONSULTAR: devuelve todas las mascotas en JSON (código 200)
    public function index(): JsonResponse
    {
        return response()->json(Mascota::with('usuario')->get());
    }

    // INSERTAR: valida y guarda una mascota (código 201 = creada)
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'nombre'           => 'required|string|max:50',
            'especie'          => 'required|string|max:30',
            'raza'             => 'nullable|string|max:50',
            'sexo'             => 'required|string|max:20',
            'fecha_nacimiento' => 'nullable|date',
            'id_usuario'       => 'required|exists:users,id',
        ]);

        $mascota = Mascota::create($datos);

        return response()->json($mascota, 201);
    }

    // CONSULTAR UNA: devuelve una mascota por su id
    public function show(Mascota $mascota): JsonResponse
    {
        return response()->json($mascota->load('usuario'));
    }

    // ACTUALIZAR: valida y guarda los cambios (código 200)
    public function update(Request $request, Mascota $mascota): JsonResponse
    {
        $datos = $request->validate([
            'nombre'           => 'required|string|max:50',
            'especie'          => 'required|string|max:30',
            'raza'             => 'nullable|string|max:50',
            'sexo'             => 'required|string|max:20',
            'fecha_nacimiento' => 'nullable|date',
            'id_usuario'       => 'required|exists:users,id',
        ]);

        $mascota->update($datos);

        return response()->json($mascota);
    }

    // ELIMINAR: borra la mascota (código 204 = sin contenido)
    public function destroy(Mascota $mascota): JsonResponse
    {
        $mascota->delete();

        return response()->json(null, 204);
    }
}