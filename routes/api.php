<?php
use App\Http\Controllers\Api\MascotaApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// API REST de mascotas: GET, POST, PUT y DELETE
// Se le pone prefijo 'api.mascotas' al nombre para no chocar con las rutas web
Route::apiResource('mascotas', MascotaApiController::class)->names('api.mascotas');
Route::get('usuarios', fn () => \App\Models\User::select('id', 'name')->get());