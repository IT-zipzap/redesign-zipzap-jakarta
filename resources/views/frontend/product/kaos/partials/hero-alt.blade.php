@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    if (empty($waNumber)) {
        $waNumber = '6281911377827';
    }
@endphp

<section id="kaos-hero-alt" class="relative w-full overflow-hidden bg-white pt-28 pb-16 sm:pt-32 sm:pb-24">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2 lg:gap-10">

            <!-- Left Column: Text Content -->
            <div class="flex flex-col items-center text-center lg:items-start lg:text-left">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#0a0a0a] leading-[1.12] tracking-tight">
                    Vendor Kaos Custom <br> &amp; Sablon <span class="text-brand-red">Berkualitas</span>
                </h1>

                <p class="mt-6 max-w-lg text-base sm:text-lg text-gray-600 leading-relaxed">
                    Produksi kaos cotton combed 24s &amp; 30s untuk seragam perusahaan, event, dan merchandise dengan jahitan rapi serta garansi tepat waktu.
                </p>

                <div class="mt-8 flex flex-wrap justify-center gap-4 lg:justify-start">
                    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Zipzap, saya ingin konsultasi produksi kaos custom.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-red px-7 py-3.5 text-sm font-bold text-white shadow-red-glow transition-all hover:bg-brand-darkRed hover:-translate-y-0.5">
                        <i class="fa-brands fa-whatsapp text-base"></i>
                        Konsultasi Gratis
                    </a>
                    <a href="/katalog"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-7 py-3.5 text-sm font-bold text-gray-900 shadow-sm transition-all hover:bg-gray-50 hover:border-gray-300">
                        Lihat Katalog
                    </a>
                </div>

                <!-- Stats -->
                <div class="mt-12 flex flex-wrap justify-center gap-8 lg:justify-start">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-lightRed text-brand-red">
                            <i class="fa-solid fa-shirt"></i>
                        </div>
                        <div class="text-left">
                            <p class="text-xl font-extrabold text-gray-900 leading-none">50.000+</p>
                            <p class="text-xs sm:text-sm text-gray-500 mt-1">Kaos Diproduksi</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-gray-800">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <div class="text-left">
                            <p class="text-xl font-extrabold text-gray-900 leading-none">500+</p>
                            <p class="text-xs sm:text-sm text-gray-500 mt-1">Klien Korporat</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div class="text-left">
                            <p class="text-xl font-extrabold text-gray-900 leading-none">100%</p>
                            <p class="text-xs sm:text-sm text-gray-500 mt-1">Garansi Kualitas</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Staggered Image Collage -->
            <div class="relative h-[380px] sm:h-[460px] w-full max-w-lg mx-auto lg:max-w-none">
                <!-- Decorative Floating Shapes -->
                <div class="absolute -top-3 left-10 h-14 w-14 rounded-full bg-brand-softRed/80 animate-float"></div>
                <div class="absolute bottom-6 right-12 h-10 w-10 rounded-xl bg-slate-200/70 animate-float" style="animation-delay: 1.2s;"></div>

                <!-- Image 1 (Main Top-Left) -->
                <div class="absolute left-0 top-2 z-10 h-56 w-[58%] rounded-2xl bg-white p-1.5 shadow-xl border border-gray-100 sm:h-64 transition-transform duration-300 hover:scale-[1.02]">
                    <img src="{{ asset('storage/site-assets/kaos-hero-circle.webp') }}"
                         alt="Produksi Kaos Custom Zipzap"
                         class="h-full w-full rounded-xl object-cover">
                </div>

                <!-- Image 2 (Top-Right) -->
                <div class="absolute right-0 top-14 z-20 h-48 w-[48%] rounded-2xl bg-white p-1.5 shadow-xl border border-gray-100 sm:h-56 transition-transform duration-300 hover:scale-[1.02]">
                    <img src="{{ asset('storage/site-assets/about-hero-workshop.webp') }}"
                         alt="Workshop Konveksi Kaos"
                         class="h-full w-full rounded-xl object-cover">
                </div>

                <!-- Image 3 (Bottom-Center) -->
                <div class="absolute bottom-0 left-[18%] z-30 h-44 w-[52%] rounded-2xl bg-white p-1.5 shadow-2xl border border-gray-100 sm:h-52 transition-transform duration-300 hover:scale-[1.02]">
                    <img src="{{ asset('storage/site-assets/cotton_combed_fabric.webp') }}"
                         alt="Bahan Kain Cotton Combed"
                         class="h-full w-full rounded-xl object-cover">
                </div>
            </div>

        </div>
    </div>
</section>
