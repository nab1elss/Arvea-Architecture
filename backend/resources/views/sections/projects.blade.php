<section id="projects" class="scroll-mt-20 py-24 lg:py-28 arch-surface-blueprint">
    <div class="max-w-[1480px] mx-auto px-6 sm:px-10 lg:px-14">
        {{-- Section Header & Filter --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 reveal-item">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#d6b48c]/75 mb-3">Selected Works</p>
                <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">Architectural Projects</h2>
            </div>

            <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter projects by category">
                @foreach (['All', 'Residential', 'Retreat', 'Pavilion'] as $category)
                    <button type="button"
                            data-filter-category="{{ $category }}"
                            class="project-filter-btn rounded-full px-4 py-2 text-xs font-semibold tracking-wide transition-colors cursor-pointer {{ $loop->first ? 'bg-white text-black' : 'border border-white/15 text-white/70 hover:border-white/40 hover:text-white' }}">
                        {{ $category }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Projects Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach ($projects as $project)
                <article data-project-card
                         data-category="{{ $project['category'] }}"
                         class="reveal-item group rounded-2xl overflow-hidden border border-[#d6b48c]/15 bg-[#120f0c]/85 hover:border-[#d6b48c]/35 transition-all duration-300 flex flex-col">
                    <div class="relative aspect-[16/11] overflow-hidden bg-neutral-900">
                        <img src="{{ asset($project['image']) }}"
                             alt="{{ $project['title'] }}"
                             loading="lazy"
                             class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-transparent to-transparent"></div>
                        <span class="absolute top-4 left-4 rounded-full bg-black/60 backdrop-blur-md border border-white/15 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-white/90">
                            {{ $project['category'] }}
                        </span>
                        <span class="absolute bottom-4 right-4 text-xs font-semibold tracking-widest text-white/80">
                            {{ $project['id'] }}
                        </span>
                    </div>

                    <div class="p-6 flex flex-col flex-1">
                        <p class="text-xs text-white/50 mb-1.5">{{ $project['location'] }} &middot; {{ $project['year'] }}</p>
                        <h3 class="text-lg font-bold text-white mb-2.5 group-hover:text-white/90 transition-colors">
                            {{ $project['title'] }}
                        </h3>
                        <p class="text-sm text-white/60 leading-relaxed mb-6 line-clamp-2 flex-1">
                            {{ $project['description'] }}
                        </p>

                        <div class="flex items-center justify-between pt-4 border-t border-white/10">
                            <span class="text-xs text-white/50">{{ $project['area'] }}</span>
                            <button type="button"
                                    data-project-slug="{{ $project['slug'] }}"
                                    class="inline-flex items-center gap-x-1.5 text-xs font-semibold uppercase tracking-wider text-white hover:opacity-80 transition-opacity cursor-pointer">
                                <span>View Details</span>
                                <i class="ri-arrow-right-up-line text-sm"></i>
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
