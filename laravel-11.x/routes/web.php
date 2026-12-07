<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\DashboardController;

Route::get('/', [PublicController::class, 'home'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () { return "Admin Dashboard (Coming Soon)"; })->name('dashboard');
});

Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/', function () { return "Teacher Dashboard (Coming Soon)"; })->name('dashboard');
});

Route::middleware(['auth', 'role:parent'])->prefix('portal')->name('portal.')->group(function () {
    Route::get('/', function () { return "Parent Portal (Coming Soon)"; })->name('dashboard');
});

require __DIR__.'/auth.php';