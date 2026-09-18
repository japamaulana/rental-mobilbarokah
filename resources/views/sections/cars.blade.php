<section id="cars" class="py-16 md:py-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="container mx-auto px-4 md:px-6">
        <h2 class="section-title" data-aos="fade-up">Daftar Mobil</h2>

        <!-- Search & Filter Form -->
        <div class="bg-white p-4 md:p-6 rounded-2xl shadow-lg mb-8 md:mb-12" data-aos="fade-up">
            <form id="search-form" class="space-y-4 md:space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Cari Mobil</label>
                        <input type="text" id="search-input" name="search" value="{{ request('search') }}"
                            class="form-input"
                            placeholder="Nama mobil...">
                    </div>

                    <!-- Transmission Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Transmisi</label>
                        <select id="transmission-input" name="transmission"
                            class="form-select">
                            <option value="">Semua</option>
                            <option value="Manual" {{ request('transmission') == 'Manual' ? 'selected' : '' }}>Manual</option>
                            <option value="Matik" {{ request('transmission') == 'Matik' ? 'selected' : '' }}>Matik</option>
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp)</label>
                        <div class="flex gap-2">
                            <input type="number" id="min-price-input" name="min_price" value="{{ request('min_price') }}"
                                class="flex-1 form-input"
                                placeholder="Min">
                            <input type="number" id="max-price-input" name="max_price" value="{{ request('max_price') }}"
                                class="flex-1 form-input"
                                placeholder="Max">
                        </div>
                    </div>

                    <!-- Year Range -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
                        <div class="flex gap-2">
                            <input type="number" id="min-year-input" name="min_year" value="{{ request('min_year') }}"
                                class="flex-1 form-input"
                                placeholder="Min">
                            <input type="number" id="max-year-input" name="max_year" value="{{ request('max_year') }}"
                                class="flex-1 form-input"
                                placeholder="Max">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row justify-end gap-3">
                    <button type="button" id="reset-button"
                        class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all duration-300">
                        Reset
                    </button>
                    <button type="submit"
                        class="btn-primary">
                        Cari Mobil
                    </button>
                </div>
            </form>
        </div>

        <!-- Loading indicator -->
        <div id="loading" class="hidden text-center py-8">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
            <p class="mt-2 text-gray-600">Mencari mobil...</p>
        </div>

        <!-- No results message -->
        <div id="no-results" class="hidden text-center py-12">
            <i class="bi bi-search text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg">Tidak ada mobil yang ditemukan dengan kriteria pencarian Anda.</p>
        </div>

        <!-- Cars Grid -->
        <div id="cars-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            @foreach ($cars as $car)
                <div class="car-card"
                    data-aos="zoom-in" data-aos-duration="800">

                    <div class="car-img flex items-center justify-center p-4">
                        @if($car->image_url)
                            <img src="{{ $car->image_url }}" alt="{{ $car->name }}"
                                class="h-full object-contain transition-transform duration-300 hover:scale-110">
                        @else
                            <div class="h-full flex items-center justify-center text-gray-400">
                                <i class="bi bi-image text-4xl md:text-5xl"></i>
                            </div>
                        @endif
                    </div>

                    <div class="car-content">
                        <h5 class="car-title">{{ $car->name }} ({{ $car->year }})</h5>

                        <div class="flex items-center justify-center text-gray-600 text-sm mb-3">
                            <i class="bi bi-gear text-blue-500 mr-2"></i>
                            {{ $car->transmission }}
                        </div>

                        <p class="car-price mb-4">
                            Rp {{ number_format($car->price_per_day, 0, ',', '.') }}/hari
                        </p>

                        <div class="flex gap-3 w-full">
                            <a href="{{ route('car.detail', $car->id) }}"
                                class="flex-1 text-center bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold py-3 rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-md hover:shadow-lg">
                                Detail
                            </a>
                            <a href="https://wa.me/628128892853?text=Halo%20saya%20ingin%20sewa%20{{ urlencode($car->name) }}"
                                target="_blank"
                                class="flex-1 text-center bg-gradient-to-r from-green-500 to-green-600 text-white font-semibold py-3 rounded-xl hover:from-green-600 hover:to-green-700 transition-all duration-300 shadow-md hover:shadow-lg">
                                Sewa
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
