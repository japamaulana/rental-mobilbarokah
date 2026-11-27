@php
    // Ketentuan saat menyewa (dari website lama). Daftar persyaratan dokumen ada di config('rental.requirements').
    $rules = [
        ['icon' => 'bi-chat-dots', 'title' => 'Pemesanan', 'body' => 'Lewat WhatsApp atau datang langsung ke kantor sebelum berangkat.'],
        ['icon' => 'bi-clock-history', 'title' => 'Keterlambatan', 'body' => 'Denda 10% dari jumlah jam sewa.'],
        ['icon' => 'bi-fuel-pump', 'title' => 'BBM', 'body' => 'Ditanggung penyewa.'],
        ['icon' => 'bi-tools', 'title' => 'Kerusakan', 'body' => 'Kerusakan karena kelalaian ditanggung penyewa.'],
    ];
@endphp

<section id="syarat" class="on-dark surface-dark py-16 md:py-24" aria-labelledby="syarat-title">
    <div class="container-page">
        <div class="max-w-2xl">
            <h2 id="syarat-title" class="text-3xl md:text-5xl">Syarat &amp; ketentuan</h2>
            <p class="mt-4 text-lg text-white">
                Siapkan persyaratan berikut sebelum menyewa. Kalau ada yang belum lengkap, tanyakan dulu lewat WhatsApp.
            </p>
        </div>

        <div class="mt-10 grid gap-8 lg:grid-cols-[1.15fr_1fr] lg:gap-12">
            <div class="rounded-3xl bg-white p-6 text-ink md:p-8">
                <h3 class="text-2xl">Persyaratan</h3>
                <ol class="mt-5 grid gap-x-8 gap-y-3 sm:grid-cols-2">
                    @foreach($business['requirements'] as $i => $item)
                        <li class="flex gap-3">
                            <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-brand-50 text-sm font-bold text-brand-700" aria-hidden="true">
                                {{ $i + 1 }}
                            </span>
                            <span class="pt-0.5">{{ $item }}</span>
                        </li>
                    @endforeach
                </ol>
                <p class="mt-6 flex items-start gap-2 rounded-2xl bg-accent-50 p-4 font-semibold text-accent-700">
                    <i class="bi bi-exclamation-circle mt-0.5" aria-hidden="true"></i>
                    {{ $business['requirements_note'] }}
                </p>
            </div>

            <div>
                <h3 class="text-2xl">Ketentuan sewa</h3>
                <dl class="mt-5 divide-y divide-white/15 border-y border-white/15">
                    @foreach($rules as $rule)
                        <div class="flex gap-4 py-4">
                            <i class="bi {{ $rule['icon'] }} text-2xl text-brand-200" aria-hidden="true"></i>
                            <div>
                                <dt class="font-semibold">{{ $rule['title'] }}</dt>
                                <dd class="mt-1 text-white">{{ $rule['body'] }}</dd>
                            </div>
                        </div>
                    @endforeach
                </dl>

                <a href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode('Halo, saya mau tanya soal syarat sewa.') }}"
                    target="_blank" rel="noopener noreferrer" class="btn-light mt-6">
                    <i class="bi bi-whatsapp" aria-hidden="true"></i> Tanya soal syarat
                </a>
            </div>
        </div>
    </div>
</section>
