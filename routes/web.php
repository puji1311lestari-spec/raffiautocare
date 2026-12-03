<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\GalleryController;

// Halaman Depan (Company Profile UTS)
Route::get('/', [CompanyProfileController::class, 'index'])->name('home');
Route::get('/tentang', [CompanyProfileController::class, 'tentang'])->name('tentang');
Route::get('/layanan', [CompanyProfileController::class, 'layanan'])->name('layanan');
Route::get('/kontak', [CompanyProfileController::class, 'kontak'])->name('kontak');

// Auth Manual
Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

// Halaman Admin (Dilindungi Middleware)
Route::middleware(['admin.auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profil Bengkel
    Route::get('/profil', [ProfileController::class, 'index'])->name('profil.index');
    Route::put('/profil/{id}', [ProfileController::class, 'update'])->name('profil.update');

    // Layanan Servis + Report PDF
    Route::get('/layanan/export-pdf', [ServiceController::class, 'exportPdf'])->name('layanan.pdf');
    Route::resource('layanan', ServiceController::class);

    // Artikel & Galeri
    Route::resource('artikel', ArticleController::class);
    Route::resource('galeri', GalleryController::class);
});