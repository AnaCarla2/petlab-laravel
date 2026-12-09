@extends('layouts.app')
@section('titulo', 'Mascotas')

@section('contenido')
    <h2>Mascotas registradas</h2>
    <a href="{{ route('mascotas.create') }}" class="btn">+ Nueva mascota</a>

    <table>
        <tr>
            <th>Nombre</th><th>Especie</th><th>Raza</th><th>Sexo</th>
            <th>Nacimiento</th><th>Dueño</th><th>Acciones</th>
        </tr>
        {{-- Recorre cada mascota que envía el controlador --}}
        @forelse ($mascotas as $mascota)
            <tr>
                <td>{{ $mascota->nombre }}</td>
                <td>{{ $mascota->especie }}</td>
                <td>{{ $mascota->raza }}</td>
                <td>{{ $mascota->sexo }}</td>
                <td>{{ $mascota->fecha_nacimiento }}</td>
                <td>{{ $mascota->usuario->name }}</td>
                <td>
                    <a href="{{ route('mascotas.edit', $mascota) }}" class="btn">Editar</a>
                    <form action="{{ route('mascotas.destroy', $mascota) }}" method="POST"
                          style="display:inline" onsubmit="return confirm('¿Eliminar esta mascota?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-rojo">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7">No hay mascotas registradas.</td></tr>
        @endforelse
    </table>
@endsection