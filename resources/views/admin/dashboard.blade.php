@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Mobil</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalCars }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="bi bi-car-front text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Review</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalReviews }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="bi bi-star text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Cars -->
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Mobil Terbaru</h3>
        </div>
        <div class="p-6">
            @if($recentCars->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-gray-500 text-sm">
                                <th class="pb-3">Nama Mobil</th>
                                <th class="pb-3">Tahun</th>
                                <th class="pb-3">Transmisi</th>
                                <th class="pb-3">Harga/Hari</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentCars as $car)
                                <tr class="border-t border-gray-100">
                                    <td class="py-3">{{ $car->name }}</td>
                                    <td class="py-3">{{ $car->year }}</td>
                                    <td class="py-3">{{ $car->transmission }}</td>
                                    <td class="py-3">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Belum ada mobil.</p>
            @endif
        </div>
    </div>
@endsection