<section id="home" class="relative w-full h-screen min-h-[640px] overflow-hidden bg-black">
    {{-- Fullscreen Swiper Parallax Slider --}}
    <div class="home-swiper swiper w-full h-full">
        <div class="swiper-wrapper">
            @foreach ($heroProjects as $project)
                <article class="swiper-slide relative w-full h-full overflow-hidden">
                    {{-- Background Render with Gentle Parallax --}}
                    <img src="{{ asset($project['image']) }}"
                         alt="{{ $project['title'] }}"
                         class="absolute inset-0 w-full h-full object-cover object-center select-none"
                         data-swiper-parallax="-18%">

                    {{-- Refined Gradients for Crisp Readability --}}
                    <div class="absolute inset-0 bg-gradient-to-r from-black/55 via-black/20 to-black/25 pointer-events-none"></div>
                    <div class="absolute inset-x-0 top-0 h-32 bg-gradient-to-b from-black/50 to-transparent pointer-events-none"></div>
                    <div class="absolute inset-x-0 bottom-0 h-44 bg-gradient-to-t from-[#110e0b] via-black/45 to-transparent pointer-events-none"></div>

                    {{-- Hero Content --}}
                    <div class="relative z-10 max-w-[1480px] mx-auto px-6 sm:px-10 lg:px-14 h-full flex flex-col justify-center">
                        <div class="max-w-2xl pt-8">
                            <p class="text-xs sm:text-sm lg:text-base font-semibold uppercase tracking-[0.22em] text-white/85 mb-3"
                               data-swiper-parallax="-160">
                                {{ $project['subtitle'] }} &mdash; {{ $project['location'] }}
                            </p>

                            <h1 class="text-[2.15rem] sm:text-[3.1rem] lg:text-[4.25rem] font-bold leading-[1.1] text-white mb-7 lg:mb-9 drop-shadow-[0_2px_14px_rgba(0,0,0,0.4)]"
                                data-swiper-parallax="-240">
                                @foreach ($project['title_lines'] as $line)
                                    {{ $line }}@if (! $loop->last)<br>@endif
                                @endforeach
                            </h1>

                            <div class="flex flex-wrap items-center gap-6" data-swiper-parallax="-320">
                                <button type="button"
                                        data-project-slug="{{ $project['slug'] }}"
                                        class="inline-flex items-center gap-x-2 text-white font-semibold text-sm lg:text-base tracking-wide group cursor-pointer hover:opacity-90 transition-opacity">
                                    <span>See Project</span>
                                    <i class="ri-arrow-right-s-line text-xl transition-transform duration-300 group-hover:translate-x-1.5"></i>
                                </button>

                                <a href="#projects"
                                   class="inline-flex items-center gap-x-2 rounded-full border border-white/25 bg-white/10 px-5 py-2.5 text-xs lg:text-sm font-medium text-white backdrop-blur-sm hover:bg-white hover:text-black transition-colors">
                                    <span>Explore Portfolio</span>
                                    <i class="ri-arrow-down-line"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    {{-- Overlay Controls (Original Studio Composition: Horizontal Socials Bottom-Left, Counter + Arrows Bottom-Right) --}}
    <div class="pointer-events-none absolute inset-0 z-20 max-w-[1480px] mx-auto px-6 sm:px-10 lg:px-14">
        {{-- Bottom-Left Horizontal Social Rail --}}
        <div class="pointer-events-auto absolute bottom-20 lg:bottom-12 left-6 sm:left-10 lg:left-14 flex items-center gap-x-4">
            @foreach ($socialLinks as $social)
                <a href="{{ $social['url'] }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="{{ $social['name'] }}"
                   class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/20 bg-black/25 backdrop-blur-sm text-white/85 text-base hover:border-[#d6b48c] hover:text-white transition-all">
                    <i class="{{ $social['icon'] }}"></i>
                </a>
            @endforeach
        </div>

        {{-- Bottom-Center Subtle Scroll Indicator --}}
        <a href="#projects"
           aria-label="Scroll to projects"
           class="pointer-events-auto hidden md:inline-flex items-center gap-x-2 absolute bottom-12 left-1/2 -translate-x-1/2 text-[11px] font-medium uppercase tracking-[0.25em] text-white/65 hover:text-white transition-colors">
            <span>Scroll</span>
            <i class="ri-arrow-down-line text-sm"></i>
        </a>

        {{-- Bottom-Right Stacked Counter (01/04) + Navigation Arrows --}}
        <div class="pointer-events-auto absolute bottom-20 lg:bottom-12 right-6 sm:right-10 lg:right-14 flex flex-col items-end gap-y-3">
            <div class="home-pagination text-white select-none"></div>
            <div class="flex items-center gap-x-3">
                <button type="button"
                        class="home-button-prev inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/25 bg-black/30 backdrop-blur-sm text-white text-xl cursor-pointer hover:border-[#d6b48c] hover:bg-white/10 transition-all focus:outline-none focus-visible:ring-1 focus-visible:ring-[#e6c9a2]/70"
                        aria-label="Previous project">
                    <i class="ri-arrow-left-s-line"></i>
                </button>
                <button type="button"
                        class="home-button-next inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/25 bg-black/30 backdrop-blur-sm text-white text-xl cursor-pointer hover:border-[#d6b48c] hover:bg-white/10 transition-all focus:outline-none focus-visible:ring-1 focus-visible:ring-[#e6c9a2]/70"
                        aria-label="Next project">
                    <i class="ri-arrow-right-s-line"></i>
                </button>
            </div>
        </div>
    </div>
</section>

{{-- Studio Philosophy & Metrics Strip --}}
<section class="border-b border-[#d6b48c]/15 arch-surface-wood">
    <div class="max-w-[1480px] mx-auto px-6 sm:px-10 lg:px-14 py-16 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-end reveal-item">
            <div class="lg:col-span-6">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#d6b48c]/75 mb-3">Studio Philosophy</p>
                <h2 class="text-2xl sm:text-3xl font-semibold leading-snug text-white">
                    Quiet structures shaped by natural light, honest craft, and the topography around them.
                </h2>
            </div>
            <div class="lg:col-span-6 grid grid-cols-2 sm:grid-cols-4 gap-6 lg:gap-8">
                @foreach ($studioStats as $stat)
                    <div class="border-l border-[#d6b48c]/25 pl-4">
                        <p class="text-2xl sm:text-3xl font-bold text-white">{{ $stat['value'] }}</p>
                        <p class="text-xs text-white/55 mt-1">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
