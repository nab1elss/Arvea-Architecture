<section id="store" class="scroll-mt-20 py-24 lg:py-28 border-t border-[#d6b48c]/15 arch-surface-blueprint">
    <div class="max-w-[1480px] mx-auto px-6 sm:px-10 lg:px-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12 reveal-item">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#d6b48c]/75 mb-3">Studio Editions</p>
                <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">Architectural Store</h2>
            </div>
            <p class="text-sm text-white/55 max-w-md">
                Monographs, tactile material palettes, and numbered architectural objects crafted by our studio.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($storeItems as $item)
                <article class="reveal-item group rounded-2xl overflow-hidden border border-[#d6b48c]/15 bg-[#120f0c]/85 hover:border-[#d6b48c]/35 transition-all duration-300 flex flex-col">
                    <div class="relative aspect-[4/3] overflow-hidden bg-neutral-900">
                        <img src="{{ asset($item['image']) }}"
                             alt="{{ $item['name'] }}"
                             loading="lazy"
                             class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105">
                        <span class="absolute top-3.5 left-3.5 rounded-full bg-black/65 backdrop-blur-md border border-white/15 px-3 py-1 text-[10px] font-semibold uppercase tracking-wider text-white/90">
                            {{ $item['tag'] }}
                        </span>
                    </div>

                    <div class="p-5 flex flex-col flex-1">
                        <p class="text-[11px] text-white/45 mb-1.5">{{ $item['edition'] }}</p>
                        <h3 class="text-base font-bold text-white leading-snug mb-2">{{ $item['name'] }}</h3>
                        <p class="text-xs text-white/60 leading-relaxed mb-5 flex-1">
                            {{ $item['description'] }}
                        </p>

                        <div class="flex items-center justify-between pt-4 border-t border-white/10">
                            <span class="text-base font-bold text-white">${{ number_format($item['price'], 0) }}</span>
                            <button type="button"
                                    data-add-to-bag="{{ $item['id'] }}"
                                    class="inline-flex items-center gap-x-1.5 rounded-full bg-white px-3.5 py-2 text-xs font-semibold text-black hover:bg-white/85 transition-colors cursor-pointer">
                                <i class="ri-add-line"></i>
                                <span>Add to Bag</span>
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
