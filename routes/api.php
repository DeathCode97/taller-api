<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Ejemplo;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrdenesServicioController;
use App\Http\Controllers\CitasController;

// Rutas públicas de autenticación (con límite de intentos)
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Para definir recursos sin seguir los principios rest como tal, se coloca la ruta/recursoadicional
Route::get("/usuarios", [UsuariosController::class, "index"]);

// ORDENES DE SERVICIO
Route::get("/ordenes/estadisticas", [OrdenesServicioController::class, "obtenerEstadisticas"]);
Route::get("/ordenes", [OrdenesServicioController::class, "index"]);

// CITAS
Route::get("/citas", [CitasController::class, "index"]);
Route::patch("/citas/{id}", [CitasController::class, "update"]);



// Middleware ya configurado para proteger rutas que requieren autenticación con Sanctum
Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('ejemploUser', [UsuariosController::class, "ejemploUser"]);
});