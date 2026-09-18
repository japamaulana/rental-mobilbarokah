<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Review;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalCars = Car::count();
        $totalReviews = Review::count();
        $recentCars = Car::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalCars', 'totalReviews', 'recentCars'));
    }
}
