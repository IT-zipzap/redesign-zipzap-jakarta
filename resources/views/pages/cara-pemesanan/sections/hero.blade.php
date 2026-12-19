    <section class="hero-standard relative w-full overflow-hidden bg-white pt-24 pb-10 sm:pt-28 sm:pb-14 lg:min-h-[88vh] lg:flex lg:items-center"
             style="background-image: radial-gradient(circle at 12% 20%, rgba(235, 27, 33, 0.06) 0%, transparent 45%), radial-gradient(circle at 88% 75%, rgba(235, 27, 33, 0.05) 0%, transparent 45%);">

        <div class="relative w-full mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-14">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-red-200/80 bg-brand-lightRed px-4 py-1.5 text-xs font-extrabold uppercase tracking-[0.16em] text-brand-red shadow-xs">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-red"></span>
                        PANDUAN PEMESANAN
                    </span>

                    <h1 class="mt-4 text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-[1.12] tracking-tight text-gray-900">
                        <span class="block">Cara Pemesanan</span>
                        <span class="block text-brand-red">Konveksi ZIPZAP</span>
                    </h1>

                    <p class="mt-5 max-w-xl text-sm leading-relaxed text-gray-600 sm:text-base">
                        Dari konsultasi hingga pengiriman, setiap pesanan diproses secara profesional, transparan, dan tepat waktu.
                    </p>

                    <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-red px-6 py-3.5 text-xs font-extrabold uppercase tracking-wider text-white shadow-red-glow transition-colors hover:bg-brand-darkRed">
                            <i class="fa-brands fa-whatsapp text-base"></i>
                            <span>Konsultasi via WhatsApp</span>
                        </a>
                        <a href="{{ route('pages.panduan-ukuran') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border-2 border-brand-red bg-white px-6 py-3.5 text-xs font-extrabold uppercase tracking-wider text-brand-red transition-colors hover:bg-red-50">
                            <i class="fa-solid fa-ruler-combined"></i>
                            <span>Lihat Panduan Ukuran</span>
                        </a>
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-xl lg:max-w-none">
                    <img width="1152" height="864" loading="eager" src="{{ asset('assets/images/cara-pemesanan/hero-cara-pemesanan-konveksi-zipzap.webp') }}"
                        srcset="{{ asset('assets/images/cara-pemesanan/hero-cara-pemesanan-konveksi-zipzap-480.webp') }} 480w, {{ asset('assets/images/cara-pemesanan/hero-cara-pemesanan-konveksi-zipzap-800.webp') }} 800w, {{ asset('assets/images/cara-pemesanan/hero-cara-pemesanan-konveksi-zipzap.webp') }} 1152w"
                        sizes="(max-width: 639px) 100vw, 576px"
                        alt="Alur 5 langkah cara pemesanan konveksi ZIPZAP: konsultasi, pilih produk & bahan, konfirmasi desain & detail, produksi & quality control, serta pengiriman"
                        class="h-auto w-full object-contain mix-blend-multiply" fetchpriority="high">
                </div>
            </div>
        </div>
    </section>
