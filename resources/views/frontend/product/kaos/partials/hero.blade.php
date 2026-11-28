    <!-- ========================================================
         SECTION 1: HERO SECTION PRODUK KAOS (CLEAN LIGHT STUDIO + TAILOR KAOS OBLONG RIGHT)
         ======================================================== -->
    <section class="relative w-full lg:min-h-[680px] xl:min-h-[750px] flex items-center overflow-hidden bg-[#f4f5f7] pt-24 pb-10 sm:pt-28 sm:pb-12 lg:py-28">

        <!-- Background Studio Foto Penuh (Desktop lg+) -->
        <div class="pointer-events-none absolute inset-0 z-0 hidden lg:block">
            <img
                src="{{ asset('storage/site-assets/kaos-hero-studio.jpg') }}?v=2"
                alt="Produksi Kaos Oblong Custom Berkualitas PT ZIPZAP GARMENT"
                class="h-full w-full object-cover object-right"
                fetchpriority="high"
                decoding="async"
            />
            <!-- Overlay Fade Lembut Sisi Kiri Agar Teks Super Tajam -->
            <div class="absolute inset-y-0 left-0 w-[60%] bg-gradient-to-r from-[#f4f5f7] via-[#f4f5f7]/85 to-transparent"></div>
        </div>

        <!-- Gradasi Transisi Halus di Bawah ke Section Berikutnya -->
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-white to-transparent z-10"></div>

        <!-- Konten Utama -->
        <div class="relative z-20 w-full max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
            <div class="w-full lg:w-[56%] xl:w-[52%] text-left">

                <h1 class="text-4xl sm:text-5xl xl:text-[3.35rem] font-extrabold leading-[1.12] tracking-tight text-[#111827]">
                    Wujudkan Kaos Oblong<br>
                    <span class="text-[#b91c1c]">Impian untuk Bisnis Anda</span>
                </h1>

                <p class="mt-5 text-sm sm:text-base lg:text-[17px] text-gray-700 leading-relaxed max-w-lg text-justify hyphens-auto">
                    Kami memproduksi kaos oblong berkualitas tinggi untuk kebutuhan perusahaan, komunitas, dan brand Anda dengan pilihan bahan terbaik, kenyamanan maksimal, dan jahitan yang presisi.
                </p>

                <!-- 2 Tombol Pill CTA -->
                <div class="mt-7 flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3 sm:gap-3.5">
                    <a href="#model-kaos"
                       class="min-h-[46px] w-full sm:w-auto inline-flex items-center justify-center rounded-full bg-[#b91c1c] hover:bg-[#EB1B21] px-7 py-3.5 text-xs sm:text-sm font-bold text-white shadow-[0_10px_25px_-5px_rgba(185,28,28,0.4)] transition-all hover:-translate-y-0.5">
                        Baca Selengkapnya
                    </a>

                    <a href="{{ $waUrl ?? 'https://wa.me/6281911377827' }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="min-h-[46px] w-full sm:w-auto inline-flex items-center justify-center rounded-full border-2 border-[#111827] bg-white hover:bg-[#111827] px-7 py-3 text-xs sm:text-sm font-bold text-[#111827] hover:text-white transition-all hover:-translate-y-0.5">
                        Hubungi Kami
                    </a>
                </div>

                <!-- Highlight Kualitas Terbaik -->
                <div class="mt-9 flex items-center gap-3.5 max-w-md">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full border border-red-200 bg-white/95 text-[#b91c1c] shadow-xs shrink-0">
                        <i class="fa-solid fa-shirt text-base"></i>
                    </span>
                    <p class="text-xs sm:text-sm text-gray-700 leading-snug">
                        <strong class="font-bold text-[#111827]">Kualitas Terbaik</strong> - Jahitan rapi, bahan premium, dan siap pakai.
                    </p>
                </div>

                <!-- Preview Foto Studio untuk Tampilan Mobile/Tablet (< lg) -->
                <div class="mt-8 overflow-hidden rounded-2xl border border-gray-200/80 shadow-md lg:hidden">
                    <img
                        src="{{ asset('storage/site-assets/kaos-hero-studio.jpg') }}"
                        alt="Produksi Kaos Oblong Custom Berkualitas PT ZIPZAP GARMENT"
                        class="w-full h-56 sm:h-72 object-cover object-right"
                        loading="lazy"
                    />
                </div>

            </div>
        </div>
    </section>
