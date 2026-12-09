@extends('layouts.app')
@section('titulo', 'Editar mascota')

@section('contenido')
    <h2>Editar mascota</h2>
    <form action="{{ route('mascotas.update', $mascota) }}" method="POST">
        @method('PUT')
        @include('mascotas._form')
    </form>
@endsection