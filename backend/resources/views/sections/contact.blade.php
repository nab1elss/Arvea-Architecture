<section id="contact" class="scroll-mt-20 py-24 lg:py-28 border-t border-[#d6b48c]/15 arch-surface-wood">
    <div class="max-w-[1480px] mx-auto px-6 sm:px-10 lg:px-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            {{-- Left Info --}}
            <div class="lg:col-span-5 reveal-item">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#d6b48c]/75 mb-3">Start a Conversation</p>
                <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight mb-5">
                    Let&rsquo;s Shape Your Next Space
                </h2>
                <p class="text-sm sm:text-base text-white/60 leading-relaxed mb-8">
                    Whether you are commissioning a private residence, boutique retreat, or cultural pavilion, our architects collaborate closely from site study to final handover.
                </p>

                <div class="space-y-5 border-t border-white/10 pt-7 text-sm">
                    <div class="flex items-start gap-x-4">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/15 text-white/80">
                            <i class="ri-map-pin-2-line"></i>
                        </span>
                        <div>
                            <p class="font-semibold text-white">Studio Office</p>
                            <p class="text-white/55">Purwokerto, Banyumas, Jawa Tengah</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-x-4">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/15 text-white/80">
                            <i class="ri-mail-line"></i>
                        </span>
                        <div>
                            <p class="font-semibold text-white">Direct Email</p>
                            <p class="text-white/55">studio@arvea-atelier.com</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-x-4">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/15 text-white/80">
                            <i class="ri-time-line"></i>
                        </span>
                        <div>
                            <p class="font-semibold text-white">Consultation Hours</p>
                            <p class="text-white/55">Mon &ndash; Fri, 09:00 &ndash; 17:00 WIB</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Consultation Form (Connected to Laravel Backend) --}}
            <div class="lg:col-span-7 reveal-item">
                <form id="contact-form"
                      action="{{ route('inquiries.store') }}"
                      method="POST"
                      class="rounded-2xl border border-[#d6b48c]/15 bg-[#15110e]/90 p-6 sm:p-8 space-y-5">
                    @csrf
                    <input type="hidden" name="type" value="consultation">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="contact-name" class="block text-xs font-semibold uppercase tracking-wider text-white/70 mb-2">
                                Full Name
                            </label>
                            <input id="contact-name"
                                   name="name"
                                   type="text"
                                   required
                                   placeholder="Elena Lindqvist"
                                   class="w-full rounded-xl border border-white/15 bg-white/[0.03] px-4 py-3 text-sm text-white placeholder:text-white/30 focus:border-white focus:outline-none transition-colors">
                        </div>

                        <div>
                            <label for="contact-email" class="block text-xs font-semibold uppercase tracking-wider text-white/70 mb-2">
                                Email Address
                            </label>
                            <input id="contact-email"
                                   name="email"
                                   type="email"
                                   required
                                   placeholder="elena@example.com"
                                   class="w-full rounded-xl border border-white/15 bg-white/[0.03] px-4 py-3 text-sm text-white placeholder:text-white/30 focus:border-white focus:outline-none transition-colors">
                        </div>
                    </div>

                    <div>
                        <label for="contact-subject" class="block text-xs font-semibold uppercase tracking-wider text-white/70 mb-2">
                            Project Type
                        </label>
                        <select id="contact-subject"
                                name="subject"
                                class="w-full rounded-xl border border-white/15 bg-[#121216] px-4 py-3 text-sm text-white focus:border-white focus:outline-none transition-colors">
                            <option value="Private Residence">Private Residence</option>
                            <option value="Boutique Retreat / Hospitality">Boutique Retreat / Hospitality</option>
                            <option value="Interior Architecture">Interior Architecture</option>
                            <option value="Press & General Inquiry">Press &amp; General Inquiry</option>
                        </select>
                    </div>

                    <div>
                        <label for="contact-message" class="block text-xs font-semibold uppercase tracking-wider text-white/70 mb-2">
                            Project Brief
                        </label>
                        <textarea id="contact-message"
                                  name="message"
                                  rows="4"
                                  required
                                  placeholder="Tell us about your site location, timeline, and architectural vision..."
                                  class="w-full rounded-xl border border-white/15 bg-white/[0.03] px-4 py-3 text-sm text-white placeholder:text-white/30 focus:border-white focus:outline-none transition-colors resize-none"></textarea>
                    </div>

                    <div id="contact-feedback" class="hidden rounded-xl px-4 py-3 text-sm"></div>

                    <button type="submit"
                            id="contact-submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-x-2 rounded-full bg-white px-7 py-3.5 text-sm font-semibold text-black hover:bg-white/90 transition-colors cursor-pointer">
                        <span>Send Studio Inquiry</span>
                        <i class="ri-arrow-right-line"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
