<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- RUTAS PUBLICAS ---
// cualquier persona puede acceder a ellas para registrarse o entrar
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// --- SOLUCION AL ERROR DE REDIRECCION ---
// creamos una ruta 'login' falsa que solo devuelve error 401.
// asi, cuando Laravel intente redirigir aqui por error, obtendra el JSON correcto.
Route::get('/login', function () {
    return response()->json(['message' => 'No autorizado. Por favor inicie sesion.'], 401);
})->name('login');

// --- RUTAS PROTEGIDAS ---
// solo accesibles si se envia un token valido en la cabecera
Route::middleware('auth:sanctum')->group(function () {
    
    // ruta para obtener los datos del usuario logueado
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // --- RUTA PRODUCTO TOP ---
    // ruta para acceder a la función del mejor producto
    Route::get('/products/top-rated', [ProductController::class, 'topProduct']);

    // --- RUTAS DE PRODUCTOS ---
    // apiResource crea automaticamente las 5 rutas (get, post, put, delete)
    Route::apiResource('products', ProductController::class);

    // --- RUTA PARA CREAR RESEÑA ---
    // POST /api/products/{id}/reviews
    // usamos store del ReviewController
    Route::post('/products/{id}/reviews', [\App\Http\Controllers\ReviewController::class, 'store']);

});