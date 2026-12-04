<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukAlkesController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\ProdukAlkesController as AdminProdukAlkesController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\ProfilPerusahaanController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\LaporanProdukController;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/produk-alkes', [ProdukAlkesController::class, 'index'])
    ->name('produk-alkes.index');

Route::get('/produk-alkes/{id}', [ProdukAlkesController::class, 'show'])
    ->name('produk-alkes.show');

// Login Admin
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.process');

// Halaman Admin yang dilindungi middleware
Route::middleware('auth')->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');

    Route::resource('produk-alkes', AdminProdukAlkesController::class)
    ->except(['show'])
    ->names('admin.produk-alkes');

    Route::resource('artikel', ArtikelController::class)
        ->except(['show'])
        ->names('admin.artikel');

    Route::resource('profil-perusahaan', ProfilPerusahaanController::class)
        ->except(['show'])
        ->names('admin.profil-perusahaan');

    Route::resource('galeri', GaleriController::class)
        ->except(['show'])
        ->names('admin.galeri');

    Route::get('/laporan-produk', [LaporanProdukController::class, 'cetak'])
        ->name('admin.produk-alkes.pdf');

});