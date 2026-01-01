<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminKategoriAduanController;
use App\Http\Controllers\Admin\AdminUserController;


Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// ======================
// MASYARAKAT
// ======================
Route::middleware(['auth', 'verified', 'role:masyarakat'])->group(function () {

    Route::get('/dashboard', [UserController::class, 'dashboard'])
        ->name('masyarakat.dashboard');

    Route::get('/riwayat', [UserController::class, 'riwayat'])
        ->name('masyarakat.riwayat');

    // Profile khusus masyarakat
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Pengaduan: wajib profile complete
    Route::middleware('profile.complete')->group(function () {

        Route::get('/pengaduan/create', [PengaduanController::class, 'create'])
            ->name('masyarakat.pengaduan.create');

        Route::post('/pengaduan/store', [PengaduanController::class, 'store'])
            ->name('masyarakat.pengaduan.store');
    });
});

// ======================
// ADMIN (Sysadmin)
// ======================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('dashboard');
    Route::resource('kategori', AdminKategoriAduanController::class);
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::patch('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
});


// ======================
// PETUGAS
// ======================
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {

    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');

    Route::get('/pengaduan', [PetugasController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{pengaduan}', [PetugasController::class, 'show'])->name('pengaduan.show');

    Route::patch('/pengaduan/{pengaduan}/status', [PetugasController::class, 'updateStatus'])->name('pengaduan.status');

    Route::post('/pengaduan/{pengaduan}/tanggapan', [PetugasController::class, 'storeTanggapan'])->name('pengaduan.tanggapan');
});

require __DIR__ . '/auth.php';
