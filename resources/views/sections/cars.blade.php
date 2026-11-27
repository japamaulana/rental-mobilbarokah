@php
    $hasFilter = collect(request()->only(['search', 'transmission', 'min_price', 'max_price', 'min_year', 'max_year']))->filter()->isNotEmpty();
@endphp

<section id="armada" class="py-16 md:py-24" aria-labelledby="armada-title">
    <div class="container-page">
        <div class="mx-auto max-w-2xl text-center">
            <h2 id="armada-title" class="text-3xl md:text-5xl">Armada kami</h2>
            <p class="mt-4 text-lg text-muted">
                Semua harga per hari, BBM ditanggung penyewa. Tekan Pesan untuk menanyakan ketersediaan langsung di WhatsApp.
            </p>
        </div>

        <form id="search-form" action="{{ route('home') }}#armada" method="GET"
            class="mt-10 grid grid-cols-2 gap-x-3 gap-y-4 rounded-3xl border border-line bg-white p-5 md:grid-cols-[2fr_1fr] lg:grid-cols-[2fr_1fr_1fr_1fr_1fr_1fr] lg:items-end">
            <div class="col-span-2 md:col-span-1">
                <label for="f-search" class="field-label">Nama mobil</label>
                <input type="search" id="f-search" name="search" value="{{ request('search') }}" class="field"
                    placeholder="Contoh: Avanza" autocomplete="off">
            </div>
            <div class="col-span-2 md:col-span-1">
                <label for="f-transmission" class="field-label">Transmisi</label>
                <select id="f-transmission" name="transmission" class="field">
                    <option value="">Semua</option>
                    <option value="Manual" @selected(request('transmission') === 'Manual')>Manual</option>
                    <option value="Matik" @selected(request('transmission') === 'Matik')>Matik</option>
                </select>
            </div>
            {{-- Di ponsel dilipat supaya mobil pertama cepat terlihat. Di desktop dibuka otomatis oleh app.js. --}}
            @php $hasAdvanced = collect(request()->only(['min_price', 'max_price', 'min_year', 'max_year']))->filter()->isNotEmpty(); @endphp
            <details id="filter-more" class="group col-span-2 lg:col-span-4" @if($hasAdvanced) open @endif>
                <summary class="flex min-h-11 list-none items-center gap-2 font-semibold text-brand-700 [&::-webkit-details-marker]:hidden">
                    <i class="bi bi-sliders" aria-hidden="true"></i> Filter harga &amp; tahun
                    <i class="bi bi-chevron-down transition-transform group-open:rotate-180" aria-hidden="true"></i>
                </summary>
                <div class="mt-3 grid grid-cols-2 gap-x-3 gap-y-4 md:mt-0 md:grid-cols-4">
                    <div>
                        <label for="f-min-price" class="field-label">Harga min (Rp)</label>
                        <input type="number" id="f-min-price" name="min_price" value="{{ request('min_price') }}" class="field"
                            min="0" step="50000" inputmode="numeric">
                    </div>
                    <div>
                        <label for="f-max-price" class="field-label">Harga maks (Rp)</label>
                        <input type="number" id="f-max-price" name="max_price" value="{{ request('max_price') }}" class="field"
                            min="0" step="50000" inputmode="numeric">
                    </div>
                    <div>
                        <label for="f-min-year" class="field-label">Tahun dari</label>
                        <input type="number" id="f-min-year" name="min_year" value="{{ request('min_year') }}" class="field"
                            min="1980" max="{{ date('Y') + 1 }}" inputmode="numeric">
                    </div>
                    <div>
                        <label for="f-max-year" class="field-label">Tahun sampai</label>
                        <input type="number" id="f-max-year" name="max_year" value="{{ request('max_year') }}" class="field"
                            min="1980" max="{{ date('Y') + 1 }}" inputmode="numeric">
                    </div>
                </div>
            </details>
            <div class="col-span-2 flex flex-wrap items-center justify-between gap-3 md:border-t md:border-line md:pt-4 lg:col-span-6">
                <p id="search-status" class="font-medium text-muted" role="status" aria-live="polite">
                    {{ $cars->total() }} mobil{{ $hasFilter ? ' cocok dengan filter' : '' }}
                </p>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('home') }}#armada" id="reset-button" class="btn-quiet">Hapus filter</a>
                    <button type="submit" class="btn-outline">Terapkan filter</button>
                </div>
            </div>
        </form>

        <p id="loading" class="mt-8 hidden items-center gap-3 text-muted" aria-hidden="true">
            <span class="inline-block size-5 animate-spin rounded-full border-2 border-line border-t-brand-700"></span>
            Memuat daftar mobil...
        </p>

        <div id="search-error" class="mt-8 hidden rounded-3xl border-2 border-ink bg-white p-6" role="alert">
            <p class="font-semibold">Daftar mobil gagal dimuat.</p>
            <p id="search-error-detail" class="mt-1 text-muted">Periksa koneksi internet, lalu coba lagi.</p>
            <button type="button" id="search-retry" class="btn-outline mt-4">Coba lagi</button>
        </div>

        <div id="no-results" class="{{ $cars->isEmpty() ? '' : 'hidden' }} mt-8 rounded-3xl border border-line bg-white p-6">
            @if($fleetCount === 0)
                <p class="font-semibold">Belum ada mobil yang ditampilkan.</p>
                <p class="mt-1 text-muted">Tanyakan unit yang tersedia langsung lewat WhatsApp.</p>
            @else
                <p class="font-semibold">Tidak ada mobil yang cocok dengan filter ini.</p>
                <p class="mt-1 text-muted">Longgarkan rentang harga atau tahun, atau hapus filter untuk melihat semua mobil.</p>
                <a href="{{ route('home') }}#armada" class="btn-outline mt-4" data-reset-filter>Hapus filter</a>
            @endif
        </div>

        <div id="cars-grid" data-whatsapp="{{ $whatsappNumber }}"
            class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($cars as $car)
                @include('partials.car-card', ['car' => $car])
            @endforeach
        </div>

        <div id="cars-pagination" class="mt-10">
            {{ $cars->links() }}
        </div>
    </div>
</section>
