<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloomPetals — Toko Bunga Online</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    @include('partials.navbar')

    <main class="w-full max-w-7xl mx-auto px-4 sm:px-6 md:px-8 py-6 md:py-10">
    {{ $slot }}
</main>
    {{-- FOOTER --}}
@include('partials.footer')

    @livewireScripts
</body>
</html>
