<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\WriterController;
use App\Http\Controllers\PageController;

// =========================
// HOME PAGE
// =========================
Route::get('/', [HomeController::class, 'index'])->name('home');

// =========================
// CATEGORY PAGE
// =========================
// Menampilkan semua kategori (misal di navbar)
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

// Menampilkan artikel berdasarkan kategori (slug)
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');

// =========================
// WRITER PAGE
// =========================
Route::get('/writers', [WriterController::class, 'index'])->name('writers.index');
Route::get('/writer/{id}', [WriterController::class, 'show'])->name('writers.show');

// =========================
// DETAIL POST
// =========================
Route::get('/post/{slug}', [PostController::class, 'show'])->name('posts.show');

// =========================
// ABOUT PAGE
// =========================
Route::get('/about', [PageController::class, 'about'])->name('about');

// =========================
// OPTIONAL (CHALLENGE PAGE)
// =========================
Route::get('/popular', [PostController::class, 'popular'])->name('posts.popular');
