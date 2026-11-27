<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Review;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalCars = Car::count();
        $totalReviews = Review::count();
        $pendingReviews = Review::where('approved', false)->count();
        $recentCars = Car::latest()->take(5)->get();
        $lowResCars = Car::orderBy('name')->get()->filter->hasLowResImage()->values();

        return view('admin.dashboard', compact('totalCars', 'totalReviews', 'pendingReviews', 'recentCars', 'lowResCars'));
    }
}
