<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloomPetals — Toko Bunga Online</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
    [x-cloak] { display: none !important; }
    </style>
</head>

<body>

{{-- SPLASH INTRO --}}
<div id="splash"
     class="fixed inset-0 z-[9999]
            flex items-center justify-center
            bg-gradient-to-b from-pink-300 to-pink-100
            transition-opacity duration-700">

    {{-- WRAPPER POSISI --}}
    <div class="relative w-full h-40 flex items-center justify-center">

        {{-- LOGO --}}
        <div id="splash-logo"
             class="absolute
                    opacity-0 scale-75
                    transition-all duration-700">
            <img src="images/logo.png" class="w-32 mx-auto" alt="">
        </div>

        {{-- LOGO + TEXT --}}
        <div id="splash-text"
             class="absolute
                    opacity-0 scale-75
                    transition-all duration-700">
            <img src="images/logo 2.png" class="w-52 mx-auto" alt="">
        </div>

    </div>
</div>






{{-- NAVBAR --}}
@include('partials.navbar')


{{-- HERO --}}
<section class="px-4 sm:px-6 lg:px-8 pt-6">
    <div class="relative h-52 sm:h-64 md:h-96 rounded-xl overflow-hidden max-w-7xl mx-auto">
        <img src="{{ asset('images/hero.png') }}"
            class="absolute inset-0 w-full h-full object-cover">

        <div class="absolute inset-0 bg-white/40"></div>

        <div class="absolute inset-0 flex flex-col justify-center items-center text-center px-4">
            <h2 class="text-2xl md:text-4xl font-bold text-pink-500">
                We are Wileaf
            </h2>
            <p class="text-2xl md:text-4xl font-bold text-pink-500">
                Ideal for everyperson
            </p>
        </div>
    </div>
</section>


{{-- PRODUK --}}
<section id="produk"
    class="px-4 sm:px-6 lg:px-8 pt-16 pb-20">

    <div class="max-w-7xl mx-auto
        space-y-10
        md:space-y-0 md:grid md:grid-cols-3 md:gap-8">

        <!-- Mawar -->
        <div class="flex gap-4 items-center
                    md:flex-col md:items-center">
            <img src="{{ asset('images/mawar.png') }}"
                class="w-36 h-36 object-cover rounded-xl shadow
                        md:w-full md:h-48">

            <div class="text-center">
                <span class="bg-pink-200 text-pink-600 text-sm px-4 py-1 rounded-full inline-block">
                    Mawar
                </span>
                <p class="text-sm text-gray-600 mt-2 leading-relaxed text-justify max-w-xs mx-auto">
                    Di balik durinya, mawar menyimpan pesan tentang cinta dan ketulusan.
                </p>
            </div>
        </div>

        <!-- Lily -->
        <div class="flex gap-4 items-center flex-row-reverse
                    md:flex-col md:items-center">
            <img src="{{ asset('images/lily.png') }}"
                class="w-36 h-36 object-cover rounded-xl shadow
                        md:w-full md:h-48">

            <div class="text-center">
                <span class="bg-pink-200 text-pink-600 text-sm px-4 py-1 rounded-full inline-block">
                    Lily
                </span>
                <p class="text-sm text-gray-600 mt-2 leading-relaxed text-justify max-w-xs mx-auto">
                    Putihnya lily menyimpan makna suci dan ketenangan jiwa.
                </p>
            </div>
        </div>

        <!-- Tulip -->
        <div class="flex gap-4 items-center
                    md:flex-col md:items-center">
            <img src="{{ asset('images/tulip.png') }}"
                class="w-36 h-36 object-cover rounded-xl shadow
                        md:w-full md:h-48">

            <div class="text-center">
                <span class="bg-pink-200 text-pink-600 text-sm px-4 py-1 rounded-full inline-block">
                    Tulip
                </span>
                <p class="text-sm text-gray-600 mt-2 leading-relaxed text-justify max-w-xs mx-auto">
                    Sederhana tapi penuh makna, seperti tulip yang tumbuh dengan cinta.
                </p>
            </div>
        </div>

    </div>
</section>


{{-- FOOTER --}}
@include('partials.footer')

<script>
window.addEventListener('load', () => {
    const splash = document.getElementById('splash')
    const logo = document.getElementById('splash-logo')
    const text = document.getElementById('splash-text')

    setTimeout(() => {
        logo.classList.remove('opacity-0', 'scale-75')
        logo.classList.add('opacity-100', 'scale-100')
    }, 300)

    setTimeout(() => {
        logo.classList.remove('opacity-100', 'scale-100')
        logo.classList.add('opacity-0', 'scale-90')
    }, 1400)

    setTimeout(() => {
        text.classList.remove('opacity-0', 'scale-75')
        text.classList.add('opacity-100', 'scale-100')
    }, 1700)

    setTimeout(() => {
        splash.classList.add('opacity-0')
    }, 3000)

    setTimeout(() => {
        splash.remove()
    }, 3700)
})
</script>







</body>
</html>
