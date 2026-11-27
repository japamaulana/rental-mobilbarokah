<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', $business['name'])</title>
    <meta name="description" content="@yield('description', 'Sewa mobil harian di Karawang. Lihat harga per hari, syarat sewa, dan pesan lewat WhatsApp.')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="has-mobile-bar">
    @php
        $home = url('/');
        $waGeneral = 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode('Halo, saya mau tanya sewa mobil.');
        $navLinks = ['armada' => 'Armada', 'cara-sewa' => 'Cara sewa', 'syarat' => 'Syarat', 'lokasi' => 'Lokasi'];
    @endphp

    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-xl focus:bg-white focus:px-4 focus:py-2 focus:font-semibold">
        Lewati ke konten
    </a>

    <header class="on-dark sticky top-0 z-40 border-b border-white/10 bg-brand-950 text-white">
        <div class="container-page flex h-16 items-center justify-between gap-4 md:h-20">
            <a href="{{ $home }}" class="text-xl font-bold leading-none tracking-tight md:text-2xl">
                {{ $business['name'] }}
                <span class="mt-1 block text-xs font-medium tracking-wide text-brand-200 md:text-sm">{{ $business['tagline'] }}</span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden items-center gap-1 lg:flex">
                @foreach($navLinks as $anchor => $label)
                    <a href="{{ $home }}#{{ $anchor }}" class="rounded-xl px-3 py-2 font-medium text-white/90 hover:bg-white/10 hover:text-white">{{ $label }}</a>
                @endforeach
                <a href="{{ $waGeneral }}" target="_blank" rel="noopener noreferrer" class="btn-outline-light ml-3">
                    <i class="bi bi-whatsapp" aria-hidden="true"></i> Pesan via WhatsApp
                </a>
            </nav>

            {{-- Label "Menu" ditulis, bukan hanya ikon, supaya jelas ada menu di baliknya --}}
            <button type="button" id="mobile-menu-btn"
                class="-mr-2 inline-flex min-h-11 items-center gap-2 rounded-xl px-3 font-medium hover:bg-white/10 active:bg-white/20 lg:hidden"
                aria-controls="mobile-menu" aria-expanded="false">
                <i id="mobile-menu-icon" class="bi bi-list text-2xl" aria-hidden="true"></i>
                <span id="mobile-menu-label">Menu</span>
            </button>
        </div>

        <nav id="mobile-menu" aria-label="Navigasi utama" hidden
            class="absolute inset-x-0 top-full border-b border-white/10 bg-brand-950 pb-2 shadow-lg lg:hidden">
            @foreach($navLinks as $anchor => $label)
                <a href="{{ $home }}#{{ $anchor }}" class="block px-4 py-3.5 font-medium hover:bg-white/10">{{ $label }}</a>
            @endforeach
        </nav>
    </header>

    <main id="konten">
        @yield('content')
    </main>

    @include('layouts.footer')

    {{-- Bilah pesan di ponsel. Kalau halaman punya tombol pesan di layar pertama (data-reveal-after),
         bilah ini baru muncul setelah tombol itu lewat, supaya tidak ada dua tombol yang sama di satu layar. --}}
    <div id="mobile-bar" data-reveal-after="@yield('mobile_bar_reveal_after')"
        class="fixed inset-x-0 bottom-0 z-30 border-t border-line bg-white px-3 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] shadow-[0_-4px_12px_rgb(0_0_0/0.08)] transition-transform duration-200 md:hidden">
        <a href="@yield('mobile_bar_url', $waGeneral)" target="_blank" rel="noopener noreferrer" class="btn-primary w-full">
            <i class="bi bi-whatsapp" aria-hidden="true"></i> @yield('mobile_bar_label', 'Pesan via WhatsApp')
        </a>
    </div>
</body>

</html>
