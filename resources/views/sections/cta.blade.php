{{-- Latar terang: footer tepat di bawahnya sudah biru gelap, jadi banner ini dibuat kontras dengan footer. --}}
<section class="container-page pb-16 md:pb-24" aria-labelledby="cta-title">
    <div class="flex flex-col gap-6 rounded-3xl bg-brand-100 px-6 py-10 md:flex-row md:items-center md:justify-between md:px-12 md:py-14">
        <div class="max-w-xl">
            <h2 id="cta-title" class="text-3xl md:text-4xl">Butuh mobil minggu ini?</h2>
            <p class="mt-3 text-lg text-muted">
                Kirim tanggal sewa dan jumlah penumpang, kami bantu pilihkan mobil yang kosong.
            </p>
        </div>
        <a href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode('Halo, saya butuh mobil untuk tanggal ... , ... orang.') }}"
            target="_blank" rel="noopener noreferrer" class="btn-primary min-h-12 shrink-0 px-6 text-lg">
            <i class="bi bi-whatsapp" aria-hidden="true"></i> Pesan via WhatsApp
        </a>
    </div>
</section>
