<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CRISPBAR — Artisan Crispy Chicken & Spice House')</title>

    {{-- Custom SVG Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">

    {{-- Google Fonts: Archivo Black (Bold Poster Display) & Rubik (Body) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- RemixIcons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.min.css">

    {{-- Vite Tailwind CSS & JS --}}
    @vite(['src/css/app.css', 'src/js/app.js'])
</head>
<body class="bg-[#fff6e6] text-[#1b110d] font-sans antialiased selection:bg-[#d64527] selection:text-white overflow-x-hidden">
    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.mobile-nav')
    @include('partials.sidebars')

    {{-- Back to top --}}
    <button type="button"
            id="back-to-top"
            aria-label="Scroll to top"
            class="fixed bottom-20 lg:bottom-6 right-5 lg:right-6 z-40 inline-flex h-11 w-11 items-center justify-center rounded-full bg-[#1b110d] text-[#fff6e6] shadow-lg opacity-0 pointer-events-none translate-y-2 transition-all duration-300 hover:bg-[#d64527] hover:text-white cursor-pointer">
        <i class="ri-arrow-up-line text-lg"></i>
    </button>

    @stack('scripts')
</body>
</html>
