<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::query();

        // Search by name - with input sanitization
        if ($request->has('search') && $request->search != '') {
            $searchTerm = strip_tags($request->search);
            $query->where('name', 'like', '%' . $searchTerm . '%');
        }

        // Filter by transmission - with validation
        if ($request->has('transmission') && $request->transmission != '') {
            $transmission = strip_tags($request->transmission);
            if (in_array($transmission, ['Manual', 'Matik'])) {
                $query->where('transmission', $transmission);
            }
        }

        // Filter by price range - with numeric validation
        if ($request->has('min_price') && $request->min_price != '') {
            $minPrice = filter_var($request->min_price, FILTER_VALIDATE_INT);
            if ($minPrice !== false && $minPrice >= 0) {
                $query->where('price_per_day', '>=', $minPrice);
            }
        }
        if ($request->has('max_price') && $request->max_price != '') {
            $maxPrice = filter_var($request->max_price, FILTER_VALIDATE_INT);
            if ($maxPrice !== false && $maxPrice >= 0) {
                $query->where('price_per_day', '<=', $maxPrice);
            }
        }

        // Filter by year - with numeric validation
        if ($request->has('min_year') && $request->min_year != '') {
            $minYear = filter_var($request->min_year, FILTER_VALIDATE_INT);
            if ($minYear !== false && $minYear >= 1900 && $minYear <= 2100) {
                $query->where('year', '>=', $minYear);
            }
        }
        if ($request->has('max_year') && $request->max_year != '') {
            $maxYear = filter_var($request->max_year, FILTER_VALIDATE_INT);
            if ($maxYear !== false && $maxYear >= 1900 && $maxYear <= 2100) {
                $query->where('year', '<=', $maxYear);
            }
        }

        $cars = $query->get();
        return view('welcome', compact('cars'));
    }

    public function search(Request $request)
    {
        $query = Car::query();

        // Search by name - with input sanitization
        if ($request->has('search') && $request->search != '') {
            $searchTerm = strip_tags($request->search);
            $query->where('name', 'like', '%' . $searchTerm . '%');
        }

        // Filter by transmission - with validation
        if ($request->has('transmission') && $request->transmission != '') {
            $transmission = strip_tags($request->transmission);
            if (in_array($transmission, ['Manual', 'Matik'])) {
                $query->where('transmission', $transmission);
            }
        }

        // Filter by price range - with numeric validation
        if ($request->has('min_price') && $request->min_price != '') {
            $minPrice = filter_var($request->min_price, FILTER_VALIDATE_INT);
            if ($minPrice !== false && $minPrice >= 0) {
                $query->where('price_per_day', '>=', $minPrice);
            }
        }
        if ($request->has('max_price') && $request->max_price != '') {
            $maxPrice = filter_var($request->max_price, FILTER_VALIDATE_INT);
            if ($maxPrice !== false && $maxPrice >= 0) {
                $query->where('price_per_day', '<=', $maxPrice);
            }
        }

        // Filter by year - with numeric validation
        if ($request->has('min_year') && $request->min_year != '') {
            $minYear = filter_var($request->min_year, FILTER_VALIDATE_INT);
            if ($minYear !== false && $minYear >= 1900 && $minYear <= 2100) {
                $query->where('year', '>=', $minYear);
            }
        }
        if ($request->has('max_year') && $request->max_year != '') {
            $maxYear = filter_var($request->max_year, FILTER_VALIDATE_INT);
            if ($maxYear !== false && $maxYear >= 1900 && $maxYear <= 2100) {
                $query->where('year', '<=', $maxYear);
            }
        }

        $cars = $query->get();

        return response()->json([
            'cars' => $cars->map(function($car) {
                return [
                    'id' => $car->id,
                    'name' => $car->name,
                    'year' => $car->year,
                    'transmission' => $car->transmission,
                    'price_per_day' => $car->price_per_day,
                    'image_url' => $car->image_url
                ];
            }),
            'count' => $cars->count()
        ]);
    }

    public function show($id)
    {
        // Validate ID is numeric
        if (!is_numeric($id) || $id <= 0) {
            return redirect()->route('home')->with('error', 'Invalid car ID');
        }

        $car = Car::with('reviews')->findOrFail($id);
        return view('car-detail', compact('car'));
    }

    public function storeReview(Request $request, $id)
    {
        // Validate ID is numeric
        if (!is_numeric($id) || $id <= 0) {
            return redirect()->route('home')->with('error', 'Invalid car ID');
        }

        $request->validate([
            'name' => 'required|string|max:255|regex:/^[a-zA-Z\s\-\']+$/',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        // Sanitize inputs
        $name = strip_tags($request->name);
        $comment = strip_tags($request->comment);

        $car = Car::findOrFail($id);
        $car->reviews()->create([
            'name' => $name,
            'rating' => $request->rating,
            'comment' => $comment,
            'approved' => true,
        ]);

        return redirect()->route('car.detail', $id)->with('success', 'Review berhasil ditambahkan!');
    }
}
