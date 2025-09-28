<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí registramos las rutas de la API.
| Para pruebas rápidas, /usuarios/listUsers no requiere auth, 
| el resto sigue protegido con auth:sanctum.
|
*/

// Ruta para obtener el usuario autenticado
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

//  Ruta de prueba para listar usuarios sin autenticación
Route::prefix('usuarios')->group(function () {
    Route::get('/listUsers', [UsuarioController::class, 'index']); // SIN auth
});

//  Rutas protegidas de usuarios (CRUD)
Route::middleware('auth:sanctum')->prefix('usuarios')->group(function () {
    Route::post('/addUser', [UsuarioController::class, 'store']);
    Route::get('/getUser/{id}', [UsuarioController::class, 'show']);
    Route::put('/updateUser/{id}', [UsuarioController::class, 'update']);
    Route::delete('/deleteUser/{id}', [UsuarioController::class, 'destroy']);
});

// Login público (no requiere token)
Route::post('/login', [AuthController::class, 'login']);

// Logout (requiere token válido)
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
