<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Login
Route::get('login',  [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'loginProses'])->name('loginProses');

// Logout
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('checkLogin')->group(function () {

    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ================= BARANG (semua role bisa) =================
    Route::get('barang', [BarangController::class, 'index'])->name('barang');
    Route::get('barang/create', [BarangController::class, 'create'])->name('barangCreate');
    Route::post('barang/tambah', [BarangController::class, 'tambah'])->name('barangTambah');
    Route::get('barang/edit/{id}', [BarangController::class, 'edit'])->name('barangEdit');
    Route::post('barang/update/{id}', [BarangController::class, 'update'])->name('barangUpdate');
    Route::delete('barang/delete/{id}', [BarangController::class, 'delete'])->name('barangDelete');
    Route::get('barang/pdf', [BarangController::class, 'pdf'])->name('barangPdf');

    // ================= ADMIN & SUPERADMIN =================
    Route::middleware('isAdmin')->group(function () {
        // Kategori
        Route::get('kategori', [KategoriController::class, 'index'])->name('kategori');
        Route::get('kategori/create', [KategoriController::class, 'create'])->name('kategoriCreate');
        Route::post('kategori/tambah', [KategoriController::class, 'tambah'])->name('kategoriTambah');
        Route::get('kategori/edit/{id}', [KategoriController::class, 'edit'])->name('kategoriEdit');
        Route::post('kategori/update/{id}', [KategoriController::class, 'update'])->name('kategoriUpdate');
        Route::delete('kategori/delete/{id}', [KategoriController::class, 'delete'])->name('kategoriDelete');
        Route::get('kategori/pdf', [KategoriController::class, 'pdf'])->name('kategoriPdf');
    });

    // ================= SUPERADMIN ONLY =================
    Route::middleware('isSuperAdmin')->group(function () {
        // User
        Route::get('user', [UserController::class, 'index'])->name('user');
        Route::get('user/create', [UserController::class, 'create'])->name('userCreate');
        Route::post('user/tambah', [UserController::class, 'tambah'])->name('userTambah');
        Route::get('user/edit/{id}', [UserController::class, 'edit'])->name('userEdit');
        Route::post('user/update/{id}', [UserController::class, 'update'])->name('userUpdate');
        Route::delete('user/delete/{id}', [UserController::class, 'delete'])->name('userDelete');
        Route::get('user/pdf', [UserController::class, 'pdf'])->name('userPdf');
    });

});
