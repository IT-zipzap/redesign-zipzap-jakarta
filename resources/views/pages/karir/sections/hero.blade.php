<section class="hero-standard relative w-full overflow-hidden bg-white pt-24 pb-10 sm:pt-28 sm:pb-14 lg:min-h-[88vh] lg:flex lg:items-center">

    <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            {{-- ===== LEFT: Copy ===== --}}
            <div class="flex flex-col">

                {{-- Badge --}}
                <span class="inline-flex items-center gap-2 self-start rounded-full bg-brand-lightRed border border-red-200/80 px-4 py-1.5 text-xs font-extrabold uppercase tracking-[0.16em] text-brand-red shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                    KARIR DI ZIPZAP GARMENT
                </span>

                {{-- Headline --}}
                <h1 class="mt-5 text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-[1.12] tracking-tight text-[#0a0a0a]">
                    Lowongan Pekerjaan di ZIPZAP untuk <span class="text-[#b91c1c]">Berkembang dan Berinovasi</span>
                </h1>

                {{-- Sub --}}
                <p class="mt-5 max-w-md text-sm sm:text-base leading-relaxed text-gray-500">
                    Bergabunglah bersama tim ZIPZAP dan kembangkan potensi terbaikmu di industri garmen yang dinamis, kreatif, dan penuh peluang.
                </p>

                {{-- CTAs --}}
                <div class="mt-7 flex flex-wrap items-center gap-4">
                    <a href="#openings"
                        class="inline-flex items-center justify-center gap-2 rounded-full bg-[#b91c1c] px-6 py-3.5 text-xs font-extrabold uppercase tracking-wider text-white shadow-md hover:bg-[#0a0a0a] transition-colors">
                        <span>Lihat Lowongan</span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                    <a href="https://www.youtube.com/watch?v=WuunJGiQucE&t=20s" target="_blank" rel="noopener noreferrer"
                        class="group inline-flex items-center gap-3 text-sm font-bold text-[#0a0a0a] hover:text-[#b91c1c] transition-colors">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full border border-gray-300 bg-white text-[#b91c1c] shadow-sm group-hover:border-[#b91c1c] transition-colors">
                            <i class="fa-solid fa-play pl-0.5 text-xs"></i>
                        </span>
                        Lihat Culture Kami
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
                        <img src="{{ asset('assets/images/karir/hero-karir2.webp') }}"
                             alt="Tim Zipzap Utama"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>
                </div>

                {{-- 3 Small photos kanan (miring positif) --}}
                <div class="absolute right-0 top-0 w-[35%] h-full z-20 flex flex-col gap-2.5"
                     style="transform: rotate(2deg); transform-origin: top right;">

                    {{-- Small 1 --}}
                    <div class="flex-1 rounded-xl overflow-hidden shadow-lg ring-2 ring-white group">
                        <img src="{{ asset('assets/images/karir/career-culture.webp') }}"
                             alt="Budaya Zipzap"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>

                    {{-- Small 2 --}}
                    <div class="flex-1 rounded-xl overflow-hidden shadow-lg ring-2 ring-white group">
                        <img src="{{ asset('assets/images/karir/growth-career.webp') }}"
                             alt="Karir Zipzap"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>

                    {{-- Small 3 --}}
                    <div class="flex-1 rounded-xl overflow-hidden shadow-lg ring-2 ring-white group">
                        <img src="{{ asset('assets/images/karir/growth-self.webp') }}"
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
