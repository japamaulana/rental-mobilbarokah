{{-- Template yang sama dibuat ulang di resources/js/app.js (createCarCard) untuk hasil pencarian. Ubah keduanya bersamaan. --}}
@php
    $detailUrl = route('car.detail', $car->id);
    $waUrl = 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode("Halo, saya mau sewa {$car->name} ({$car->year}). Apakah tersedia?");
@endphp

<article class="flex flex-col rounded-3xl bg-white p-3 ring-1 ring-line transition-shadow hover:ring-brand-200">
    <a href="{{ $detailUrl }}" class="block aspect-[4/3] overflow-hidden rounded-2xl bg-brand-50" tabindex="-1" aria-hidden="true">
        @if($car->image_url)
            <img src="{{ $car->image_url }}" alt="" width="640" height="480" loading="lazy" decoding="async"
                class="size-full object-cover">
        @else
            <span class="flex size-full items-center justify-center text-5xl text-field">
                <i class="bi bi-car-front" aria-hidden="true"></i>
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col px-2 pb-2 pt-4">
        <h3 class="text-2xl">
            <a href="{{ $detailUrl }}" class="hover:text-brand-700 hover:underline hover:underline-offset-4">{{ $car->name }}</a>
        </h3>
        <ul class="mb-4 mt-2 flex flex-wrap gap-2" aria-label="Spesifikasi">
            <li class="chip bg-brand-50 text-brand-700">{{ $car->transmission }}</li>
            <li class="chip bg-brand-50 text-brand-700">Tahun {{ $car->year }}</li>
        </ul>

        <div class="mt-auto flex flex-wrap items-center justify-between gap-3 border-t border-line pt-4">
            <p>
                <span class="text-2xl font-bold">Rp {{ number_format($car->price_per_day, 0, ',', '.') }}</span>
                <span class="text-sm text-muted">/hari</span>
            </p>
            <div class="flex items-center gap-1">
                <a href="{{ $detailUrl }}" class="btn-quiet px-3">
                    Detail<span class="sr-only"> {{ $car->name }} {{ $car->year }}</span>
                </a>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="btn-brand">
                    <i class="bi bi-whatsapp" aria-hidden="true"></i> Pesan<span class="sr-only"> {{ $car->name }} {{ $car->year }}</span>
                </a>
            </div>
        </div>
    </div>
</article>
