<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;

class AdminCarController extends Controller
{
    public function index()
    {
        $cars = Car::all();
        return view('admin.cars.index', compact('cars'));
    }

    public function create()
    {
        return view('admin.cars.create');
    }

    public function store(Request $request)
    {
        \Log::info('Car store method called', [
            'has_file' => $request->hasFile('image'),
            'all_data' => $request->all(),
            'file' => $request->file('image') ? $request->file('image')->getClientOriginalName() : 'no file'
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'year' => 'required|integer',
            'transmission' => 'required|string|in:Manual,Matik',
            'price_per_day' => 'required|integer',
            'image' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        if (!$request->hasFile('image')) {
            \Log::error('No file uploaded after validation');
            return redirect()->back()->with('error', 'File gambar tidak ditemukan');
        }

        $imagePath = $request->file('image')->store('cars', 'public');
        $imageName = basename($imagePath);

        \Log::info('Image stored', ['path' => $imagePath, 'name' => $imageName]);

        Car::create([
            'name' => $request->name,
            'year' => $request->year,
            'transmission' => $request->transmission,
            'price_per_day' => $request->price_per_day,
            'image' => $imageName,
        ]);

        return redirect()->route('admin.cars.index')->with('success', 'Mobil berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $car = Car::findOrFail($id);
        return view('admin.cars.edit', compact('car'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'year' => 'required|integer',
            'transmission' => 'required|string|in:Manual,Matik',
            'price_per_day' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ]);

        $car = Car::findOrFail($id);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('cars', 'public');
            $imageName = basename($imagePath);
            $car->image = $imageName;
        }

        $car->name = $request->name;
        $car->year = $request->year;
        $car->transmission = $request->transmission;
        $car->price_per_day = $request->price_per_day;
        $car->save();

        return redirect()->route('admin.cars.index')->with('success', 'Mobil berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $car = Car::findOrFail($id);
        $car->delete();

        return redirect()->route('admin.cars.index')->with('success', 'Mobil berhasil dihapus!');
    }
}
