<header id="header" class="fixed top-0 left-0 w-full z-50 bg-transparent transition-all duration-300">
    <nav class="max-w-[1480px] mx-auto px-6 sm:px-10 lg:px-14 h-16 lg:h-20 flex items-center justify-between">
        {{-- Original Architectural Brand Logo: ARVÉA --}}
        <a href="#home" data-admin-trigger class="inline-flex items-center gap-x-2.5 text-white font-display font-bold text-base lg:text-lg tracking-[0.2em] uppercase hover:opacity-85 transition-opacity">
            <svg class="h-6 w-6 text-[#d6b48c]" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                <path d="M4 23L14 4L24 23" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M8.5 18H19.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span>ARVÉA</span>
        </a>

        {{-- Desktop Navigation --}}
        <ul class="hidden lg:flex items-center gap-x-10">
            @foreach ($navLinks as $link)
                <li>
                    <a href="{{ $link['href'] }}"
                       data-nav-section="{{ $link['section'] }}"
                       class="nav-link relative py-1 text-white/80 font-medium text-[0.938rem] tracking-wide hover:text-white transition-colors">
                        {{ $link['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- Right Actions (Edition Bag + Mobile Toggle) --}}
        <div class="flex items-center gap-x-4">
            <button type="button"
                    id="bag-toggle"
                    aria-label="Open editions bag"
                    class="relative inline-flex items-center gap-x-2 rounded-full border border-white/20 bg-white/5 px-3.5 py-1.5 text-xs font-semibold tracking-wide text-white hover:bg-white hover:text-black transition-colors cursor-pointer">
                <i class="ri-shopping-bag-3-line text-base"></i>
                <span class="hidden sm:inline">Bag</span>
                <span id="bag-count" class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-white text-black px-1 text-[11px] font-bold">0</span>
            </button>

            <button type="button"
                    id="nav-toggle"
                    aria-label="Open menu"
                    aria-expanded="false"
                    aria-controls="nav-menu"
                    class="lg:hidden inline-flex items-center justify-center text-white text-2xl cursor-pointer hover:opacity-80 transition-opacity">
                <i class="ri-menu-line"></i>
            </button>
        </div>
    </nav>

    {{-- Mobile Backdrop --}}
    <div id="nav-backdrop"
         class="lg:hidden fixed inset-0 bg-black/60 opacity-0 pointer-events-none transition-opacity duration-300 z-40">
    </div>

    {{-- Mobile Drawer --}}
    <div id="nav-menu"
         class="lg:hidden fixed top-0 right-0 w-[80%] max-w-xs h-full bg-neutral-950/95 backdrop-blur-xl px-8 pt-24 pb-10 translate-x-full transition-transform duration-300 ease-out z-50 border-l border-white/10">
        <ul class="flex flex-col gap-y-7">
            @foreach ($navLinks as $link)
                <li>
                    <a href="{{ $link['href'] }}"
                       class="nav-mobile-link block text-white/85 font-semibold text-lg tracking-wide hover:text-white hover:translate-x-1 transition-all">
                        {{ $link['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>

        <button type="button"
                id="nav-close"
                aria-label="Close menu"
                class="absolute top-5 right-6 inline-flex items-center justify-center text-white text-2xl cursor-pointer hover:opacity-80 transition-opacity">
            <i class="ri-close-large-line"></i>
        </button>
    </div>
</header>
