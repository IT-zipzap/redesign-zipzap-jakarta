    <section class="py-14 lg:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-6">
                <div class="rounded-3xl border border-gray-200 bg-white p-6 sm:p-8 shadow-card flex flex-col sm:flex-row items-center gap-6">
                    <div class="flex h-28 w-28 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-red-50 to-rose-100/70 border border-red-100 text-brand-red">
                        <i class="fa-solid fa-book-open text-4xl"></i>
                    </div>
                    <div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-brand-lightRed px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-brand-red">
                            <span class="h-1.5 w-1.5 rounded-full bg-brand-red"></span>
                            KATALOG PRODUK
                        </span>
                        <h3 class="mt-3 text-lg sm:text-xl font-extrabold text-gray-900 tracking-tight leading-snug">
                            Lihat Bahan &amp; Contoh Produk Langsung
                        </h3>
                        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                            Temukan pilihan bahan, warna, dan contoh hasil produksi di katalog kami.
                        </p>
                        <a href="{{ route('katalog.index') }}"
                            class="mt-4 inline-flex items-center gap-2 rounded-xl border border-red-200 bg-white px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-brand-red hover:bg-brand-red hover:text-white transition-colors">
                            <i class="fa-solid fa-arrow-right"></i>
                            <span>Kunjungi Katalog</span>
                        </a>
                    </div>
                </div>

                <div class="rounded-3xl border border-gray-200 bg-white p-6 sm:p-8 shadow-card flex flex-col sm:flex-row items-center gap-6">
                    <div class="flex h-28 w-28 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-slate-50 to-gray-100 border border-gray-200 text-gray-700">
                        <i class="fa-solid fa-ruler-combined text-4xl"></i>
                    </div>
                    <div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-brand-lightRed px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-brand-red">
                            <span class="h-1.5 w-1.5 rounded-full bg-brand-red"></span>
                            PANDUAN UKURAN
                        </span>
                        <h3 class="mt-3 text-lg sm:text-xl font-extrabold text-gray-900 tracking-tight leading-snug">
                            Konsultasi &amp; Pengukuran di Lokasi
                        </h3>
                        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                            Lakukan pengukuran langsung bersama tim ZIPZAP untuk hasil yang lebih akurat.
                        </p>
                        <a href="{{ route('pages.panduan-ukuran') }}"
                            class="mt-4 inline-flex items-center gap-2 rounded-xl border border-red-200 bg-white px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-brand-red hover:bg-brand-red hover:text-white transition-colors">
                            <i class="fa-solid fa-arrow-right"></i>
                            <span>Lihat Panduan Ukuran</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
