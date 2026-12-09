<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\User;
use Illuminate\Http\Request;

class MascotaController extends Controller
{
    // CONSULTAR: lista todas las mascotas con su dueño
    public function index()
    {
        $mascotas = Mascota::with('usuario')->get();
        return view('mascotas.index', compact('mascotas'));
    }

    // Muestra el formulario para registrar una mascota
    public function create()
    {
        $usuarios = User::all(); // Para elegir el dueño
        return view('mascotas.create', compact('usuarios'));
    }

    // INSERTAR: valida y guarda la nueva mascota
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'           => 'required|string|max:50',
            'especie'          => 'required|string|max:30',
            'raza'             => 'nullable|string|max:50',
            'sexo'             => 'required|string|max:20',
            'fecha_nacimiento' => 'nullable|date',
            'id_usuario'       => 'required|exists:users,id',
        ]);

        Mascota::create($datos);

        return redirect()->route('mascotas.index')
                         ->with('exito', 'Mascota registrada correctamente.');
    }

    // Muestra el formulario con los datos actuales para editar
    public function edit(Mascota $mascota)
    {
        $usuarios = User::all();
        return view('mascotas.edit', compact('mascota', 'usuarios'));
    }

    // ACTUALIZAR: valida y guarda los cambios
    public function update(Request $request, Mascota $mascota)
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

        return redirect()->route('mascotas.index')
                         ->with('exito', 'Mascota actualizada correctamente.');
    }

    // ELIMINAR: borra la mascota
    public function destroy(Mascota $mascota)
    {
        $mascota->delete();

        return redirect()->route('mascotas.index')
                         ->with('exito', 'Mascota eliminada correctamente.');
    }
}