<?php
use App\Http\Controllers\Api\MascotaApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// API REST de mascotas: GET, POST, PUT y DELETE
// Se le pone prefijo 'api.mascotas' al nombre para no chocar con las rutas web
Route::apiResource('mascotas', MascotaApiController::class)->names('api.mascotas');
Route::get('usuarios', fn () => \App\Models\User::select('id', 'name')->get());
// Servicio web de autenticación
Route::post('registro', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');