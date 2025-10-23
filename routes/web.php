<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// dashboard umum
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::resource('peminjam', \App\Http\Controllers\PeminjamController::class);

// profile bawaan laravel breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 🔹 ROUTE UNTUK ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('admin', AdminController::class); // CRUD buku
    Route::resource('peminjaman/buku', PeminjamController::class); // kelola peminjaman
});

// 🔹 ROUTE UNTUK PEMINJAM / SISWA
Route::middleware(['auth', 'role:peminjam'])->group(function () {
    Route::resource('peminjaman/buku', PeminjamController::class); // form pinjam buku
});

 Route::get('peminjaman', [App\Http\Controllers\AdminController::class, 'peminjamanIndex'])->name('admin.peminjaman.index');
    Route::post('peminjaman/{id}/status', [App\Http\Controllers\AdminController::class, 'updateStatusPeminjaman'])->name('admin.peminjaman.updateStatus');

require __DIR__.'/auth.php';
