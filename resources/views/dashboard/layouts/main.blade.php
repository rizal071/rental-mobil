<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard — Rental Acropolis')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('Favicon.ico') }}">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-white text-slate-800 antialiased h-screen overflow-hidden flex">

    <!-- Sidebar (hanya tampil di desktop; di HP diganti bottom bar) -->
    @include('dashboard.layouts.partials.sidebar')

    <!-- Area kanan: header tetap di atas, konten bisa di-scroll -->
    <div class="flex-1 flex flex-col min-w-0 h-screen">

        @include('dashboard.layouts.partials.header')

        <main class="flex-1 overflow-y-auto bg-white p-4 sm:p-6 pb-24 md:pb-6">
            @yield('content')
        </main>
    </div>

    <!-- Bottom Navigation Bar (khusus HP) -->
    @php
        $mobileMenu = [
            [
                'Home',
                route('dashboard'),
                request()->routeIs('dashboard'),
                'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z',
            ],
            [
                'Penyewa',
                route('penyewa.index'),
                request()->routeIs('penyewa.*'),
                'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
            ],
            [
                'SPK',
                route('spk.index'),
                request()->routeIs('spk.*'),
                'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
            ],
            [
                'Armada',
                route('mobil.index'),
                request()->routeIs('mobil.*'),
                'M5 17h14M3 13l2-6h14l2 6v4H3zM7 17v2M17 17v2',
            ],
            [
                'Berita',
                route('admin.berita.index'),
                request()->routeIs('admin.berita.*'),
                'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z',
            ],
        ];
    @endphp

    <nav
        class="fixed bottom-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md border-t border-slate-200 px-1 py-1.5 flex justify-around items-center md:hidden">
        @foreach ($mobileMenu as [$label, $href, $active, $icon])
            <a href="{{ $href }}"
                class="flex flex-col items-center gap-1 py-1 px-2 rounded-lg {{ $active ? 'text-red-600 font-bold' : 'text-slate-400 hover:text-slate-600 font-medium' }}">
                <svg class="w-5 h-5 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
                </svg>
                <span class="text-[10px] tracking-tight">{{ $label }}</span>
            </a>
        @endforeach
    </nav>

    @stack('scripts')
</body>

</html>
