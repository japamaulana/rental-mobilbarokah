@extends('layouts.app')

@section('content')
    <!-- Breadcrumb -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 py-4 md:py-6">
        <div class="container mx-auto px-4 md:px-6">
            <nav class="text-sm md:text-base">
                <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 transition">Beranda</a>
                <span class="mx-2 text-gray-400">/</span>
                <span class="text-gray-600 font-medium">{{ $car->name }}</span>
            </nav>
        </div>
    </div>

    <!-- Car Detail Section -->
    <section class="py-12 md:py-16 bg-white">
        <div class="container mx-auto px-4 md:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12">
                <!-- Car Image -->
                <div class="flex items-center justify-center">
                    @if($car->image_url)
                        <div class="relative">
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-indigo-400 rounded-3xl blur-2xl opacity-20"></div>
                            <img src="{{ $car->image_url }}" alt="{{ $car->name }}"
                                class="relative w-full max-w-lg h-auto rounded-2xl shadow-2xl transform hover:scale-105 transition-transform duration-500">
                        </div>
                    @else
                        <div class="w-full max-w-lg h-64 bg-gradient-to-br from-gray-100 to-gray-200 rounded-2xl flex items-center justify-center shadow-lg">
                            <i class="bi bi-image text-6xl text-gray-400"></i>
                        </div>
                    @endif
                </div>

                <!-- Car Info -->
                <div>
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4 md:mb-6 text-gray-800">{{ $car->name }} ({{ $car->year }})</h1>

                    <!-- Rating Display -->
                    <div class="flex items-center mb-6">
                        @if($car->reviews->count() > 0)
                            <div class="flex items-center">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= round($car->averageRating()))
                                        <i class="bi bi-star-fill text-yellow-400 text-xl md:text-2xl"></i>
                                    @else
                                        <i class="bi bi-star text-gray-300 text-xl md:text-2xl"></i>
                                    @endif
                                @endfor
                                <span class="ml-2 text-gray-600 font-medium">({{ number_format($car->averageRating(), 1) }}/5)</span>
                            </div>
                            <span class="mx-3 text-gray-400">•</span>
                            <span class="text-gray-600">{{ $car->reviews->count() }} review</span>
                        @else
                            <span class="text-gray-500">Belum ada review</span>
                        @endif
                    </div>

                    <!-- Price -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-6 md:p-8 rounded-2xl mb-6 md:mb-8 shadow-md">
                        <p class="text-2xl md:text-4xl font-bold text-blue-600">
                            Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                            <span class="text-lg md:text-xl font-normal text-gray-600">/hari</span>
                        </p>
                    </div>

                    <!-- Specifications -->
                    <div class="space-y-4 md:space-y-6 mb-8">
                        <div class="flex items-center bg-gray-50 p-4 rounded-xl">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                <i class="bi bi-calendar text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Tahun</p>
                                <p class="font-semibold text-gray-800">{{ $car->year }}</p>
                            </div>
                        </div>
                        <div class="flex items-center bg-gray-50 p-4 rounded-xl">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                <i class="bi bi-gear text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Transmisi</p>
                                <p class="font-semibold text-gray-800">{{ $car->transmission }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="https://wa.me/628128892853?text=Halo%20saya%20ingin%20sewa%20{{ urlencode($car->name) }}"
                            target="_blank"
                            class="flex-1 text-center bg-gradient-to-r from-green-500 to-green-600 text-white font-semibold py-4 rounded-xl hover:from-green-600 hover:to-green-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="bi bi-whatsapp mr-2"></i>Sewa via WhatsApp
                        </a>
                        <a href="#review-form"
                            class="flex-1 text-center bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold py-4 rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="bi bi-pencil mr-2"></i>Beri Review
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section id="reviews" class="py-12 md:py-16 bg-gradient-to-b from-gray-50 to-white">
        <div class="container mx-auto px-4 md:px-6">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-8 md:mb-12 text-gray-800">Review Pelanggan</h2>

            <!-- Review Form -->
            <div id="review-form" class="max-w-2xl mx-auto mb-12 bg-white p-6 md:p-8 rounded-2xl shadow-lg">
                <h3 class="text-xl md:text-2xl font-semibold mb-6 text-gray-800">Tulis Review Anda</h3>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('car.review', $car->id) }}" method="POST">
                    @csrf
                    <div class="space-y-4 md:space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                            <input type="text" name="name" required
                                class="form-input"
                                placeholder="Nama Anda">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                            <div class="flex gap-2" id="rating-stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="rating" value="{{ $i }}" class="hidden" required>
                                        <i class="bi bi-star text-3xl md:text-4xl text-gray-300 hover:text-yellow-400 star-icon transition-colors duration-200" data-value="{{ $i }}"></i>
                                    </label>
                                @endfor
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Komentar</label>
                            <textarea name="comment" rows="4" required
                                class="form-input"
                                placeholder="Bagikan pengalaman Anda..."></textarea>
                        </div>

                        <button type="submit"
                            class="w-full btn-primary">
                            Kirim Review
                        </button>
                    </div>
                </form>
            </div>

            <!-- Reviews List -->
            <div class="max-w-4xl mx-auto space-y-6">
                @if($car->reviews->count() > 0)
                    @foreach($car->reviews as $review)
                        <div class="bg-white p-6 md:p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center mr-4 shadow-md">
                                        <span class="text-white font-bold text-lg">{{ substr($review->name, 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-800">{{ $review->name }}</h4>
                                        <div class="flex items-center">
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $review->rating)
                                                    <i class="bi bi-star-fill text-yellow-400 text-sm"></i>
                                                @else
                                                    <i class="bi bi-star text-gray-300 text-sm"></i>
                                                @endif
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                                <span class="text-sm text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-gray-700 leading-relaxed">{{ $review->comment }}</p>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-12">
                        <i class="bi bi-chat-dots text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Belum ada review. Jadilah yang pertama memberikan review!</p>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection