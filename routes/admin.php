<?php

use App\Http\Controllers\AdminCarController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\AdminReviewController;
use Illuminate\Support\Facades\Route;

// Login tidak memakai middleware "sanitize": strip_tags akan mengubah password yang mengandung "<".
Route::get('/secret-admin-login', [AdminLoginController::class, 'showLoginForm'])
    ->name('admin.login');
Route::post('/secret-admin-login', [AdminLoginController::class, 'login'])
    ->middleware('throttle:admin-login')
    ->name('admin.login.submit');

Route::middleware(['admin', 'sanitize'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::prefix('cars')->name('cars.')->whereNumber('car')->group(function () {
        Route::get('/', [AdminCarController::class, 'index'])->name('index');
        Route::get('/create', [AdminCarController::class, 'create'])->name('create');
        Route::post('/', [AdminCarController::class, 'store'])->name('store');
        Route::get('/{car}/edit', [AdminCarController::class, 'edit'])->name('edit');
        Route::put('/{car}', [AdminCarController::class, 'update'])->name('update');
        Route::delete('/{car}', [AdminCarController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('reviews')->name('reviews.')->whereNumber('review')->group(function () {
        Route::get('/', [AdminReviewController::class, 'index'])->name('index');
        Route::patch('/{review}/approve', [AdminReviewController::class, 'approve'])->name('approve');
        Route::patch('/{review}/unapprove', [AdminReviewController::class, 'unapprove'])->name('unapprove');
        Route::delete('/{review}', [AdminReviewController::class, 'destroy'])->name('destroy');
    });
});
