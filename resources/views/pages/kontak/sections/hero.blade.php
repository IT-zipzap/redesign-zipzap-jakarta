<section class="hero-standard relative w-full overflow-hidden bg-white pt-24 pb-10 sm:pt-28 sm:pb-14 lg:min-h-[88vh] lg:flex lg:items-center">
    <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid items-center gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-12">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-red-200/80 bg-brand-lightRed px-4 py-1.5 text-xs font-extrabold uppercase tracking-[0.16em] text-brand-red shadow-xs">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-red"></span>
                    HUBUNGI KAMI
                </span>

                <h1 class="mt-4 text-3xl font-extrabold leading-[1.1] tracking-tight text-gray-900 sm:text-4xl lg:text-5xl">
                    Hubungi Tim <span class="text-brand-red">ZIPZAP</span>
                </h1>

                <p class="mt-5 max-w-xl text-sm leading-relaxed text-gray-600 sm:text-base">
                    Kami siap membantu kebutuhan konveksi Anda, mulai dari konsultasi produk, desain, pemesanan, hingga pengiriman.
                </p>

                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-red px-6 py-3.5 text-xs font-extrabold uppercase tracking-wider text-white shadow-red-glow transition-colors hover:bg-brand-darkRed">
                        <i class="fa-brands fa-whatsapp text-base"></i>
                        <span>Konsultasi via WhatsApp</span>
                    </a>
                    <a href="tel:+628562785299"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border-2 border-red-200 bg-white px-6 py-3.5 text-xs font-extrabold uppercase tracking-wider text-brand-red transition-colors hover:border-brand-red hover:bg-red-50">
                        <i class="fa-solid fa-phone"></i>
                        <span>Telepon Sekarang</span>
                    </a>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-xl lg:max-w-none">
                <img
                    src="{{ asset('assets/images/cara-pemesanan/faq-hero.webp') }}?v={{ @filemtime(storage_path('cara_pemesanan/faq-hero.webp')) ?: 1 }}"
                    alt="Tim Customer Service ZIPZAP: Konsultasi Produk, Bantuan Desain, dan Info Produksi & Pengiriman"
                    class="h-auto w-full object-contain"
                    loading="eager"
                    fetchpriority="high"
                >
            </div>
        </div>
    </div>
</section>
