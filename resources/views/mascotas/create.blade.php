@extends('layouts.app')
@section('titulo', 'Nueva mascota')

@section('contenido')
    <h2>Registrar mascota</h2>
    <form action="{{ route('mascotas.store') }}" method="POST">
        @include('mascotas._form')
    </form>
@endsection