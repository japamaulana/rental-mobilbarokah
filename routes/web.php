<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Halaman utama (Landing Page)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman detail mobil - with ID validation
Route::get('/car/{id}', [HomeController::class, 'show'])
    ->where('id', '[0-9]+')
    ->name('car.detail');

// Submit review - with rate limiting
Route::post('/car/{id}/review', [HomeController::class, 'storeReview'])
    ->where('id', '[0-9]+')
    ->middleware('throttle:5,1') // 5 requests per minute
    ->name('car.review');

// AJAX search cars - with rate limiting
Route::get('/search', [HomeController::class, 'search'])
    ->middleware('throttle:30,1') // 30 requests per minute
    ->name('cars.search');
