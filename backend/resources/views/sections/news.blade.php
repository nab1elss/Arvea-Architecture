<section id="news" class="scroll-mt-20 py-24 lg:py-28 border-t border-[#d6b48c]/15 arch-surface-wood">
    <div class="max-w-[1480px] mx-auto px-6 sm:px-10 lg:px-14">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12 reveal-item">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#d6b48c]/75 mb-3">Journal &amp; Press</p>
                <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">Latest Architecture News</h2>
            </div>
            <p class="text-sm text-white/55 max-w-md">
                Essays on materiality, passive climate strategy, and recent recognitions from our studio.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">
            @foreach ($news as $article)
                <article class="reveal-item group rounded-2xl overflow-hidden border border-[#d6b48c]/15 bg-[#15110e]/85 hover:border-[#d6b48c]/35 transition-all duration-300 flex flex-col">
                    <div class="relative aspect-[16/10] overflow-hidden bg-neutral-900">
                        <img src="{{ asset($article['image']) }}"
                             alt="{{ $article['title'] }}"
                             loading="lazy"
                             class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105">
                    </div>

                    <div class="p-6 flex flex-col flex-1">
                        <div class="flex items-center gap-x-3 text-xs text-white/50 mb-3">
                            <span class="font-semibold uppercase tracking-wider text-white/80">{{ $article['category'] }}</span>
                            <span>&middot;</span>
                            <span>{{ $article['date'] }}</span>
                        </div>

                        <h3 class="text-lg font-bold text-white leading-snug mb-3">
                            {{ $article['title'] }}
                        </h3>

                        <p class="text-sm text-white/60 leading-relaxed mb-6 flex-1">
                            {{ $article['excerpt'] }}
                        </p>

                        <div class="flex items-center justify-between pt-4 border-t border-white/10">
                            <span class="text-xs text-white/45">{{ $article['read_time'] }}</span>
                            <button type="button"
                                    data-news-id="{{ $article['id'] }}"
                                    class="inline-flex items-center gap-x-1.5 text-xs font-semibold uppercase tracking-wider text-white hover:opacity-80 transition-opacity cursor-pointer">
                                <span>Read Essay</span>
                                <i class="ri-arrow-right-s-line text-base"></i>
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
