<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\BahanController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\LaporanController;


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

Route::post('/manajer/menu', [App\Http\Controllers\MenuController::class, 'store'])
    ->middleware('auth')
    ->name('manajer.menu.store');


Route::get('/manajer/menu/{id}/edit', [App\Http\Controllers\MenuController::class, 'edit'])
    ->middleware('auth')
    ->name('manajer.menu.edit');

Route::put('/manajer/menu/{id}', [App\Http\Controllers\MenuController::class, 'update'])
    ->middleware('auth')
    ->name('manajer.menu.update');

Route::get('/manajer/resep', [App\Http\Controllers\ResepController::class, 'index'])
    ->middleware('auth')
    ->name('manajer.resep.index');

Route::post('/manajer/resep', [App\Http\Controllers\ResepController::class, 'store'])
    ->middleware('auth')
    ->name('manajer.resep.store');

Route::delete('/manajer/resep/{id}', [App\Http\Controllers\ResepController::class, 'destroy'])
    ->middleware('auth')
    ->name('manajer.resep.destroy');

Route::get('/manajer/bahan', [App\Http\Controllers\BahanController::class, 'index'])
    ->middleware('auth')
    ->name('manajer.bahan');

Route::post('/manajer/bahan', [App\Http\Controllers\BahanController::class, 'store'])
    ->middleware('auth')
    ->name('manajer.bahan.store');

Route::delete('/manajer/bahan/{id}', [App\Http\Controllers\BahanController::class, 'destroy'])
    ->middleware('auth')
    ->name('manajer.bahan.destroy');

Route::post('/manajer/bahan/sinkronisasi', [BahanController::class, 'sinkronisasiHargaBahan'])
    ->middleware('auth')
    ->name('manajer.bahan.sinkronisasi');

Route::get('/manajer/bahan/stok-masuk', [BahanController::class, 'indexStokMasuk'])
    ->name('manajer.stok-masuk.index');

Route::post('/manajer/bahan/stok-masuk', [BahanController::class, 'storeStokMasuk'])
    ->name('manajer.stok-masuk.store');

Route::middleware(['auth'])->group(function () {
    Route::get('/manajer/bahan/{id}/edit', [BahanController::class, 'editBahan'])
        ->name('manajer.bahan.edit');

    Route::put('/manajer/bahan/{id}', [BahanController::class, 'updateBahan'])
        ->name('manajer.bahan.update');
});

Route::post('/manajer/bahan/import', [BahanController::class, 'import'])
    ->name('manajer.bahan.import');

Route::post('/manajer/menu/import', [MenuController::class, 'import'])
    ->name('manajer.menu.import');

Route::post('/manajer/resep/import', [ResepController::class, 'import'])
    ->name('manajer.resep.import');

Route::middleware(['auth'])->prefix('kasir')
    ->name('kasir.')
    ->group(function () {
    Route::get('/dashboard', function () { return view('kasir.dashboard');})
    ->name('dashboard');
    Route::get('/pesanan', [PesananController::class, 'index'])
    ->name('pesanan.index');
    Route::get('/pesanan/create', [PesananController::class, 'create'])
    ->name('pesanan.create');
    Route::post('/pesanan', [PesananController::class, 'store'])
    ->name('pesanan.store');
    Route::patch('/pesanan/{id}/status', [PesananController::class, 'updateStatus'])
    ->name('pesanan.updateStatus');
    Route::patch('/pesanan/{id}/batal', [PesananController::class, 'cancel'])
    ->name('pesanan.cancel');

    Route::get('/pelanggan', [PelangganController::class, 'index'])
    ->name('pelanggan.index');
    Route::post('/pelanggan/{id}/reset-password', [PelangganController::class, 'resetPassword'])
    ->name('pelanggan.resetPassword');

    Route::get('/pesanan/{id}', [PesananController::class, 'show'])
    ->name('pesanan.show');

    Route::get('/pesanan/{id}/struk', [PesananController::class, 'struk'])
    ->name('pesanan.struk');
});

Route::middleware(['auth'])->prefix('manajer')->name('manajer.')->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});