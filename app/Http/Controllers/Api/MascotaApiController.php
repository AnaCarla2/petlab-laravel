<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMascotaRequest;
use App\Http\Requests\UpdateMascotaRequest;
use App\Models\Mascota;
use Illuminate\Http\JsonResponse;

/**
 * API REST del módulo de mascotas: consultar, insertar, actualizar y eliminar.
 */
class MascotaApiController extends Controller
{
    /**
     * GET /api/mascotas: lista las mascotas con su propietario (200).
     */
    public function index(): JsonResponse
    {
        return response()->json(Mascota::with('usuario')->get());
    }

    /**
     * POST /api/mascotas: registra una mascota validada (201).
     */
    public function store(StoreMascotaRequest $request): JsonResponse
    {
        $mascota = Mascota::create($request->validated());

        return response()->json($mascota, 201);
    }

    /**
     * GET /api/mascotas/{mascota}: muestra una mascota; si no existe, 404.
     */
    public function show(Mascota $mascota): JsonResponse
    {
        return response()->json($mascota->load('usuario'));
    }

    /**
     * PUT/PATCH /api/mascotas/{mascota}: actualiza una mascota (200).
     */
    public function update(UpdateMascotaRequest $request, Mascota $mascota): JsonResponse
    {
        $mascota->update($request->validated());

        return response()->json($mascota);
    }

    /**
     * DELETE /api/mascotas/{mascota}: elimina una mascota (204).
     */
    public function destroy(Mascota $mascota): JsonResponse
    {
        $mascota->delete();

        return response()->json(null, 204);
    }
}
