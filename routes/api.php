<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MascotaApiController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API REST de mascotas: GET, POST, PUT y DELETE
// Se le pone prefijo 'api.mascotas' al nombre para no chocar con las rutas web
Route::apiResource('mascotas', MascotaApiController::class)->names('api.mascotas');
Route::get('usuarios', fn () => User::select('id', 'name')->get());
// Servicio web de autenticación
Route::post('registro', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
