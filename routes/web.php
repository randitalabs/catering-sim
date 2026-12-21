<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PesananController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $omzet = \App\Models\Pesanan::sum('total');
    $hpp = \App\Models\Pesanan::sum('total_hpp');
    $margin = \App\Models\Pesanan::sum('margin');
    $jumlah = \App\Models\Pesanan::count();
    return view('dashboard', compact('omzet', 'hpp', 'margin', 'jumlah'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
Route::middleware('auth')->group(function () {
    Route::resource('bahan', \App\Http\Controllers\BahanController::class)->except('show');
        Route::resource('pelanggan', \App\Http\Controllers\PelangganController::class)->except('show');
        Route::resource('menu', \App\Http\Controllers\MenuController::class)->except('show');
        Route::resource('stok-masuk', \App\Http\Controllers\StokMasukController::class)->only(['index', 'create', 'store', 'destroy']);
        Route::resource('pesanan', PesananController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
Route::patch('pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])->name('pesanan.status');
});