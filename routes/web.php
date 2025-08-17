<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\SHUController;
use App\Http\Controllers\Dashboard;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\DashboardAnggotaController;
use App\Http\Controllers\JualBeliAnggotaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\ProfilAnggotaController;
use App\Http\Controllers\ShuAnggotaController;
use App\Http\Controllers\SimpananAnggotaController;
use App\Http\Controllers\TabunganAnggotaController;

// Auth
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('loginCheck');

Route::get('/dashboard', [Dashboard::class, 'index'])->middleware('auth')->name('dashboard');

// Anggota
Route::controller(AnggotaController::class)->group(function () {
    Route::get('/daftar-anggota', 'index')->name('daftar-anggota');
    Route::get('/tambah-anggota', 'create')->name('anggota.create');
    Route::post('/anggota', 'store')->name('anggota.store');
    Route::get('/anggota/{id}', 'show')->name('anggota.show');
});


// Simpanan / Tabungan
Route::get('/simpanan', [SimpananController::class, 'index'])->name('simpanan');
Route::post('/simpanan', [SimpananController::class, 'store'])->name('simpanan.store');

Route::get('/dashboardAnggota', [DashboardAnggotaController::class, 'index'])->name('dashboardAnggota');
Route::get('/jualbeliAnggota', [JualBeliAnggotaController::class, 'index'])->name('jualbeliAnggota');
Route::get('/produkAnggota', [ProductController::class, 'index'])->name('produkAnggota');
Route::get('/profilAnggota', [ProfilAnggotaController::class, 'index'])->name('profilAnggota');
Route::get('/shuAnggota', [ShuAnggotaController::class, 'index'])->name('shuAnggota');
Route::get('/simpananAnggota', [SimpananAnggotaController::class, 'index'])->name('simpananAnggota');
Route::get('/tabunganAnggota', [TabunganAnggotaController::class, 'index'])->name('tabunganAnggota');


// ROUTE GAMBAR PRODUK

Route::delete('products/{product}/images/{image}', [ProductImageController::class, 'destroy'])
    ->name('products.images.destroy');
Route::post('products/{product}/images/{image}/thumbnail', [ProductImageController::class, 'setThumbnail'])
    ->name('products.images.thumbnail');


// ROUTE TRASH & RESTORE PRODUK

Route::get('/products/trash', [ProductController::class, 'trash'])->name('products.trash');
Route::post('/products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
Route::delete('/products/{id}/force-delete', [ProductController::class, 'forceDelete'])->name('products.forceDelete');


// RESOURCE PRODUK

Route::resource('products', ProductController::class);


// API PENCARIAN ANGGOTA
Route::get('/anggota/search/{nik}', [AnggotaController::class, 'search']);
