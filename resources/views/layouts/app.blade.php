<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil Barokah Warna-Warni</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body class="bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <nav
        class="fixed top-0 left-0 w-full bg-white/95 backdrop-blur-sm shadow-sm border-b border-gray-100 px-4 md:px-8 py-4 flex justify-between items-center z-50 transition-all duration-300">
        <a href="#home"
            class="text-xl md:text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent hover:opacity-80 transition">
            Barokah Rent Car
        </a>

        <!-- Menu Desktop -->
        <div id="menu" class="hidden md:flex items-center space-x-8">
            <a href="#home" class="nav-link text-gray-700 hover:text-blue-600 font-medium relative group">
                Beranda
                <span
                    class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
            </a>

            <!-- Dropdown Tentang Kami -->
            <div class="relative group">
                <button class="flex items-center text-gray-700 hover:text-blue-600 font-medium relative group">
                    Tentang Kami
                    <i class="bi bi-chevron-down ml-1 text-xs transition-transform group-hover:rotate-180"></i>
                    <span
                        class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
                </button>
                <div
                    class="absolute left-0 mt-3 w-48 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0">
                    <a href="#about"
                        class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition rounded-t-xl">Profil</a>
                    <a href="#cars"
                        class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition rounded-b-xl">Daftar
                        Mobil</a>
                </div>
            </div>

            <a href="#syarat" class="nav-link text-gray-700 hover:text-blue-600 font-medium relative group">
                Syarat & Ketentuan
                <span
                    class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
            </a>
            <a href="#location" class="nav-link text-gray-700 hover:text-blue-600 font-medium relative group">
                Lokasi
                <span
                    class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
            </a>
        </div>

        <!-- Menu Mobile -->
        <div class="md:hidden">
            <button id="mobile-menu-btn" class="p-2 text-gray-700 hover:bg-gray-100 rounded-lg transition">
                <i id="mobile-menu-icon" class="bi bi-list text-2xl transition-transform duration-300"></i>
            </button>

            <div id="mobile-menu"
                class="absolute top-full left-0 right-0 bg-white shadow-xl border-t border-gray-100 flex flex-col overflow-hidden hidden transform transition-all duration-300">
                <a href="#home"
                    class="px-6 py-4 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition border-b border-gray-50">Beranda</a>
                <a href="#about"
                    class="px-6 py-4 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition border-b border-gray-50">Profil</a>
                <a href="#cars"
                    class="px-6 py-4 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition border-b border-gray-50">Daftar
                    Mobil</a>
                <a href="#syarat"
                    class="px-6 py-4 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition border-b border-gray-50">Syarat
                    & Ketentuan</a>
                <a href="#location"
                    class="px-6 py-4 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition">Lokasi</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-24">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('layouts.footer')

    <!-- Tombol WhatsApp Floating -->
    <a href="https://wa.me/628128892853?text=Halo%20saya%20ingin%20sewa%20mobil" target="_blank"
        class="fixed bottom-6 right-6 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white p-4 rounded-full shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-110 z-50">
        <i class="bi bi-whatsapp text-3xl"></i>
    </a>

</body>

</html>
