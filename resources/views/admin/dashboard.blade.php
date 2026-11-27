@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    {{-- Tugas utama di layar ini: tahu apakah ada ulasan yang perlu dicek. Itu ditaruh paling atas. --}}
    @if($pendingReviews > 0)
        <a href="{{ route('admin.reviews.index') }}"
            class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-accent-50 p-5 text-ink ring-2 ring-accent-600 hover:bg-white">
            <span>
                <span class="block font-display text-2xl font-bold">{{ $pendingReviews }} ulasan menunggu dicek</span>
                <span>Ulasan baru tidak tampil di website sampai disetujui.</span>
            </span>
            <span class="btn-outline bg-white">Cek ulasan</span>
        </a>
    @else
        <p class="mb-6 rounded-2xl border border-line bg-white p-5">Tidak ada ulasan yang menunggu dicek.</p>
    @endif

    @if($lowResCars->isNotEmpty())
        <div class="mb-6 rounded-2xl border-2 border-ink bg-white p-5">
            <p class="font-display text-2xl font-bold">{{ $lowResCars->count() }} foto mobil tampil buram</p>
            <p class="mt-1 text-muted">
                Lebarnya di bawah {{ config('rental.photo.min_width') }} px. Ganti dengan foto mendatar
                {{ config('rental.photo.recommended_width') }} px atau lebih, foto langsung dari kamera HP juga boleh.
            </p>
            <ul class="mt-3 flex flex-wrap gap-2">
                @foreach($lowResCars as $car)
                    <li>
                        <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn-outline min-h-10 px-3 text-sm">
                            Ganti foto {{ $car->name }} ({{ $car->year }})
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <dl class="mb-8 grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-line bg-white p-5">
            <dt class="text-muted">Mobil di website</dt>
            <dd class="font-display text-4xl font-bold">{{ $totalCars }}</dd>
        </div>
        <div class="rounded-2xl border border-line bg-white p-5">
            <dt class="text-muted">Total ulasan</dt>
            <dd class="font-display text-4xl font-bold">{{ $totalReviews }}</dd>
        </div>
    </dl>

    <section aria-labelledby="recent-title">
        <div class="mb-3 flex items-baseline justify-between gap-3">
            <h2 id="recent-title" class="text-2xl">Mobil terakhir ditambahkan</h2>
            <a href="{{ route('admin.cars.index') }}" class="link">Semua mobil</a>
        </div>

        @if($recentCars->isNotEmpty())
            <ul class="divide-y divide-line rounded-2xl border border-line bg-white">
                @foreach($recentCars as $car)
                    <li class="flex flex-wrap items-center justify-between gap-2 px-4 py-3">
                        <a href="{{ route('admin.cars.edit', $car->id) }}" class="font-semibold hover:underline hover:underline-offset-4">
                            {{ $car->name }} ({{ $car->year }})
                        </a>
                        <span class="text-muted">{{ $car->transmission }} &middot; Rp {{ number_format($car->price_per_day, 0, ',', '.') }}/hari</span>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="rounded-2xl border border-line bg-white p-5">
                <p>Belum ada mobil.</p>
                <a href="{{ route('admin.cars.create') }}" class="btn-brand mt-3">Tambah mobil pertama</a>
            </div>
        @endif
    </section>
@endsection
