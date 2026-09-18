<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminCarController;

// Admin Login Routes (Public but hidden)
Route::get('/secret-admin-login', [AdminLoginController::class, 'showLoginForm'])
    ->middleware('throttle:5,1') // 5 login attempts per minute
    ->middleware('sanitize')
    ->name('admin.login');
Route::post('/secret-admin-login', [AdminLoginController::class, 'login'])
    ->middleware('throttle:5,1') // 5 login attempts per minute
    ->middleware('sanitize')
    ->name('admin.login.submit');
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])
    ->middleware('sanitize')
    ->name('admin.logout');

// Admin Protected Routes
Route::middleware(['admin', 'sanitize'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Car CRUD Routes
    Route::prefix('/admin/cars')->group(function () {
        Route::get('/', [AdminCarController::class, 'index'])->name('admin.cars.index');
        Route::get('/create', [AdminCarController::class, 'create'])->name('admin.cars.create');
        Route::post('/', [AdminCarController::class, 'store'])->name('admin.cars.store');
        Route::get('/{id}/edit', [AdminCarController::class, 'edit'])
            ->where('id', '[0-9]+')
            ->name('admin.cars.edit');
        Route::put('/{id}', [AdminCarController::class, 'update'])
            ->where('id', '[0-9]+')
            ->name('admin.cars.update');
        Route::delete('/{id}', [AdminCarController::class, 'destroy'])
            ->where('id', '[0-9]+')
            ->name('admin.cars.destroy');
    });
});