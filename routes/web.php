<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

// Halaman depan (sementara masih bawaan Laravel)
Route::get('/', function () {
    return view('welcome');
});

// Halaman admin: wajib login (auth) DAN memiliki role admin (role:admin)
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });
