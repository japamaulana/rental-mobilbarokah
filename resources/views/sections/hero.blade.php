<section id="home"
    class="min-h-screen grid grid-cols-1 lg:grid-cols-2 items-center justify-center pt-24 bg-gradient-to-br from-blue-50 via-white to-indigo-50 text-gray-900 px-6 md:px-12 lg:px-16"
    data-aos="fade-up">

    <!-- Bagian Teks -->
    <div class="text-center lg:text-left order-2 lg:order-1 mt-8 lg:mt-0">
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-4 md:mb-6 leading-tight">
            <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                Sewa Mobil
            </span>
            <br>
            <span class="text-gray-800">Nyaman & Terjangkau</span>
        </h1>
        <p class="text-base md:text-lg lg:text-xl mb-6 md:mb-8 text-gray-600 max-w-lg mx-auto lg:mx-0">
            Temukan pilihan mobil terbaik untuk perjalanan Anda dengan harga yang bersahabat dan layanan profesional.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
            <a href="#about"
                class="btn-primary">
                Selengkapnya
            </a>
            <a href="#cars"
                class="px-6 py-3 bg-white text-blue-600 font-semibold rounded-xl border-2 border-blue-600 hover:bg-blue-50 transition-all duration-300">
                Lihat Mobil
            </a>
        </div>
    </div>

    <!-- Gambar -->
    <div class="flex justify-center lg:justify-end order-1 lg:order-2">
        <div class="relative">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-indigo-400 rounded-3xl blur-3xl opacity-20 transform rotate-3"></div>
            <img src="{{ asset('images/cars/hero-car.jpeg') }}" alt="Hero Car" 
                 class="relative w-full max-w-md md:max-w-2xl lg:max-w-3xl rounded-2xl shadow-2xl transform hover:scale-105 transition-transform duration-500">
        </div>
    </div>
</section>
