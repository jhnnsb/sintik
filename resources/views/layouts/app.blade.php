<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SI-NTIK') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo-ntik.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&display=swap" rel="stylesheet">
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="langit-malam min-h-screen flex flex-col">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-[#3b2a86]/55 backdrop-blur border-b border-white/20">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        <div class="flex flex-wrap items-baseline gap-x-3">
                            <span class="text-2xl font-bold tracking-wide text-white"
                                style="font-family:'Cinzel',serif">NTIK</span>
                                    <span class="text-xs text-white/80">(Sistem Inventaris - iNfrastruktur TI
                                        Kampus)</span>
                        </div>
                        <div class="mt-1 text-white/90 [&_h2]:text-white/90">
                            {{ $header }}
                        </div>
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="flex-1">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="mt-8 border-t border-white/60 bg-white/45 backdrop-blur">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-wrap items-center
                    justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo-ntik.png') }}" alt="Logo NTIK" class="h-8 w-auto
                            object-contain">
                        <p class="text-sm text-gray-700">
                            <span class="font-semibold tracking-widest"
                                style="font-family:'Cinzel',serif">NTIK</span>
                            <span class="mx-1">&mdash;</span>
                            Sistem Inventaris &middot; Infrastruktur TI Kampus
                        </p>
                    </div>
                    <p class="flex items-center gap-2 text-xs italic text-gray-600">
                        May the uptime be ever in your favor.
                        <x-ikon nama="bintang" class="w-5 h-5 text-lav-700" />
                    </p>
                </div>
                <p class="text-center text-[11px] text-gray-500 pb-3 px-4">
                    NTIK - Tema visual terinspirasi dari dunia Hunger Games. Bukan produk resmi.
                </p>
            </footer>
        </div>
    </body>
</html>