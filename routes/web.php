<?php

use App\Http\Controllers\MascotaController;
use Illuminate\Support\Facades\Route;

// Página de inicio
Route::get('/', function () {
    return view('welcome');
});

// Rutas del CRUD de mascotas (index, create, store, edit, update, destroy)
Route::resource('mascotas', MascotaController::class)->except(['show']);
Route::view('/panel-mascotas', 'mascotas.panel');
