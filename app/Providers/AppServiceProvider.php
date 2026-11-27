<?php

namespace App\Providers;

use App\Models\Car;
use App\Models\Review;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::share('whatsappNumber', config('rental.whatsapp_number'));
        View::share('business', config('rental'));

        View::composer('layouts.footer', function ($view) {
            $view->with('footerCars', Car::orderBy('name')->orderBy('year')->take(8)->get(['id', 'name', 'year', 'transmission']));
        });

        View::composer('layouts.admin', function ($view) {
            $view->with('pendingReviewCount', Review::where('approved', false)->count());
        });

        $limits = config('security.rate_limiting');

        // Dibatasi per kombinasi username+IP dan per IP, supaya satu IP tidak bisa
        // menebak banyak username dan satu username tidak bisa diserang dari satu IP.
        RateLimiter::for('admin-login', fn (Request $request) => [
            Limit::perMinute($limits['login'])
                ->by(Str::lower((string) $request->input('username')).'|'.$request->ip()),
            Limit::perMinute($limits['login'] * 4)->by('ip:'.$request->ip()),
        ]);

        RateLimiter::for('reviews', fn (Request $request) => Limit::perMinute($limits['review'])->by($request->ip()));

        RateLimiter::for('search', fn (Request $request) => Limit::perMinute($limits['search'])->by($request->ip()));
    }
}
