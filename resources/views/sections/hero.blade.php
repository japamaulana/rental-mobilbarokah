@php
    $waAsk = 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode('Halo, saya mau tanya mobil yang kosong.');
    $today = now()->toDateString();
@endphp

<section class="on-dark surface-hero pb-28 md:pb-36" aria-labelledby="hero-title">
    <div class="container-page grid items-center gap-8 pt-10 md:grid-cols-[1.1fr_1fr] md:pt-16 lg:gap-14">
        <div>
            <h1 id="hero-title" class="text-4xl leading-[1.1] sm:text-5xl md:text-[2.75rem] lg:text-[3.25rem] xl:text-6xl">
                @if($lowestPrice)
                    Sewa mobil di Karawang mulai Rp {{ number_format($lowestPrice, 0, ',', '.') }} per hari
                @else
                    Sewa mobil harian di Karawang
                @endif
            </h1>
            <p class="mt-5 max-w-xl text-lg text-white md:text-xl">
                @if($fleetCount > 0){{ $fleetCount }} mobil siap disewa, harga jelas per hari. @endif
                Pesan lewat WhatsApp atau datang langsung ke tempat kami di {{ $business['address_short'] }}.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                <a href="{{ $waAsk }}" id="hero-cta" target="_blank" rel="noopener noreferrer" class="btn-primary min-h-12 px-6 text-lg">
                    <i class="bi bi-whatsapp" aria-hidden="true"></i> Pesan via WhatsApp
                </a>
                <a href="#armada" class="btn-light min-h-12 px-6 text-lg">Lihat semua mobil</a>
            </div>
        </div>

        @if($heroCar)
            <figure class="rounded-3xl bg-white/10 p-3">
                <img src="{{ $heroCar->image_url }}" alt="Foto {{ $heroCar->name }} {{ $heroCar->year }} dari armada kami"
                    width="960" height="720" fetchpriority="high"
                    class="aspect-[4/3] w-full rounded-2xl object-cover">
                <figcaption class="px-2 pb-1 pt-3 text-sm text-white">
                    {{ $heroCar->name }} {{ $heroCar->year }}, transmisi {{ strtolower($heroCar->transmission) }}.
                    <a href="{{ route('car.detail', $heroCar->id) }}" class="font-semibold underline underline-offset-4">Lihat detail</a>
                </figcaption>
            </figure>
        @endif
    </div>
</section>

<section class="container-page relative z-10 -mt-20 md:-mt-24" aria-labelledby="cek-title">
    <div class="rounded-3xl bg-white p-5 shadow-[0_20px_50px_-20px_rgb(19_54_64/0.35)] md:p-8">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <h2 id="cek-title" class="text-2xl md:text-3xl">Cek mobil kosong</h2>
            <ul class="flex flex-wrap gap-2" aria-label="Info singkat">
                <li class="chip bg-brand-50 text-brand-700"><i class="bi bi-check2" aria-hidden="true"></i> Melayani sejak {{ $business['founded_year'] }}</li>
                <li class="chip bg-brand-50 text-brand-700"><i class="bi bi-check2" aria-hidden="true"></i> Antar jemput stasiun, bandara, pernikahan</li>
                <li class="chip bg-brand-50 text-brand-700"><i class="bi bi-check2" aria-hidden="true"></i> Harga per hari, BBM ditanggung penyewa</li>
            </ul>
        </div>

        {{-- Tidak ada sistem booking: form ini merangkai pesan lalu membukanya di WhatsApp. --}}
        <form id="booking-form" action="https://wa.me/{{ $whatsappNumber }}" method="GET" target="_blank"
            data-whatsapp="{{ $whatsappNumber }}"
            class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-[1.4fr_1fr_1fr_1.2fr_auto] xl:items-end">
            <div class="sm:col-span-2 lg:col-span-1">
                <label for="b-car" class="field-label">Mobil</label>
                <select id="b-car" name="car" class="field">
                    <option value="">Bantu pilihkan</option>
                    @foreach($fleet as $car)
                        <option value="{{ $car->name }} {{ $car->year }} ({{ $car->transmission }})">
                            {{ $car->name }} {{ $car->year }}, {{ $car->transmission }}, Rp {{ number_format($car->price_per_day, 0, ',', '.') }}/hari
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="b-start" class="field-label">Tanggal ambil</label>
                <input type="date" id="b-start" name="start" min="{{ $today }}" required class="field">
            </div>
            <div>
                <label for="b-end" class="field-label">Tanggal kembali</label>
                <input type="date" id="b-end" name="end" min="{{ $today }}" required class="field">
            </div>
            <div class="sm:col-span-2 lg:col-span-1">
                <label for="b-pickup" class="field-label">Cara ambil</label>
                <select id="b-pickup" name="pickup" class="field">
                    <option value="Ambil di tempat">Ambil di tempat kami</option>
                    <option value="Antar ke stasiun">Antar ke stasiun</option>
                    <option value="Antar ke bandara">Antar ke bandara</option>
                    <option value="Antar ke acara pernikahan">Antar ke acara pernikahan</option>
                </select>
            </div>
            <input type="hidden" name="text" value="Halo, saya mau tanya mobil yang kosong.">
            <button type="submit" class="btn-primary min-h-12 sm:col-span-2 lg:col-span-4 lg:justify-self-end lg:px-8 xl:col-span-1 xl:justify-self-stretch xl:px-5">
                <i class="bi bi-whatsapp" aria-hidden="true"></i> Tanya di WhatsApp
            </button>
            <p id="booking-error" class="empty:hidden text-sm font-semibold text-accent-700 sm:col-span-2 lg:col-span-4 xl:col-span-5" role="alert"></p>
        </form>
    </div>
</section>
