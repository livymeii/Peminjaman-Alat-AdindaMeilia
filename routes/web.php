<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PeminjamController;


Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;

        if ($role == 'admin') return redirect()->route('admin.dashboard');
        if ($role == 'petugas') return redirect()->route('petugas.dashboard');
        if ($role == 'peminjam') return redirect()->route('peminjam.dashboard');
    }

    return view('welcome');
});


Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::middleware(['role:admin'])->prefix('admin')->group(function () {

        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

        // kategori
        Route::get('/kategori', [AdminController::class, 'kategori'])->name('admin.kategori');
        Route::post('/kategori', [AdminController::class, 'storeKategori'])->name('admin.kategori.store');
        Route::get('/kategori/{id}/edit', [AdminController::class, 'editKategori'])->name('admin.kategori.edit');
        Route::put('/kategori/{id}', [AdminController::class, 'updateKategori'])->name('admin.kategori.update');
        Route::delete('/kategori/{id}', [AdminController::class, 'destroyKategori'])->name('admin.kategori.destroy');

        // alat
        Route::get('/alat', [AdminController::class, 'alat'])->name('admin.alat');
        Route::post('/alat', [AdminController::class, 'storeAlat'])->name('admin.alat.store');
        Route::delete('/alat/{id}', [AdminController::class, 'destroyAlat'])->name('admin.alat.destroy');
        Route::get('/alat/{id}/edit', [AdminController::class, 'editAlat'])->name('admin.alat.edit');
        Route::put('/alat/{id}', [AdminController::class, 'updateAlat'])->name('admin.alat.update');

        // user
        Route::get('/user', [AdminController::class, 'user'])->name('admin.user');
        Route::post('/user', [AdminController::class, 'storeUser'])->name('admin.user.store');
        Route::get('/user/{id}/edit', [AdminController::class, 'editUser'])->name('admin.user.edit');
        Route::put('/user/{id}', [AdminController::class, 'updateUser'])->name('admin.user.update');
        Route::delete('/user/{id}', [AdminController::class, 'destroyUser'])->name('admin.user.destroy');

        // peminjaman
        Route::get('/peminjaman', [AdminController::class, 'peminjaman'])->name('admin.peminjaman');
        Route::delete('/peminjaman/{id}', [AdminController::class, 'destroyPeminjaman'])->name('admin.peminjaman.destroy');
        Route::post('/peminjaman/{id}', [AdminController::class, 'storePeminjaman'])->name('admin.peminjaman.store');
    });



    Route::middleware(['role:petugas'])->prefix('petugas')->group(function () {
        Route::get('/petugas/dashboard', [PetugasController::class, 'index'])->name('petugas.dashboard');
        Route::patch('/petugas/approve/{id}', [PetugasController::class, 'approve'])->name('petugas.approve');
        Route::patch('/petugas/reject/{id}', [PetugasController::class, 'reject'])->name('petugas.reject');
        Route::patch('/petugas/return/{id}', [PetugasController::class, 'return'])->name('petugas.return');
    });



    Route::middleware(['role:peminjam'])->prefix('peminjam')->group(function () {

        Route::get('/dashboard', [PeminjamController::class, 'index'])->name('peminjam.dashboard');
        Route::post('/dashboard', [PeminjamController::class, 'storePeminjam'])->name('peminjam.store');

        Route::post('/pinjam', [PeminjamController::class, 'storePeminjaman'])->name('pinjam.store');
        Route::get('/riwayat', [PeminjamController::class, 'riwayat'])->name('peminjam.riwayat');
    });

});

require __DIR__.'/auth.php';