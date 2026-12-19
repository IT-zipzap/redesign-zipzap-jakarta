@push('meta')
<link rel="preload" as="image" type="image/webp"
    href="{{ asset('assets/images/produksi-kaos-custom/produksi-kaos-640.webp') }}"
    imagesrcset="{{ asset('assets/images/produksi-kaos-custom/produksi-kaos-640.webp') }} 640w, {{ asset('assets/images/produksi-kaos-custom/produksi-kaos-800.webp') }} 800w, {{ asset('assets/images/produksi-kaos-custom/produksi-kaos-1400.webp') }} 1400w, {{ asset('assets/images/produksi-kaos-custom/produksi-kaos.webp') }} 2332w"
    imagesizes="(max-width: 639px) 360px, (max-width: 1023px) 430px, 460px" fetchpriority="high">
@endpush

<section id="kaos-hero" class="hero-standard relative w-full overflow-hidden bg-white pt-24 pb-8 sm:pt-28 sm:pb-10 lg:pt-28 lg:pb-12">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-8">

            <!-- Left Column: Copy, CTA, Stats -->
            <div class="lg:col-span-6 text-left">
                <span class="eyebrow-std mb-4">
                    <span class="dot"></span>
                    PRODUKSI KAOS CUSTOM
                </span>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#111827] leading-[1.12] tracking-tight">
                    Kaos Custom Berkualitas untuk <span class="text-brand-red">Kebutuhan Bisnis dan Komunitas Anda</span>
                </h1>

                <p class="mt-5 max-w-lg text-sm sm:text-base text-gray-600 leading-relaxed">
                    Wujudkan kaos custom sesuai kebutuhan dengan pilihan bahan, desain, dan teknik sablon berkualitas. Didukung proses produksi profesional untuk hasil yang nyaman dan tahan lama.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3.5">
                    <a href="#model-kaos"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border-2 border-gray-900 bg-white px-6 py-3 text-sm font-bold text-gray-900 transition-all hover:bg-gray-900 hover:text-white">
                        <span>Lihat Model Kaos</span>
                        <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-gray-900 text-white text-[10px]">
                            <i class="fa-solid fa-chevron-right"></i>
                        </span>
                    </a>
                </div>

                <!-- 4 Stats with Dividers -->
                <div class="mt-10 pt-6 border-t border-gray-200/80 grid grid-cols-2 sm:grid-cols-4 gap-4 max-w-2xl">
                    <div>
                        <p class="text-xl sm:text-2xl font-black text-gray-900 leading-none">1.020+</p>
                        <p class="mt-1.5 text-xs text-gray-500">Ulasan Google</p>
                    </div>
                    <div class="sm:border-l sm:border-gray-200 sm:pl-4">
                        <p class="text-xl sm:text-2xl font-black text-gray-900 leading-none">3.000+</p>
                        <p class="mt-1.5 text-xs text-gray-500">Mitra Perusahaan</p>
                    </div>
                    <div class="sm:border-l sm:border-gray-200 sm:pl-4">
                        <p class="text-xl sm:text-2xl font-black text-gray-900 leading-none">300.000+</p>
                        <p class="mt-1.5 text-xs text-gray-500">Seragam Diproduksi</p>
                    </div>
                    <div class="sm:border-l sm:border-gray-200 sm:pl-4">
                        <p class="text-xl sm:text-2xl font-black text-gray-900 leading-none">10+</p>
                        <p class="mt-1.5 text-xs text-gray-500">Tahun Pengalaman</p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Visual + Floating Badges -->
            <div class="lg:col-span-6">
                <div class="relative mx-auto max-w-lg h-[380px] sm:h-[440px] flex items-center justify-center">
                    <!-- Decorative Red Circle & Ring -->
                    <div class="absolute w-72 h-72 sm:w-80 sm:h-80 rounded-full bg-brand-red/90"></div>
                    <div class="absolute w-80 h-80 sm:w-96 sm:h-96 rounded-full border border-brand-red/30"></div>

                    <!-- Main Cutout Image -->
                     <img loading="eager" fetchpriority="high" src="{{ asset('assets/images/produksi-kaos-custom/produksi-kaos.webp') }}"
                          srcset="{{ asset('assets/images/produksi-kaos-custom/produksi-kaos-800.webp') }} 800w, {{ asset('assets/images/produksi-kaos-custom/produksi-kaos-1400.webp') }} 1400w, {{ asset('assets/images/produksi-kaos-custom/produksi-kaos.webp') }} 2332w"
                          sizes="(max-width: 639px) 380px, (max-width: 1023px) 430px, 460px"
                          alt="Produk kaos custom Zip Zap"
                          class="relative z-10 max-h-[360px] sm:max-h-[410px] w-auto object-contain drop-shadow-2xl">

                    <!-- Floating Badge: Top Right -->
                    <div class="hidden sm:flex absolute -top-2 -right-6 z-20 items-center gap-2 rounded-full bg-white px-3.5 py-2 shadow-lg border border-gray-100">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-red text-white text-[10px]">
                            <i class="fa-solid fa-check"></i>
                        </span>
                        <span class="text-xs font-bold text-gray-800">Workshop Consultation</span>
                    </div>

                    <!-- Floating Badge: Mid Right -->
                    <div class="hidden sm:flex absolute top-1/3 -right-2 z-20 items-center gap-2 rounded-full bg-white px-3.5 py-2 shadow-lg border border-gray-100">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-lightRed text-brand-red text-[10px]">
                            <i class="fa-solid fa-shirt"></i>
                        </span>
                        <span class="text-xs font-bold text-gray-800">100% Cotton</span>
                    </div>

                    <!-- Floating Badge: Lower Right -->
                    <div class="hidden sm:flex absolute bottom-20 right-0 z-20 items-center gap-2 rounded-full bg-white px-3.5 py-2 shadow-lg border border-gray-100">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-red text-white text-[10px]">
                            <i class="fa-solid fa-check"></i>
                        </span>
                        <span class="text-xs font-bold text-gray-800">Kustomisasi Bebas</span>
                    </div>

                    <!-- Fabric Swatch Bottom Left -->
                    <div class="hidden sm:block absolute bottom-4 left-6 z-20 h-16 w-16 rounded-full overflow-hidden border-4 border-white shadow-lg">
                        <img width="256" height="256" loading="lazy" decoding="async" src="{{ asset('assets/images/produksi-kaos-custom/cotton-combed-fabric-256.webp') }}" alt="Bahan Cotton Combed" class="w-full h-full object-cover">
                    </div>

                    <!-- Fabric Swatch Bottom Right -->
                    <div class="hidden sm:block absolute bottom-2 right-12 z-20 h-14 w-14 rounded-full overflow-hidden border-4 border-white shadow-lg">
                        <img width="256" height="256" loading="lazy" decoding="async" src="{{ asset('assets/images/produksi-kaos-custom/pe-soft-fabric-256.webp') }}" alt="Bahan Kain" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
