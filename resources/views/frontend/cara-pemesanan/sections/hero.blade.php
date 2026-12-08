    <section class="relative overflow-hidden bg-white pt-28 pb-12 sm:pt-32 lg:pb-20">

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs text-gray-500 sm:text-sm">
                <ol class="flex flex-wrap items-center gap-1.5">
                    <li><a href="{{ url('/') }}" class="transition-colors hover:text-brand-red">Beranda</a></li>
                    <li aria-hidden="true" class="text-gray-300">/</li>
                    <li class="font-semibold text-gray-800" aria-current="page">Cara Pemesanan</li>
                </ol>
            </nav>

            <div class="mt-6 grid items-center gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-14">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-red-200/80 bg-brand-lightRed px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-brand-red sm:text-xs">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-red"></span>
                        PANDUAN PEMESANAN
                    </span>

                    <h1 class="mt-4 text-4xl font-extrabold leading-[1.05] tracking-tight text-gray-900 sm:text-5xl lg:text-6xl">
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
                    <div class="relative overflow-hidden rounded-[2rem] border-4 border-white bg-white shadow-[0_25px_60px_-20px_rgba(235,27,33,0.25)]">
                        <img src="{{ asset('storage/site-assets/cara-pemesanan-hero.png') }}"
                            alt="Polo shirt custom ZIPZAP, lipatan kain, meteran, dan kemasan box"
                            class="h-auto w-full object-contain"
                            loading="eager" fetchpriority="high">
                    </div>
                </div>
            </div>
        </div>
    </section>
