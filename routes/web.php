<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CatalogController;

// Route Publik (Landing Page)
Route::get('/', function () { 
    return view('welcome'); 
});

// Halaman Khusus Form Penawaran
Route::get('/penawaran', [ContactController::class, 'show'])->name('contact.show');

// Proses Simpan Data Form Penawaran ke Database
Route::post('/kirim-penawaran', [ContactController::class, 'store'])->name('contact.store');

// Halaman Katalog & Portofolio Produk
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');

// Route Login Admin
Route::get('/admin/login', [ContactController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [ContactController::class, 'processAdminLogin'])->name('admin.login.submit');
Route::get('/admin/logout', [ContactController::class, 'adminLogout'])->name('admin.logout');

// Route Dashboard Pesan (Terlindungi)
Route::get('/admin/pesan-masuk', [ContactController::class, 'index'])->name('admin.messages');
Route::post('/admin/pesan-masuk/{id}/update-status', [ContactController::class, 'updateStatus'])->name('admin.messages.status');

// Halaman Legalitas Korporat
Route::get('/kebijakan-privasi', [CatalogController::class, 'privacyPolicy'])->name('legal.privacy');
Route::get('/syarat-ketentuan', [CatalogController::class, 'terms'])->name('legal.terms');