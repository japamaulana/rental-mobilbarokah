<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCarController extends Controller
{
    public function index(): View
    {
        $cars = Car::latest()->paginate(15);

        return view('admin.cars.index', compact('cars'));
    }

    public function create(): View
    {
        return view('admin.cars.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(imageRequired: true), $this->messages());

        $data['image'] = basename($request->file('image')->store('cars', 'public'));

        Car::create($data);

        return redirect()->route('admin.cars.index')->with('success', 'Mobil berhasil ditambahkan!');
    }

    public function edit(Car $car): View
    {
        return view('admin.cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car): RedirectResponse
    {
        $data = $request->validate($this->rules(imageRequired: false), $this->messages());

        if ($request->hasFile('image')) {
            $newImage = basename($request->file('image')->store('cars', 'public'));
            $car->deleteStoredImage();
            $data['image'] = $newImage;
        } else {
            unset($data['image']);
        }

        $car->update($data);

        return redirect()->route('admin.cars.index')->with('success', 'Mobil berhasil diperbarui!');
    }

    public function destroy(Car $car): RedirectResponse
    {
        $car->delete();
        $car->deleteStoredImage();

        return redirect()->route('admin.cars.index')->with('success', 'Mobil berhasil dihapus!');
    }

    private function rules(bool $imageRequired): array
    {
        $limits = config('security.input_validation');
        $photo = config('rental.photo');

        return [
            'name' => 'required|string|max:255',
            'year' => 'required|integer|min:'.$limits['min_year'].'|max:'.((int) date('Y') + 1),
            'transmission' => ['required', 'string', Rule::in($limits['allowed_transmissions'])],
            'price_per_day' => 'required|integer|min:1|max:'.$limits['max_price_per_day'],
            'image' => [
                $imageRequired ? 'required' : 'nullable',
                'image',
                'mimes:jpeg,jpg,png',
                'max:2048',
                Rule::dimensions()->minWidth($photo['min_width'])->minHeight($photo['min_height']),
            ],
        ];
    }

    private function messages(): array
    {
        $photo = config('rental.photo');

        return [
            'image.dimensions' => "Foto terlalu kecil. Minimal {$photo['min_width']} x {$photo['min_height']} piksel supaya tidak buram di website.",
            'image.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
