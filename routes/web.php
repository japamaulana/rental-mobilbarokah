<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/car/{car}', [HomeController::class, 'show'])
    ->whereNumber('car')
    ->name('car.detail');

Route::post('/car/{car}/review', [HomeController::class, 'storeReview'])
    ->whereNumber('car')
    ->middleware('throttle:reviews')
    ->name('car.review');

Route::get('/search', [HomeController::class, 'search'])
    ->middleware('throttle:search')
    ->name('cars.search');
