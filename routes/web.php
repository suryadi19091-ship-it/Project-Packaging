<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KontainerController;
use App\Http\Controllers\SimulasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard Route (wired to controller for dynamic stats)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Barang CRUD and CSV Import
    Route::resource('barang', BarangController::class)->except(['create', 'show', 'edit']);
    Route::post('barang/import', [BarangController::class, 'import'])->name('barang.import');

    // Kontainer CRUD
    Route::resource('kontainer', KontainerController::class)->except(['create', 'show', 'edit']);

    // Simulasi routes
    Route::get('simulasi', [SimulasiController::class, 'index'])->name('simulasi.index');
    Route::get('simulasi/create', [SimulasiController::class, 'create'])->name('simulasi.create');
    Route::post('simulasi/run', [SimulasiController::class, 'run'])->name('simulasi.run');
    Route::post('simulasi', [SimulasiController::class, 'store'])->name('simulasi.store');
    Route::get('simulasi/{id}', [SimulasiController::class, 'show'])->name('simulasi.show');
    Route::delete('simulasi/{id}', [SimulasiController::class, 'destroy'])->name('simulasi.destroy');
    Route::get('simulasi/{id}/export-pdf', [SimulasiController::class, 'exportPdf'])->name('simulasi.export_pdf');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
