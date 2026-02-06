<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Halaman Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Detail Artikel
Route::get('/artikel/{slug}', [HomeController::class, 'show'])->name('post.show');

// --- TAMBAHAN BARU: Halaman Kategori ---
Route::get('/kategori/{slug}', [HomeController::class, 'category'])->name('category.show');