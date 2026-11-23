<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PelangganAuthController;
use App\Http\Controllers\Api\PelangganPesananController;

Route::post('/pelanggan/register', [PelangganAuthController::class, 'register']);
Route::post('/pelanggan/login', [PelangganAuthController::class, 'login']);


Route::prefix('pelanggan')->group(function () {
    Route::post('/register', [PelangganAuthController::class, 'register']);
    Route::post('/login', [PelangganAuthController::class, 'login']);
    Route::post('/lupa-password', [PelangganAuthController::class, 'lupaPassword']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [PelangganAuthController::class, 'logout']);
        Route::post('/change-password', [PelangganAuthController::class, 'changePassword']);
        Route::get('/menus', [PelangganPesananController::class, 'menus']);
        Route::get('/pesanan', [PelangganPesananController::class, 'index']);
        Route::post('/pesanan', [PelangganPesananController::class, 'store']);
    });
});