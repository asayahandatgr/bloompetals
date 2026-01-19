<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    @include('partials.head')
    <title>{{ $title ?? config('app.name') }}</title>
</head>
<body class="min-h-screen antialiased dark:bg-neutral-950">
<div class="grid min-h-screen lg:grid-cols-2">

    {{-- LEFT --}}
    <div class="hidden lg:flex flex-col justify-between bg-neutral-900 p-10 text-white">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <x-app-logo-icon class="h-8 w-8 text-white" />
            <span class="font-semibold">{{ config('app.name') }}</span>
        </a>

        @php
            [$message, $author] = str(Illuminate\Foundation\Inspiring::quotes()->random())->explode('-');
        @endphp

        <blockquote>
            <p class="text-xl italic">“{{ trim($message) }}”</p>
            <footer class="mt-2 text-sm opacity-70">{{ trim($author) }}</footer>
        </blockquote>
    </div>

    {{-- RIGHT --}}
    <div class="flex items-center justify-center p-6">
        <div class="w-full max-w-sm space-y-6">
            {{ $slot }}
        </div>
    </div>

</div>

@fluxScripts
</body>
</html>
