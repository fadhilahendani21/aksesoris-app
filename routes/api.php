<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;

// ===== AUTH ROUTES =====
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::post('logout',  [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('me',       [AuthController::class, 'me']);
    });
});

// ===== PRODUK ROUTES (protected by JWT) =====
Route::middleware('auth:api')->group(function () {
    Route::get('produk',         [ProdukController::class, 'index']);
    Route::get('produk/{id}',    [ProdukController::class, 'show']);
    Route::post('produk',        [ProdukController::class, 'store']);
    Route::put('produk/{id}',    [ProdukController::class, 'update']);
    Route::delete('produk/{id}', [ProdukController::class, 'destroy']);

    Route::get('user/role', function() {
    return response()->json([
        'status' => 'success',
        'role'   => Auth::guard('api')->user()->role
    ]);
});
});
