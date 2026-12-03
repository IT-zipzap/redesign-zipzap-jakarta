@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    if (empty($waNumber)) {
        $waNumber = '6281911377827';
    }
@endphp

<section id="kaos-hero-1" class="relative w-full overflow-hidden bg-slate-50/70 pt-28 pb-16 sm:pt-32 sm:pb-20">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-8">

            <!-- Left Column: Copy, CTA, Stats -->
            <div class="lg:col-span-6 text-left">
                <p class="text-xs font-extrabold uppercase tracking-widest text-brand-red mb-3">
                    Pabrik Konveksi &middot; Yogyakarta
                </p>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#111827] leading-[1.12] tracking-tight">
                    <span class="text-brand-red">T-Shirt</span><br>Manufacture
                </h1>

                <p class="mt-5 max-w-lg text-sm sm:text-base text-gray-600 leading-relaxed">
                    Kami memproduksi kaos oblong, kaos custom, dan kaos sablon berkualitas tinggi untuk kebutuhan perusahaan, komunitas, dan brand Anda dengan standar terbaik.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3.5">
                    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Zipzap, saya ingin pesan kaos custom.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2.5 rounded-xl bg-brand-red px-6 py-3.5 text-sm font-bold text-white shadow-red-glow transition-all hover:bg-brand-darkRed hover:-translate-y-0.5">
                        <i class="fa-brands fa-whatsapp text-base"></i>
                        <span>Pesan Sekarang via WhatsApp</span>
                    </a>
                    <a href="#harga-kaos"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border-2 border-gray-900 bg-white px-6 py-3 text-sm font-bold text-gray-900 transition-all hover:bg-gray-900 hover:text-white">
                        <span>Lihat Daftar Harga</span>
                        <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-gray-900 text-white text-[10px]">
                            <i class="fa-solid fa-chevron-right"></i>
                        </span>
                    </a>
                </div>

                <!-- 3 Stats with Dividers -->
                <div class="mt-10 pt-6 border-t border-gray-200/80 grid grid-cols-3 gap-4 max-w-lg">
                    <div>
                        <p class="text-xl sm:text-2xl font-black text-gray-900 leading-none">1,020+</p>
                        <p class="mt-1.5 text-xs text-gray-500">Ulasan Google</p>
                    </div>
                    <div class="border-l border-gray-200 pl-4">
                        <p class="text-xl sm:text-2xl font-black text-gray-900 leading-none">500,000+</p>
                        <p class="mt-1.5 text-xs text-gray-500">Project Selesai</p>
                    </div>
                    <div class="border-l border-gray-200 pl-4">
                        <p class="text-xl sm:text-2xl font-black text-gray-900 leading-none">100%</p>
                        <p class="mt-1.5 text-xs text-gray-500">Seluruh Indonesia</p>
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
                    <img src="{{ asset('storage/site-assets/produksi-kaos.webp') }}"
                         alt="T-Shirt Manufacture Zipzap"
                         class="relative z-10 max-h-[360px] sm:max-h-[410px] w-auto object-contain drop-shadow-2xl">

                    <!-- Floating Badge: Top Right -->
                    <div class="hidden sm:flex absolute top-4 right-2 z-20 items-center gap-2 rounded-full bg-white px-3.5 py-2 shadow-lg border border-gray-100">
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
                        <img src="{{ asset('storage/site-assets/cotton_combed_fabric.webp') }}" alt="Bahan Cotton Combed" class="w-full h-full object-cover">
                    </div>

                    <!-- Fabric Swatch Bottom Right -->
                    <div class="hidden sm:block absolute bottom-2 right-12 z-20 h-14 w-14 rounded-full overflow-hidden border-4 border-white shadow-lg">
                        <img src="{{ asset('storage/site-assets/pe_soft_fabric.webp') }}" alt="Bahan Kain" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
