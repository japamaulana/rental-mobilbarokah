@extends('layouts.app')

@php
    $reviews = $car->approvedReviews;
    $averageRating = (float) $car->approved_reviews_avg_rating;
    $title = "{$car->name} {$car->year}";
    $waUrl = 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode("Halo, saya mau sewa {$car->name} ({$car->year}). Apakah tersedia?");
@endphp

@section('title', "Sewa {$title}: " . $business['name'])
@section('description', "Sewa {$title} transmisi {$car->transmission} di Karawang, Rp " . number_format($car->price_per_day, 0, ',', '.') . ' per hari.')
@section('mobile_bar_url', $waUrl)
@section('mobile_bar_label', "Pesan {$car->name} via WhatsApp")

@section('content')
    <section class="on-dark surface-dark pb-12 pt-6 md:pb-16" aria-labelledby="car-title">
        <div class="container-page">
            <nav aria-label="Breadcrumb" class="text-sm">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="{{ url('/') }}#armada" class="font-semibold underline underline-offset-4">Armada</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page">{{ $title }}</li>
                </ol>
            </nav>

            <div class="mt-6 grid gap-8 lg:grid-cols-[3fr_2fr] lg:gap-12">
                <div class="overflow-hidden rounded-3xl bg-white p-2">
                    @if($car->image_url)
                        <img src="{{ $car->image_url }}" alt="Foto {{ $title }}" width="960" height="720" fetchpriority="high"
                            class="aspect-[4/3] w-full rounded-2xl object-cover">
                    @else
                        <div class="flex aspect-[4/3] items-center justify-center text-6xl text-field">
                            <i class="bi bi-car-front" aria-hidden="true"></i>
                            <span class="sr-only">Foto belum tersedia</span>
                        </div>
                    @endif
                </div>

                <div class="flex flex-col">
                    <h1 id="car-title" class="text-5xl leading-none md:text-6xl">{{ $car->name }}</h1>
                    <ul class="mt-4 flex flex-wrap gap-2" aria-label="Spesifikasi">
                        <li class="chip bg-white/15 text-white">{{ $car->transmission }}</li>
                        <li class="chip bg-white/15 text-white">Tahun {{ $car->year }}</li>
                    </ul>

                    <p class="mt-6 font-bold">
                        <span class="text-4xl md:text-5xl">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</span>
                        <span class="text-lg font-medium">/hari</span>
                    </p>
                    <p class="mt-1 text-white">Belum termasuk BBM.</p>

                    <p class="mt-6">
                        @if($reviews->isNotEmpty())
                            <a href="#ulasan" class="inline-flex items-center gap-2 font-medium hover:underline hover:underline-offset-4">
                                <span aria-hidden="true">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi {{ $i <= round($averageRating) ? 'bi-star-fill' : 'bi-star' }}"></i>
                            @endfor
                        </span>
                        <span>{{ number_format($averageRating, 1, ',', '.') }} dari 5 &middot; {{ $reviews->count() }} ulasan</span>
                    </a>
                        @else
                            <span>Belum ada ulasan.</span>
                        @endif
                    </p>

                    {{-- Di ponsel tombol pesan sudah ada di bilah bawah, jadi di sini hanya tampil mulai md. --}}
                    <div class="mt-8 flex flex-wrap items-center gap-3 lg:mt-auto">
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="btn-primary hidden min-h-12 px-6 text-lg md:inline-flex">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> Pesan {{ $car->name }} via WhatsApp
                        </a>
                        <a href="{{ url('/') }}#syarat" class="btn px-0 text-white underline underline-offset-4">Lihat syarat sewa</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="ulasan" class="border-t border-line bg-white py-12 md:py-16" aria-labelledby="ulasan-title">
        <div class="container-page grid gap-10 lg:grid-cols-[3fr_2fr] lg:gap-12">
            <div>
                <h2 id="ulasan-title" class="section-heading">Ulasan penyewa</h2>

                @if($reviews->isNotEmpty())
                    <ul class="mt-6 divide-y divide-line border-y border-line">
                        @foreach($reviews as $review)
                            <li class="py-5">
                                <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                                    <p class="font-semibold">{{ $review->name }}</p>
                                    <p class="text-sm text-muted">{{ $review->created_at->locale('id')->diffForHumans() }}</p>
                                </div>
                                <p class="mt-1 text-brand-700">
                                    <span class="sr-only">Rating {{ $review->rating }} dari 5</span>
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}" aria-hidden="true"></i>
                                    @endfor
                                </p>
                                <p class="mt-2 whitespace-pre-line break-words">{{ $review->comment }}</p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mt-6 text-muted">
                        Belum ada ulasan untuk {{ $car->name }}. Kalau Anda pernah menyewanya, ceritakan pengalaman Anda lewat formulir ini.
                    </p>
                @endif
            </div>

            <div id="review-form">
                <h2 class="text-2xl">Tulis ulasan</h2>
                <p class="mt-1 text-sm text-muted">Ulasan tampil setelah dicek admin.</p>

                @if(session('success'))
                    <p class="mt-4 rounded-2xl bg-brand-50 p-4 font-medium text-brand-950" role="status">
                        {{ session('success') }}
                    </p>
                @endif

                @if($errors->any())
                    <div class="mt-4 rounded-2xl border-2 border-accent-600 bg-accent-50 p-4" role="alert">
                        <p class="font-semibold">Ulasan belum terkirim:</p>
                        <ul class="mt-1 list-inside list-disc">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('car.review', $car->id) }}" method="POST" class="mt-6 space-y-5">
                    @csrf
                    <div>
                        <label for="r-name" class="field-label">Nama</label>
                        <input type="text" id="r-name" name="name" required maxlength="255" autocomplete="name"
                            value="{{ old('name') }}" class="field" placeholder="Nama Anda">
                    </div>

                    <fieldset>
                        <legend class="field-label">Rating</legend>
                        <div class="rating flex gap-1">
                            @for($i = 1; $i <= 5; $i++)
                                <input type="radio" id="r-rating-{{ $i }}" name="rating" value="{{ $i }}" class="sr-only"
                                    required @checked((int) old('rating') === $i)>
                                <label for="r-rating-{{ $i }}" class="inline-flex size-11 items-center justify-center rounded text-3xl text-field hover:text-brand-700">
                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                    <span class="sr-only">{{ $i }} dari 5</span>
                                </label>
                            @endfor
                        </div>
                    </fieldset>

                    <div>
                        <label for="r-comment" class="field-label">Ulasan</label>
                        <textarea id="r-comment" name="comment" rows="4" required maxlength="1000" class="field"
                            placeholder="Kondisi mobil, pelayanan, hal yang perlu diketahui penyewa lain">{{ old('comment') }}</textarea>
                    </div>

                    <button type="submit" class="btn-brand w-full sm:w-auto">Kirim ulasan</button>
                </form>
            </div>
        </div>
    </section>
@endsection
