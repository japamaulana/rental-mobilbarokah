@php
    $terms = [
        ['icon' => 'bi-person-vcard', 'title' => 'Dokumen', 'body' => 'Serahkan KTP, ID card, dan SIM A yang masih berlaku, serta tinggalkan satu motor sebagai jaminan.'],
        ['icon' => 'bi-clock-history', 'title' => 'Keterlambatan', 'body' => 'Denda 10% dari jumlah jam sewa.'],
        ['icon' => 'bi-chat-dots', 'title' => 'Pemesanan', 'body' => 'Lewat WhatsApp atau datang langsung ke lokasi sebelum berangkat.'],
        ['icon' => 'bi-fuel-pump', 'title' => 'BBM', 'body' => 'Ditanggung penyewa.'],
        ['icon' => 'bi-tools', 'title' => 'Kerusakan', 'body' => 'Kerusakan karena kelalaian ditanggung penyewa.'],
    ];
@endphp

<section id="syarat" class="on-dark surface-dark py-16 md:py-24" aria-labelledby="syarat-title">
    <div class="container-page">
        <div class="max-w-2xl">
            <h2 id="syarat-title" class="text-3xl md:text-5xl">Syarat sewa</h2>
            <p class="mt-4 text-lg text-white">Siapkan ini sebelum mengambil mobil, supaya serah terima cepat.</p>
        </div>

        <div class="mt-12 grid gap-x-10 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($terms as $term)
                <div>
                    <i class="bi {{ $term['icon'] }} text-4xl" aria-hidden="true"></i>
                    <h3 class="mt-3 text-xl">{{ $term['title'] }}</h3>
                    <p class="mt-2 text-white">{{ $term['body'] }}</p>
                </div>
            @endforeach

            <div class="rounded-3xl border border-white/25 bg-white/5 p-6">
                <h3 class="text-xl">Ada pertanyaan soal syarat?</h3>
                <p class="mt-2 text-white">Tanyakan dulu sebelum datang, kami jawab lewat WhatsApp.</p>
                <a href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode('Halo, saya mau tanya soal syarat sewa.') }}"
                    target="_blank" rel="noopener noreferrer" class="btn-light mt-5">
                    <i class="bi bi-whatsapp" aria-hidden="true"></i> Tanya syarat
                </a>
            </div>
        </div>
    </div>
</section>
