{{-- Alur sewa yang sebenarnya, disusun dari syarat sewa yang ada. Tidak ada sistem booking online. --}}
@php
    $steps = [
        ['title' => 'Pilih mobil', 'body' => 'Lihat daftar armada di atas. Harga tertulis per hari, belum termasuk BBM.'],
        ['title' => 'Tanya lewat WhatsApp', 'body' => 'Sebutkan mobil dan tanggal sewa. Kami balas dengan ketersediaan unitnya.'],
        ['title' => 'Lengkapi persyaratan', 'body' => 'Siapkan dokumen asli (KTP, SIM, KK, surat nikah, dan lainnya), bersedia difoto, dan tempat tinggal Anda disurvei.'],
        ['title' => 'Ambil atau diantar', 'body' => 'Ambil mobil di kantor kami, atau minta diantar ke stasiun, bandara, dan acara pernikahan.'],
    ];
@endphp

<section id="cara-sewa" class="border-t border-line bg-white py-16 md:py-24" aria-labelledby="cara-title">
    <div class="container-page">
        <h2 id="cara-title" class="max-w-xl text-3xl md:text-5xl">Cara sewa mobil di {{ $business['name'] }}</h2>

        <ol class="mt-10 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            @foreach($steps as $i => $step)
                <li class="rounded-3xl bg-brand-50 p-6">
                    <p class="text-4xl font-bold text-brand-700" aria-hidden="true">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</p>
                    <h3 class="mt-3 text-xl">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-muted">{{ $step['body'] }}</p>
                </li>
            @endforeach
        </ol>

        <p class="mt-8 text-muted">
            Masih ragu mobil mana yang cocok?
            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode('Halo, saya butuh saran mobil untuk ... orang, tanggal ...') }}"
                target="_blank" rel="noopener noreferrer" class="link">Tanyakan di WhatsApp</a>.
        </p>
    </div>
</section>
