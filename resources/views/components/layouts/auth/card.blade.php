<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    @include('partials.head')
    <title>{{ $title ?? config('app.name') }}</title>
</head>
<body class="min-h-screen bg-neutral-100 dark:bg-neutral-950 antialiased">
    <div class="flex min-h-screen items-center justify-center p-6">
        <div class="w-full max-w-md">
            <div class="rounded-xl bg-white dark:bg-neutral-900 shadow border dark:border-neutral-800 p-8">
                <a href="{{ route('home') }}" class="mb-6 flex justify-center">
                    <x-app-logo-icon class="h-9 w-9 text-black dark:text-white" />
                </a>

                {{ $slot }}
            </div>
        </div>
    </div>

    @fluxScripts
</body>
</html>
