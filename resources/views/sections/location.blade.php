<section id="lokasi" class="py-16 md:py-24" aria-labelledby="lokasi-title">
    <div class="container-page grid items-center gap-10 lg:grid-cols-2 lg:gap-14">
        <div>
            <h2 id="lokasi-title" class="text-3xl md:text-5xl">Rental mobil di Karawang sejak {{ $business['founded_year'] }}</h2>
            <p class="mt-5 max-w-prose text-lg text-muted">
                {{ $business['name'] }} menyewakan mobil harian untuk keperluan keluarga, kerja, dan acara.
                Pesan lewat WhatsApp atau datang langsung ke kantor kami. Kami juga melayani antar jemput
                ke stasiun, bandara, dan acara pernikahan.
            </p>

            <dl class="mt-8 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-white p-5 ring-1 ring-line sm:col-span-2">
                    <dt class="flex items-center gap-2 text-sm font-semibold text-muted">
                        <i class="bi bi-geo-alt" aria-hidden="true"></i> Alamat kantor
                    </dt>
                    <dd class="mt-2">{{ $business['address'] }}</dd>
                </div>
                <div class="rounded-2xl bg-white p-5 ring-1 ring-line">
                    <dt class="flex items-center gap-2 text-sm font-semibold text-muted">
                        <i class="bi bi-whatsapp" aria-hidden="true"></i> WhatsApp
                    </dt>
                    <dd class="mt-2">
                        <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener noreferrer" class="link">
                            {{ $business['phone_display'] }}
                        </a>
                    </dd>
                </div>
                <div class="rounded-2xl bg-white p-5 ring-1 ring-line">
                    <dt class="flex items-center gap-2 text-sm font-semibold text-muted">
                        <i class="bi bi-telephone" aria-hidden="true"></i> Telepon / faks
                    </dt>
                    <dd class="mt-2">
                        <a href="tel:{{ $business['office_phone_tel'] }}" class="link">{{ $business['office_phone_display'] }}</a>
                    </dd>
                </div>
                <div class="rounded-2xl bg-white p-5 ring-1 ring-line sm:col-span-2">
                    <dt class="flex items-center gap-2 text-sm font-semibold text-muted">
                        <i class="bi bi-envelope" aria-hidden="true"></i> Email
                    </dt>
                    <dd class="mt-2 [overflow-wrap:anywhere]">
                        <a href="mailto:{{ $business['email'] }}" class="link">{{ $business['email'] }}</a>
                    </dd>
                </div>
            </dl>

            <a href="{{ $business['map']['link_url'] }}" target="_blank" rel="noopener noreferrer" class="btn-outline mt-8">
                <i class="bi bi-map" aria-hidden="true"></i> Buka rute di Google Maps
            </a>
        </div>

        <div class="overflow-hidden rounded-3xl bg-brand-50 ring-1 ring-line">
            <iframe src="{{ $business['map']['embed_url'] }}" title="Peta lokasi {{ $business['name'] }}"
                width="600" height="440" class="block h-80 w-full border-0 md:h-[440px]" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
    </div>
</section>
