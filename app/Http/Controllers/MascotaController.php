<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMascotaRequest;
use App\Http\Requests\UpdateMascotaRequest;
use App\Models\Mascota;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * CRUD del módulo de mascotas con vistas Blade.
 */
class MascotaController extends Controller
{
    /**
     * Lista las mascotas con su propietario (consultar).
     */
    public function index(): View
    {
        $mascotas = Mascota::with('usuario')->get();

        return view('mascotas.index', compact('mascotas'));
    }

    /**
     * Muestra el formulario para registrar una mascota.
     */
    public function create(): View
    {
        $usuarios = User::all();

        return view('mascotas.create', compact('usuarios'));
    }

    /**
     * Guarda una mascota nueva (insertar).
     */
    public function store(StoreMascotaRequest $request): RedirectResponse
    {
        Mascota::create($request->validated());

        return redirect()->route('mascotas.index')
            ->with('exito', 'Mascota registrada correctamente.');
    }

    /**
     * Muestra el formulario con los datos actuales de la mascota.
     */
    public function edit(Mascota $mascota): View
    {
        $usuarios = User::all();

        return view('mascotas.edit', compact('mascota', 'usuarios'));
    }

    /**
     * Guarda los cambios de una mascota (actualizar).
     */
    public function update(UpdateMascotaRequest $request, Mascota $mascota): RedirectResponse
    {
        $mascota->update($request->validated());

        return redirect()->route('mascotas.index')
            ->with('exito', 'Mascota actualizada correctamente.');
    }

    /**
     * Elimina una mascota (eliminar).
     */
    public function destroy(Mascota $mascota): RedirectResponse
    {
        $mascota->delete();

        return redirect()->route('mascotas.index')
            ->with('exito', 'Mascota eliminada correctamente.');
    }
}
