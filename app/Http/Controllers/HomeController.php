<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const FILTER_KEYS = ['search', 'transmission', 'min_price', 'max_price', 'min_year', 'max_year'];

    public function index(Request $request): View
    {
        $cars = $this->filteredCars($request);

        // Angka di hero diambil dari armada yang ada, bukan ditulis tangan.
        $fleet = Car::orderBy('name')->orderBy('year')->get();
        $fleetCount = $fleet->count();
        $lowestPrice = $fleet->min('price_per_day');

        // Foto hero: mobil asli dari armada, yang fotonya cukup tajam, diutamakan yang paling baru.
        $heroCar = $fleet->reject->hasLowResImage()->filter->image->sortByDesc('year')->first();

        return view('welcome', compact('cars', 'fleet', 'fleetCount', 'lowestPrice', 'heroCar'));
    }

    public function search(Request $request): JsonResponse
    {
        $cars = $this->filteredCars($request);

        return response()->json([
            'cars' => $cars->getCollection()->map(fn (Car $car) => [
                'id' => $car->id,
                'name' => $car->name,
                'year' => $car->year,
                'transmission' => $car->transmission,
                'price_per_day' => $car->price_per_day,
                'image_url' => $car->image_url,
                'detail_url' => route('car.detail', $car->id),
            ]),
            'count' => $cars->total(),
            'current_page' => $cars->currentPage(),
            'last_page' => $cars->lastPage(),
        ]);
    }

    public function show(Car $car): View
    {
        $car->load(['approvedReviews' => fn ($q) => $q->latest()])
            ->loadAvg('approvedReviews', 'rating');

        return view('car-detail', compact('car'));
    }

    public function storeReview(Request $request, Car $car): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', "regex:/^[\\pL\\pM\\s.\\-']+$/u"],
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:'.config('security.input_validation.max_text_length'),
        ], [
            'name.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, tanda hubung, atau apostrof.',
        ]);

        $car->reviews()->create([
            'name' => trim(strip_tags($validated['name'])),
            'rating' => $validated['rating'],
            'comment' => trim(strip_tags($validated['comment'])),
            'approved' => false,
        ]);

        return redirect()
            ->to(route('car.detail', $car->id).'#review-form')
            ->with('success', 'Terima kasih. Ulasan Anda akan tampil setelah dicek admin.');
    }

    private function filteredCars(Request $request): LengthAwarePaginator
    {
        return Car::query()
            ->filter($request->only(self::FILTER_KEYS))
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(config('rental.cars_per_page'))
            ->withQueryString()
            ->fragment('armada');
    }
}
