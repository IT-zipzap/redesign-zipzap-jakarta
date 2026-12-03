@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    if (empty($waNumber)) {
        $waNumber = '6281911377827';
    }
@endphp

<section id="kaos-hero-2" class="relative w-full overflow-hidden bg-white pt-28 pb-16 sm:pt-32 sm:pb-24">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-10">

            <!-- Left Column: Copy & Pill CTAs -->
            <div class="lg:col-span-6 text-left">
                <p class="text-xs font-extrabold uppercase tracking-widest text-brand-red mb-3">
                    Kategori Produk - Kaos Oblong
                </p>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#111827] leading-[1.12] tracking-tight">
                    Revolusi Bisnis Anda dengan <span class="text-brand-red underline decoration-brand-red/70 decoration-4 underline-offset-4">Kaos Custom</span> Berkualitas.
                </h1>

                <p class="mt-5 max-w-lg text-sm sm:text-base text-gray-600 leading-relaxed">
                    Dukung identitas bisnis, event, dan komunitas Anda dengan kaos custom berkualitas tinggi. Kami menghadirkan produksi garmen terbaik dengan bahan premium dan jahitan yang presisi.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Zipzap, saya ingin pesan kaos custom.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 rounded-full bg-brand-red px-7 py-3.5 text-sm font-bold text-white shadow-red-glow transition-all hover:bg-brand-darkRed hover:-translate-y-0.5">
                        <span>Pesan Sekarang</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                    <a href="/katalog"
                       class="inline-flex items-center justify-center rounded-full border border-gray-200 bg-white px-7 py-3.5 text-sm font-bold text-gray-800 shadow-sm transition-all hover:bg-gray-50 hover:border-gray-300">
                        Lihat Katalog
                    </a>
                </div>
            </div>

            <!-- Right Column: Circular Collage + Floating Cards -->
            <div class="lg:col-span-6">
                <div class="relative mx-auto max-w-lg flex items-center justify-center" style="height: 450px;">
                    <!-- Main Large Circle Image -->
                    <div class="relative rounded-full overflow-hidden shadow-2xl border-8 border-slate-50" style="width: 370px; height: 370px; z-index: 10;">
                        <img src="{{ asset('storage/site-assets/kaos-hero-circle.webp') }}"
                             alt="Produksi Kaos Custom Zipzap"
                             class="w-full h-full object-cover">
                    </div>

                    <!-- Top-Right Circular Inset (agak nempel) -->
                    <div class="hidden sm:block absolute rounded-full overflow-hidden border-4 border-white shadow-xl" style="width: 145px; height: 145px; top: 14px; right: 24px; z-index: 20;">
                        <img src="{{ asset('storage/site-assets/about-hero-workshop.webp') }}"
                             alt="Workshop Konveksi Zipzap"
                             class="w-full h-full object-cover">
                    </div>

                    <!-- Bottom-Left Circular Inset (agak nempel) -->
                    <div class="hidden sm:block absolute rounded-full overflow-hidden border-4 border-white shadow-xl" style="width: 145px; height: 145px; bottom: 14px; left: 28px; z-index: 20;">
                        <img src="{{ asset('storage/site-assets/folded-polo-stack.jpg') }}"
                             alt="Tumpukan Kaos & Polo Zipzap"
                             class="w-full h-full object-cover">
                    </div>

                    <!-- Floating Expert Card (Top Left) -->
                    <div class="hidden sm:flex absolute items-center gap-3 rounded-2xl bg-white px-4 py-3 shadow-xl border border-gray-100" style="top: 44px; left: 8px; z-index: 30;">
                        <img src="{{ asset('storage/site-assets/about-hero-team.webp') }}"
                             alt="Tailoring Expert"
                             class="w-9 h-9 rounded-full object-cover">
                        <div>
                            <p class="text-xs font-extrabold text-gray-900 leading-none">Andi</p>
                            <p class="text-[11px] text-gray-500 mt-1">Tailoring Expert</p>
                        </div>
                    </div>

                    <!-- Floating Orders Card (Bottom Right) -->
                    <div class="hidden sm:block absolute rounded-2xl bg-white px-4 py-3 shadow-xl border border-gray-100" style="bottom: 18px; right: 20px; z-index: 30;">
                        <p class="text-xs font-extrabold text-gray-900">200+ Pesanan</p>
                        <div class="mt-2 flex items-center">
                            <img src="{{ asset('storage/site-assets/about-hero-team.webp') }}" alt="Klien 1" class="rounded-full object-cover border-2 border-white" style="width: 26px; height: 26px;">
                            <img src="{{ asset('storage/site-assets/kaos-hero-circle.webp') }}" alt="Klien 2" class="rounded-full object-cover border-2 border-white" style="width: 26px; height: 26px; margin-left: -8px;">
                            <img src="{{ asset('storage/site-assets/about-hero-workshop.webp') }}" alt="Klien 3" class="rounded-full object-cover border-2 border-white" style="width: 26px; height: 26px; margin-left: -8px;">
                            <span class="inline-flex items-center justify-center rounded-full border-2 border-white text-[10px] font-bold text-white" style="width: 26px; height: 26px; margin-left: -8px; background-color: #EB1B21;">+</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
