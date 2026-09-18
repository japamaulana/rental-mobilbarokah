@extends('layouts.admin')

@section('title', 'Edit Mobil')

@section('page-title', 'Edit Mobil')

@section('content')
    <div class="bg-white rounded-xl shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Form Edit Mobil</h3>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.cars.update', $car->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Mobil</label>
                        <input type="text" name="name" required value="{{ $car->name }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Contoh: Toyota Avanza">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                        <input type="number" name="year" required value="{{ $car->year }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Contoh: 2023">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Transmisi</label>
                        <select name="transmission" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Pilih Transmisi</option>
                            <option value="Manual" {{ $car->transmission == 'Manual' ? 'selected' : '' }}>Manual</option>
                            <option value="Matik" {{ $car->transmission == 'Matik' ? 'selected' : '' }}>Matik</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga per Hari (Rp)</label>
                        <input type="number" name="price_per_day" required value="{{ $car->price_per_day }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Contoh: 350000">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Mobil</label>
                        <input type="file" name="image" accept="image/jpeg,image/jpg,image/png"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <p class="text-sm text-gray-500 mt-1">Format: JPEG, JPG, PNG. Max: 2MB. Kosongkan jika tidak ingin mengubah gambar.</p>
                        @if($car->image_url)
                            <div class="mt-2">
                                <img src="{{ $car->image_url }}" alt="{{ $car->name }}" class="w-32 h-24 object-cover rounded">
                            </div>
                        @endif
                    </div>

                    <div class="flex gap-4">
                        <a href="{{ route('admin.cars.index') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            Update
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection