<footer class="border-t border-[#d6b48c]/15 arch-surface-wood text-white/70 pb-20 lg:pb-0">
    <div class="max-w-[1480px] mx-auto px-6 sm:px-10 lg:px-14 py-16">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-white/10">
            <div class="md:col-span-5">
                <a href="#home" class="inline-flex items-center gap-x-2.5 text-white font-display font-bold text-lg tracking-[0.2em] uppercase mb-4">
                    <svg class="h-5 w-5 text-[#d6b48c]" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                        <path d="M4 23L14 4L24 23" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M8.5 18H19.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <span>ARVÉA</span>
                </a>
                <p class="text-sm leading-relaxed text-white/55 max-w-sm">
                    An international architectural practice dedicated to quiet geometry, honest natural materials, and enduring dialogue with landscape.
                </p>
            </div>

            <div class="md:col-span-3">
                <h4 class="text-xs font-semibold uppercase tracking-[0.2em] text-white/90 mb-4">Navigation</h4>
                <ul class="space-y-2.5 text-sm">
                    @foreach ($navLinks as $link)
                        <li>
                            <a href="{{ $link['href'] }}" class="hover:text-white transition-colors">{{ $link['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="md:col-span-4">
                <h4 class="text-xs font-semibold uppercase tracking-[0.2em] text-white/90 mb-4">Studios</h4>
                <ul class="space-y-2.5 text-sm text-white/55">
                    <li>Jl. Jenderal Soedirman, Purwokerto</li>
                    <li>Banyumas, Jawa Tengah, Indonesia</li>
                    <li>studio@arvea-atelier.com</li>
                </ul>
                <div class="flex items-center gap-x-4 mt-5">
                    @foreach ($socialLinks as $social)
                        <a href="{{ $social['url'] }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           aria-label="{{ $social['name'] }}"
                           class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/15 text-white/75 hover:border-white hover:text-white transition-colors">
                            <i class="{{ $social['icon'] }}"></i>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/45">
            <p>&copy; {{ date('Y') }} ARVÉA Studio. All rights reserved.</p>
            <span data-admin-trigger class="text-[11px] font-medium tracking-[0.28em] text-white/30 hover:text-white/65 transition-colors select-none cursor-default">nbL</span>
        </div>
    </div>
</footer>
