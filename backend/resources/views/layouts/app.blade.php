<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ARVÉA — Contemporary Architecture Studio')</title>

    {{-- Custom SVG Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/favicon.svg') }}">

    {{-- Google Fonts: Syne (Display) & DM Sans (Body) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">

    {{-- RemixIcons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.min.css">

    {{-- Swiper CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">

    {{-- Vite Tailwind CSS & JS (compiled from ../frontend) --}}
    @vite(['src/css/app.css', 'src/js/app.js'])
</head>
<body class="bg-[#0e0c0a] text-white font-sans antialiased selection:bg-[#d6b48c] selection:text-black overflow-x-hidden">
    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.mobile-nav')

    {{-- Back to top button --}}
    <button type="button"
            id="back-to-top"
            aria-label="Scroll to top"
            class="fixed bottom-20 lg:bottom-6 right-5 lg:right-6 z-40 inline-flex h-11 w-11 items-center justify-center rounded-full border border-[#d6b48c]/30 bg-black/80 text-white backdrop-blur-md opacity-0 pointer-events-none translate-y-2 transition-all duration-300 hover:bg-white hover:text-black cursor-pointer">
        <i class="ri-arrow-up-line text-lg"></i>
    </button>

    {{-- Swiper JS --}}
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
