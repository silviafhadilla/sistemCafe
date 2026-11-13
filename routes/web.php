<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', [LoginController::class, 'showLoginForm']);

Route::get ('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('dashboard/manajer', function () {
    return view('manajer.dashboard');
})->middleware('auth')->name('dashboard.manajer');

Route::get('dashboard/kasir', function () {
    return view('kasir.dashboard');
})->middleware('auth')->name('dashboard.kasir');

Route::get('/manajer/menu', [App\Http\Controllers\MenuController::class, 'index'])
    ->middleware('auth')
    ->name('manajer.menu');

Route::delete('/manajer/menu/{id}', [App\Http\Controllers\MenuController::class, 'destroy'])
    ->middleware('auth')
    ->name('manajer.menu.destroy');
