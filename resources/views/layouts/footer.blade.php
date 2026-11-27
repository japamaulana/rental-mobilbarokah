@php
    $home = url('/');
@endphp

<footer class="on-dark bg-brand-950 text-white">
    <div class="container-page py-12 md:py-16">
        <div class="flex flex-col gap-8 border-b border-white/10 pb-10 md:flex-row md:items-center md:justify-between">
            <div class="max-w-md">
                <p class="text-2xl font-bold leading-tight tracking-tight">
                    {{ $business['name'] }}
                    <span class="block text-sm font-medium tracking-wide text-brand-200">{{ $business['tagline'] }}</span>
                </p>
                <p class="mt-3 text-brand-200">
                    Sewa mobil harian di Karawang sejak {{ $business['founded_year'] }}.
                    Pesan lewat WhatsApp atau datang langsung ke kantor kami.
                </p>
                <ul class="mt-5 flex gap-2" aria-label="Media sosial">
                    <li>
                        <a href="{{ $business['social']['facebook'] }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex size-11 items-center justify-center rounded-full bg-white/10 text-lg hover:bg-white hover:text-brand-950"
                            aria-label="Facebook">
                            <i class="bi bi-facebook" aria-hidden="true"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ $business['social']['instagram'] }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex size-11 items-center justify-center rounded-full bg-white/10 text-lg hover:bg-white hover:text-brand-950"
                            aria-label="Instagram">
                            <i class="bi bi-instagram" aria-hidden="true"></i>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener noreferrer" class="btn-light">
                    <i class="bi bi-whatsapp" aria-hidden="true"></i> Chat WhatsApp
                </a>
                <a href="tel:{{ $business['office_phone_tel'] }}" class="btn-outline-light">
                    <i class="bi bi-telephone" aria-hidden="true"></i> Telepon {{ $business['office_phone_display'] }}
                </a>
            </div>
        </div>

        <div class="grid gap-8 pt-10 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1.4fr_1.2fr]">
            <nav aria-labelledby="f-jelajahi">
                <h2 id="f-jelajahi" class="text-sm font-semibold text-brand-200">Jelajahi</h2>
                <ul class="mt-3 space-y-1">
                    <li><a href="{{ $home }}#armada" class="inline-block py-1.5 hover:underline hover:underline-offset-4">Armada</a></li>
                    <li><a href="{{ $home }}#cara-sewa" class="inline-block py-1.5 hover:underline hover:underline-offset-4">Cara sewa</a></li>
                    <li><a href="{{ $home }}#syarat" class="inline-block py-1.5 hover:underline hover:underline-offset-4">Syarat sewa</a></li>
                    <li><a href="{{ $home }}#lokasi" class="inline-block py-1.5 hover:underline hover:underline-offset-4">Lokasi</a></li>
                </ul>
            </nav>

            @if($footerCars->isNotEmpty())
                <nav aria-labelledby="f-armada">
                    <h2 id="f-armada" class="text-sm font-semibold text-brand-200">Armada</h2>
                    <ul class="mt-3 space-y-1">
                        @foreach($footerCars as $car)
                            <li>
                                <a href="{{ route('car.detail', $car->id) }}" class="inline-block py-1.5 hover:underline hover:underline-offset-4">
                                    {{ $car->name }} {{ $car->year }} <span class="text-brand-200">{{ $car->transmission }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            <div>
                <h2 class="text-sm font-semibold text-brand-200">Alamat kantor</h2>
                <a href="{{ $business['map']['link_url'] }}" target="_blank" rel="noopener noreferrer"
                    class="mt-3 flex items-start gap-3 py-1.5 hover:underline hover:underline-offset-4">
                    <i class="bi bi-geo-alt mt-0.5 text-brand-200" aria-hidden="true"></i>
                    <span>{{ $business['address'] }}</span>
                </a>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-brand-200">Hubungi kami</h2>
                <ul class="mt-3 space-y-1">
                    <li>
                        <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener noreferrer"
                            class="flex items-center gap-3 py-1.5 hover:underline hover:underline-offset-4">
                            <i class="bi bi-whatsapp text-brand-200" aria-hidden="true"></i> WhatsApp {{ $business['phone_display'] }}
                        </a>
                    </li>
                    <li>
                        <a href="tel:{{ $business['office_phone_tel'] }}" class="flex items-center gap-3 py-1.5 hover:underline hover:underline-offset-4">
                            <i class="bi bi-telephone text-brand-200" aria-hidden="true"></i> Telp./faks {{ $business['office_phone_display'] }}
                        </a>
                    </li>
                    <li>
                        {{-- <wbr> sebelum "@" supaya email hanya patah di sana, bukan di tengah kata --}}
                        <a href="mailto:{{ $business['email'] }}" class="flex items-start gap-3 py-1.5 hover:underline hover:underline-offset-4">
                            <i class="bi bi-envelope mt-0.5 text-brand-200" aria-hidden="true"></i>
                            <span>{{ Str::before($business['email'], '@') }}<wbr>{{ '@' . Str::after($business['email'], '@') }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <p class="container-page py-5 text-sm text-brand-200">&copy; {{ date('Y') }} {{ $business['name'] }}</p>
    </div>
</footer>
