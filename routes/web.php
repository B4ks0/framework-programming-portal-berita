<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use Illuminate\Support\Facades\Route;

// Halaman depan (sementara masih bawaan Laravel, dibuat di Pertemuan 13)
Route::get('/', function () {
    return view('welcome');
});

// Halaman admin: wajib login (auth) DAN memiliki role admin (role:admin)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD kategori & berita (tanpa halaman "show")
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('posts', PostController::class)->except('show');
    });
