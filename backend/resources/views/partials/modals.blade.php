{{-- Project Detail Modal --}}
<div id="project-modal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-title"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6 bg-black/80 backdrop-blur-md">
    <div class="relative w-full max-w-2xl overflow-hidden rounded-2xl bg-neutral-950 border border-white/15 shadow-2xl">
        <button type="button"
                data-close-modal="project-modal"
                aria-label="Close project details"
                class="absolute top-4 right-4 z-10 inline-flex h-10 w-10 items-center justify-center rounded-full bg-black/65 text-white text-xl backdrop-blur-md hover:bg-white hover:text-black transition-colors cursor-pointer">
            <i class="ri-close-large-line"></i>
        </button>

        <div class="relative h-60 sm:h-72 w-full overflow-hidden">
            <img id="modal-image" src="" alt="" class="w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-transparent to-transparent"></div>
            <span id="modal-number" class="absolute bottom-4 left-6 text-xs font-semibold tracking-[0.2em] uppercase text-white/80"></span>
        </div>

        <div class="p-6 sm:p-8 pt-3">
            <p id="modal-subtitle" class="text-xs font-semibold uppercase tracking-widest text-white/55 mb-1"></p>
            <h2 id="modal-title" class="text-2xl sm:text-3xl font-bold text-white mb-4"></h2>
            <p id="modal-description" class="text-sm sm:text-base text-white/70 leading-relaxed mb-6"></p>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 border-t border-white/10 pt-5">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-white/45 mb-1">Location</p>
                    <p id="modal-location" class="text-xs sm:text-sm font-semibold text-white"></p>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-white/45 mb-1">Area</p>
                    <p id="modal-area" class="text-xs sm:text-sm font-semibold text-white"></p>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-white/45 mb-1">Year</p>
                    <p id="modal-year" class="text-xs sm:text-sm font-semibold text-white"></p>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-white/45 mb-1">Category</p>
                    <p id="modal-category" class="text-xs sm:text-sm font-semibold text-white"></p>
                </div>
            </div>
            <p id="modal-materials" class="mt-4 text-xs text-white/50"></p>
        </div>
    </div>
</div>

{{-- News Article Modal --}}
<div id="news-modal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="news-modal-title"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6 bg-black/80 backdrop-blur-md">
    <div class="relative w-full max-w-2xl overflow-hidden rounded-2xl bg-neutral-950 border border-white/15 shadow-2xl">
        <button type="button"
                data-close-modal="news-modal"
                aria-label="Close article"
                class="absolute top-4 right-4 z-10 inline-flex h-10 w-10 items-center justify-center rounded-full bg-black/65 text-white text-xl backdrop-blur-md hover:bg-white hover:text-black transition-colors cursor-pointer">
            <i class="ri-close-large-line"></i>
        </button>

        <div class="relative h-56 sm:h-64 w-full overflow-hidden">
            <img id="news-modal-image" src="" alt="" class="w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-t from-neutral-950 via-transparent to-transparent"></div>
        </div>

        <div class="p-6 sm:p-8 pt-3">
            <p id="news-modal-meta" class="text-xs font-semibold uppercase tracking-widest text-white/55 mb-2"></p>
            <h2 id="news-modal-title" class="text-2xl font-bold text-white leading-snug mb-4"></h2>
            <p id="news-modal-content" class="text-sm sm:text-base text-white/75 leading-relaxed"></p>
        </div>
    </div>
</div>

{{-- Store Editions Bag Drawer --}}
<div id="bag-backdrop" class="fixed inset-0 z-50 bg-black/65 opacity-0 pointer-events-none transition-opacity duration-300"></div>
<aside id="bag-drawer"
       aria-label="Studio Editions Bag"
       class="fixed top-0 right-0 z-50 h-full w-full max-w-md bg-neutral-950 border-l border-white/10 translate-x-full transition-transform duration-300 ease-out flex flex-col">
    <div class="flex items-center justify-between px-6 py-5 border-b border-white/10">
        <div>
            <h3 class="text-base font-bold text-white">Studio Bag</h3>
            <p class="text-xs text-white/50">Reserve editions &amp; monographs</p>
        </div>
        <button type="button"
                id="bag-close"
                aria-label="Close bag"
                class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/15 text-white hover:bg-white hover:text-black transition-colors cursor-pointer">
            <i class="ri-close-large-line"></i>
        </button>
    </div>

    <div id="bag-items" class="flex-1 overflow-y-auto px-6 py-5 space-y-4">
        <p class="text-sm text-white/50">Your studio bag is currently empty.</p>
    </div>

    <div class="border-t border-white/10 px-6 py-5 space-y-4 bg-black/40">
        <div class="flex items-center justify-between text-sm">
            <span class="text-white/65">Estimated Total</span>
            <span id="bag-total" class="text-lg font-bold text-white">$0</span>
        </div>

        <form id="bag-order-form" class="space-y-3">
            <input type="text"
                   id="bag-name"
                   required
                   placeholder="Your name"
                   class="w-full rounded-xl border border-white/15 bg-white/[0.04] px-3.5 py-2.5 text-sm text-white placeholder:text-white/35 focus:border-white focus:outline-none">
            <input type="email"
                   id="bag-email"
                   required
                   placeholder="Your email for reservation invoice"
                   class="w-full rounded-xl border border-white/15 bg-white/[0.04] px-3.5 py-2.5 text-sm text-white placeholder:text-white/35 focus:border-white focus:outline-none">
            <div id="bag-feedback" class="hidden rounded-xl px-3.5 py-2.5 text-xs"></div>
            <button type="submit"
                    id="bag-submit"
                    class="w-full rounded-full bg-white py-3 text-sm font-semibold text-black hover:bg-white/90 transition-colors cursor-pointer">
                Request Edition Reservation
            </button>
        </form>
    </div>
</aside>
