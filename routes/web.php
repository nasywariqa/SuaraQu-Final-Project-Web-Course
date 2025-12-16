<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::get('/dashboard', [UserController::class, 'dashboard'])
//         ->middleware('role:masyarakat')
//         ->name('dashboard');
// });
Route::middleware(['auth', 'verified', 'role:masyarakat'])
    ->group(function () {

        Route::get('/dashboard', [UserController::class, 'dashboard'])
            ->name('masyarakat.dashboard');

        Route::get('/riwayat', [UserController::class, 'riwayat'])
            ->name('masyarakat.riwayat');

        Route::get('/pengaduan/create', [UserController::class, 'create'])
            ->name('masyarakat.pengaduan.create');
});


Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});

// Agent Routes
Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/petugas/dashboard', [PetugasController::class, 'dashboard'])->name('petugas.dashboard');
});
require __DIR__ . '/auth.php';
