<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') · Admin {{ $business['name'] }}</title>
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>
<body class="bg-paper">
    @php
        $navItems = [
            ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'bi-speedometer2', 'label' => 'Dashboard'],
            ['route' => 'admin.cars.index', 'match' => 'admin.cars.*', 'icon' => 'bi-car-front', 'label' => 'Mobil'],
            ['route' => 'admin.reviews.index', 'match' => 'admin.reviews.*', 'icon' => 'bi-chat-square-text', 'label' => 'Ulasan'],
        ];
    @endphp

    <div class="lg:flex lg:min-h-screen">
        <!-- Sidebar: tetap di desktop, panel geser di ponsel -->
        <div id="admin-sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-ink/40 lg:hidden"></div>
        <aside id="admin-sidebar"
            class="on-dark fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-brand-950 text-white transition-transform lg:static lg:translate-x-0"
            aria-label="Menu admin">
            <div class="flex h-16 items-center justify-between px-5">
                <a href="{{ route('admin.dashboard') }}" class="font-display text-xl font-bold leading-tight">
                    {{ $business['name'] }}
                    <span class="block font-sans text-xs font-medium text-brand-200">Panel admin</span>
                </a>
                <button type="button" id="admin-sidebar-close" class="inline-flex size-11 items-center justify-center rounded-xl hover:bg-white/10 lg:hidden"
                    aria-label="Tutup menu">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>

            <nav class="mt-4 flex-1 px-3" aria-label="Navigasi admin">
                <ul class="space-y-1">
                    @foreach($navItems as $item)
                        @php $active = request()->routeIs($item['match']); @endphp
                        <li>
                            <a href="{{ route($item['route']) }}"
                                @if($active) aria-current="page" @endif
                                @class([
                                    'flex min-h-11 items-center gap-3 rounded-xl px-3 font-medium transition-colors',
                                    'bg-white text-brand-950' => $active,
                                    'text-brand-200 hover:bg-white/10 hover:text-white' => ! $active,
                                ])>
                                <i class="bi {{ $item['icon'] }}" aria-hidden="true"></i>
                                {{ $item['label'] }}
                                @if($item['label'] === 'Ulasan' && $pendingReviewCount > 0)
                                    <span class="ml-auto rounded-full bg-accent-600 px-2 py-0.5 text-xs font-bold text-white">
                                        {{ $pendingReviewCount }}<span class="sr-only"> menunggu</span>
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="border-t border-white/15 p-3">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-brand-200 hover:bg-white/10 hover:text-white">
                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Lihat website
                </a>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-line bg-white px-4 md:px-6">
                <button type="button" id="admin-sidebar-open" class="-ml-2 inline-flex size-11 items-center justify-center rounded-xl hover:bg-brand-50 lg:hidden"
                    aria-controls="admin-sidebar" aria-expanded="false" aria-label="Buka menu">
                    <i class="bi bi-list text-2xl" aria-hidden="true"></i>
                </button>
                <h1 class="truncate text-2xl">@yield('page-title', 'Dashboard')</h1>
                <div class="ml-auto flex items-center gap-3">
                    <span class="hidden text-muted sm:inline">{{ Auth::guard('admin')->user()->username }}</span>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-outline min-h-10 px-3 text-sm">
                            <i class="bi bi-box-arrow-right" aria-hidden="true"></i> Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="p-4 md:p-6">
                @if(session('success'))
                    <p class="mb-4 rounded-2xl bg-brand-50 p-4 font-medium text-brand-950" role="status">{{ session('success') }}</p>
                @endif

                @if(session('error'))
                    <p class="mb-4 rounded-2xl border border-ink bg-white p-4" role="alert">{{ session('error') }}</p>
                @endif

                @if($errors->any())
                    <div class="mb-4 rounded-2xl border border-ink bg-white p-4" role="alert">
                        <p class="font-semibold">Periksa lagi isian berikut:</p>
                        <ul class="mt-1 list-inside list-disc">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
