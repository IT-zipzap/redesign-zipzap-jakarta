    <section class="hero-standard relative w-full overflow-hidden bg-white pt-24 pb-10 sm:pt-28 sm:pb-14 lg:min-h-[88vh] lg:flex lg:items-center"
             style="background-image: radial-gradient(circle at 12% 20%, rgba(235, 27, 33, 0.06) 0%, transparent 45%), radial-gradient(circle at 88% 75%, rgba(235, 27, 33, 0.05) 0%, transparent 45%);">
        <div class="relative w-full mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[1.02fr_0.98fr] lg:items-center">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-red-200/80 bg-brand-lightRed px-4 py-1.5 text-xs font-extrabold uppercase tracking-[0.16em] text-brand-red shadow-xs">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-red"></span>
                        PANDUAN UKURAN
                    </span>

                    <h1 class="mt-4 max-w-2xl text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-[1.12] tracking-tight text-gray-900">
                        Panduan Ukuran
                        <span class="text-brand-red">Kaos, Polo &amp; Kemeja</span>
                    </h1>

                    <p class="mt-5 max-w-xl text-sm leading-relaxed text-gray-600 sm:text-base">
                        Gunakan size chart resmi ZIPZAP berikut untuk menentukan ukuran yang tepat. Semua ukuran menggunakan satuan sentimeter (cm) dan berlaku untuk model unisex.
                    </p>

                    <div class="mt-7 flex flex-wrap gap-2" data-size-tabs role="tablist" aria-label="Pilih kategori ukuran">
                        @foreach($charts as $key => $chart)
                            <button type="button" role="tab" id="size-tab-{{ $key }}" data-size-tab="{{ $key }}"
                                aria-controls="size-panel-{{ $key }}" aria-selected="{{ $active === $key ? 'true' : 'false' }}"
                                class="inline-flex items-center gap-2 rounded-xl border px-4 py-3 text-sm font-bold transition-all {{ $active === $key ? 'border-brand-red bg-brand-red text-white shadow-red-soft' : 'border-gray-200 bg-white text-gray-600 hover:border-red-200 hover:text-brand-red' }}">
                                <i class="fa-solid fa-shirt text-xs"></i>
                                {{ $chart['label'] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-lg lg:max-w-none">
                    <div class="relative">
                        <img src="{{ asset('assets/images/panduan-ukuran/hero-panduan-ukuran-kaos-polo-kemeja-zipzap.webp') }}"
                            alt="Koleksi polo shirt custom ZIPZAP, size chart, dan meteran"
                            class="h-auto w-full object-contain mix-blend-multiply"
                            loading="eager" fetchpriority="high">
                        <div class="mt-4 flex flex-wrap items-center justify-center gap-2 lg:justify-end">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.14em] text-brand-red shadow-sm">
                                <i class="fa-solid fa-people-group"></i> Unisex
                            </span>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.14em] text-brand-red shadow-sm">
                                <i class="fa-solid fa-ruler-horizontal"></i> Toleransi {{ $tolerance }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
