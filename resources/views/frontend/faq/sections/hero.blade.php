    <section class="hero-standard relative w-full overflow-hidden bg-white pt-24 pb-10 sm:pt-28 sm:pb-14 lg:min-h-[88vh] lg:flex lg:items-center">
        <div class="relative w-full mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-10 lg:grid-cols-2">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-red-200/80 bg-brand-lightRed px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-brand-red sm:text-xs">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-red"></span>
                        FAQ KONVEKSI ZIPZAP
                    </span>

                    <h1 class="mt-4 max-w-xl text-4xl font-extrabold leading-[1.06] tracking-tight text-gray-900 sm:text-5xl lg:text-[3.4rem]">
                        Pertanyaan yang
                        <span class="block text-brand-red">Sering Diajukan</span>
                    </h1>

                    <p class="mt-5 max-w-xl text-sm leading-relaxed text-gray-600 sm:text-base">
                        Temukan jawaban seputar pemesanan, bahan, proses produksi, pengiriman, dan garansi di ZIPZAP. Jika belum terjawab, tim kami siap membantu Anda.
                    </p>

                    <div class="mt-7">
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-2 rounded-full bg-brand-red px-7 py-3.5 text-xs font-extrabold uppercase tracking-wider text-white shadow-red-glow transition-colors hover:bg-brand-darkRed">
                            <i class="fa-brands fa-whatsapp text-base"></i>
                            <span>Tanya via WhatsApp</span>
                        </a>
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-xl lg:max-w-none">
                    <img src="{{ asset('storage/site-assets/faq-hero.png') }}"
                        alt="Panduan FAQ ZIPZAP: Pemesanan, Produksi, Produk & Bahan, dan Pengiriman"
                        class="h-auto w-full object-contain mix-blend-multiply"
                        loading="eager" fetchpriority="high">
                </div>
            </div>
        </div>
    </section>
