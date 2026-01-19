<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
</head>

<body class="min-h-screen">

    {{-- FULLSCREEN CONTAINER --}}
    <div class="min-h-screen w-full flex items-center justify-center
                bg-gradient-to-b from-pink-400 via-pink-300 to-pink-100
                px-4">

        {{-- SLOT TANPA MAX-W BODO --}}
        {{ $slot }}

    </div>

    @fluxScripts
</body>
</html>
