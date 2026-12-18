<section class="hero-standard relative w-full overflow-hidden pt-20 pb-6 sm:pt-24 lg:pt-24 lg:pb-8"
         style="background: linear-gradient(135deg, #ffffff 0%, #f8fafc 65%, #fef2f2 100%);">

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
                <h1 class="mt-5 font-extrabold tracking-tight text-[#0a0a0a]"
                    style="font-size: clamp(2.15rem, 4.2vw, 4.1rem); line-height: 1.12;">
                    Bangun Karir.<br>
                    <span class="text-[#b91c1c]">Tumbuh Bersama ZIPZAP.</span>
                </h1>

                {{-- Sub --}}
                <p class="mt-5 text-gray-600"
                   style="font-size: clamp(0.95rem, 1.1vw, 1.125rem); line-height: 1.6; max-width: 620px;">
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
                        Kenali Kami
                    </a>
                </div>
            </div>

            {{-- ===== RIGHT: Photo Collage (tilted card effect) ===== --}}
            <div class="relative h-[320px] sm:h-[400px] lg:h-[460px]">

            <div class="relative flex items-end justify-center pt-6 lg:pt-0">
                {{-- Geometric red & soft-pink SVG shapes + dot grid behind models --}}
                <svg viewBox="0 0 600 460" fill="none" xmlns="http://www.w3.org/2000/svg"
                     aria-hidden="true"
                     class="pointer-events-none absolute bottom-0 right-0 w-full h-auto z-0">
                    <rect x="75" y="55" width="440" height="330" rx="36" transform="rotate(-5 295 220)" fill="#FEE2E2"/>
                    <path d="M55 155 C45 125 65 105 95 95 L455 15 C485 8 505 28 500 58 L460 365 C455 395 430 410 400 410 L125 410 C95 410 80 390 72 360 Z" fill="#C81E1E"/>
                    <path d="M475 180 L555 160 C578 154 592 172 582 195 L505 385 C495 405 475 410 455 410 L445 410 Z" fill="#B91C1C"/>
                    {{-- 4x3 dot grid top right --}}
                    @for ($row = 0; $row < 3; $row++)
                        @for ($col = 0; $col < 4; $col++)
                            <circle cx="{{ 515 + $col * 18 }}" cy="{{ 42 + $row * 18 }}" r="3" fill="#DC2626"/>
                        @endfor
                    @endfor
                </svg>

                {{-- Team photo anchored to bottom edge --}}
                <img width="1316" height="1195" loading="eager" src="{{ asset('assets/images/karir/hero-karir-tim-zipzap.webp') }}"
                     alt="Tim ZIPZAP Garment"
                     class="relative z-10 w-full max-w-lg lg:max-w-[94%] h-auto object-contain object-bottom" fetchpriority="high">
            </div>
        </div>

        {{-- Scroll down --}}
        <div class="mt-6 flex flex-col items-center justify-center gap-1 text-center text-[11px] font-semibold uppercase tracking-wider text-gray-400">
            <span>Scroll ke bawah</span>
            <i class="fa-solid fa-chevron-down animate-bounce text-xs text-[#b91c1c]"></i>
        </div>
    </div>
</section>
