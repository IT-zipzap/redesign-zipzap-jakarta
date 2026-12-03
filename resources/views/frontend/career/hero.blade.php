<section class="hero-standard relative overflow-hidden bg-white pt-24 pb-10 sm:pt-28 sm:pb-14 lg:pt-32 lg:pb-16">

    {{-- Subtle BG gradient blobs --}}
    <div class="pointer-events-none absolute -top-28 -left-28 h-72 w-72 rounded-full bg-red-100/50 blur-3xl"></div>
    <div class="pointer-events-none absolute bottom-0 right-0 h-64 w-64 rounded-full bg-rose-50/60 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            {{-- ===== LEFT: Copy ===== --}}
            <div class="flex flex-col">

                {{-- Badge --}}
                <span class="inline-flex items-center gap-2 self-start rounded-full bg-emerald-50 border border-emerald-200 px-4 py-1.5 text-[11px] sm:text-xs font-extrabold uppercase tracking-wider text-emerald-700">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    PELUANG KARIR ZIPZAP
                </span>

                {{-- Headline --}}
                <h1 class="mt-5 text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-[1.12] tracking-tight text-[#0a0a0a]">
                    Lowongan Pekerjaan di ZIPZAP<br>
                    untuk <span class="text-[#b91c1c] italic">Berkembang dan Berinovasi</span>
                </h1>

                {{-- Sub --}}
                <p class="mt-5 max-w-md text-sm sm:text-base leading-relaxed text-gray-500">
                    Temukan peluang karir dan lowongan pekerjaan di ZIPZAP. Bergabunglah dengan tim yang kolaboratif, kembangkan potensimu, dan tumbuh bersama lingkungan kerja yang mendukung.
                </p>

                {{-- CTAs --}}
                <div class="mt-7 flex flex-wrap items-center gap-4">
                    <a href="#openings"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#b91c1c] px-6 py-3.5 text-xs font-extrabold uppercase tracking-wider text-white shadow-md hover:bg-[#0a0a0a] transition-colors">
                        Lihat Lowongan
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                    <a href="https://www.tiktok.com/@zipzapcloth" target="_blank" rel="noopener noreferrer"
                        class="group inline-flex items-center gap-3 text-sm font-bold text-[#0a0a0a] hover:text-[#b91c1c] transition-colors">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full border border-gray-300 bg-white text-[#b91c1c] shadow-sm group-hover:border-[#b91c1c] transition-colors">
                            <i class="fa-solid fa-play pl-0.5 text-xs"></i>
                        </span>
                        Tonton Video Tim
                    </a>
                </div>
            </div>

            {{-- ===== RIGHT: Photo Collage (tilted card effect) ===== --}}
            <div class="relative h-[320px] sm:h-[400px] lg:h-[460px]">

                {{-- Label ZIPZAP FIGHTER TEAM --}}
                <div class="absolute top-3 right-2 z-30">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 backdrop-blur-sm px-3 py-1.5 text-[10px] sm:text-[11px] font-extrabold uppercase tracking-widest text-[#b91c1c] shadow-md ring-1 ring-red-100">
                        <i class="fa-solid fa-star text-[8px]"></i>
                        Zipzap Fighter Team
                    </span>
                </div>

                {{-- Main large photo (kiri, sedikit miring negatif) --}}
                <div class="absolute left-0 top-4 w-[62%] h-[90%] z-10"
                     style="transform: rotate(-2deg); transform-origin: bottom left;">
                    <div class="w-full h-full rounded-2xl overflow-hidden shadow-xl ring-4 ring-white group">
                        <img src="{{ asset('storage/site-assets/hero-karir2.jpeg') }}"
                             alt="Tim Zipzap Utama"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>
                </div>

                {{-- 3 Small photos kanan (miring positif) --}}
                <div class="absolute right-0 top-0 w-[35%] h-full z-20 flex flex-col gap-2.5"
                     style="transform: rotate(2deg); transform-origin: top right;">

                    {{-- Small 1 --}}
                    <div class="flex-1 rounded-xl overflow-hidden shadow-lg ring-2 ring-white group">
                        <img src="{{ asset('storage/site-assets/career_culture.webp') }}"
                             alt="Budaya Zipzap"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>

                    {{-- Small 2 --}}
                    <div class="flex-1 rounded-xl overflow-hidden shadow-lg ring-2 ring-white group">
                        <img src="{{ asset('storage/site-assets/growth-career.jpeg') }}"
                             alt="Karir Zipzap"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>

                    {{-- Small 3 --}}
                    <div class="flex-1 rounded-xl overflow-hidden shadow-lg ring-2 ring-white group">
                        <img src="{{ asset('storage/site-assets/growth-self.jpeg') }}"
                             alt="Tim Zipzap"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>
                </div>

                {{-- Red decorative accent background --}}
                <div class="absolute -bottom-2 -right-4 w-32 h-32 rounded-full bg-red-100/60 blur-2xl pointer-events-none z-0"></div>
                <div class="absolute top-0 right-0 w-24 h-24 rounded-full bg-red-50/80 blur-2xl pointer-events-none z-0"></div>
            </div>
        </div>

        {{-- Scroll down --}}
        <div class="mt-10 flex flex-col items-center gap-1 text-[11px] font-semibold uppercase tracking-wider text-gray-400">
            Scroll ke bawah
            <i class="fa-solid fa-chevron-down animate-bounce text-xs text-[#b91c1c]"></i>
        </div>
    </div>
</section>
