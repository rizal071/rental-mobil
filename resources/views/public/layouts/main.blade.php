<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DriveNest — Rental Mobil Premium')</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('Favicon.ico') }}">

    <!-- Google Fonts Premium: Outfit (Judul) & Inter (Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800;900&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <style>
        body {
            font-family: 'Inter', sans-serif;
            letter-spacing: -0.01em;
        }

        .font-heading {
            font-family: 'Outfit', sans-serif;
            letter-spacing: -0.03em;
        }
    </style>
</head>

<body class="bg-[#F8FAFC] text-slate-800 antialiased selection:bg-blue-600 selection:text-white">

    @include('public.layouts.partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('public.layouts.partials.footer')

    @stack('scripts')

</body>

</html>
