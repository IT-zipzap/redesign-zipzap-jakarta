    <section class="bg-white py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-[2rem] border border-gray-200 bg-gradient-to-br from-[#FFF9F9] via-white to-white p-6 shadow-card sm:p-8">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-lightRed text-brand-red">
                            <i class="fa-solid fa-bolt"></i>
                        </span>
                        <div>
                            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-gray-900">
                                Pertanyaan <span class="text-brand-red">Populer</span>
                            </h2>
                <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
                            <p class="text-xs text-gray-500 sm:text-sm">Beberapa pertanyaan yang paling sering diajukan oleh pelanggan ZIPZAP.</p>
                        </div>
                    </div>
                    <a href="#faq-page"
                        class="inline-flex items-center gap-1.5 text-xs font-extrabold text-brand-red transition-colors hover:text-brand-darkRed sm:text-sm">
                        Lihat Semua FAQ
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach([
                        ['icon' => 'fa-cart-shopping', 'title' => 'Minimal Pemesanan', 'desc' => 'Berapa jumlah minimal order untuk kaos atau seragam?'],
                        ['icon' => 'fa-layer-group', 'title' => 'Jenis Bahan', 'desc' => 'Apa saja pilihan bahan yang tersedia di ZIPZAP?'],
                        ['icon' => 'fa-truck-fast', 'title' => 'Estimasi Produksi', 'desc' => 'Berapa lama waktu produksi rata-rata?'],
                        ['icon' => 'fa-shield-halved', 'title' => 'Garansi Produk', 'desc' => 'Bagaimana ketentuan garansi kualitas di ZIPZAP?'],
                    ] as $popular)
                        <a href="#faq-page"
                            class="group rounded-2xl border border-gray-200 bg-white p-5 shadow-xs transition-all hover:-translate-y-0.5 hover:border-red-200 hover:shadow-md">
                            <div class="flex items-center justify-between">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-lightRed text-brand-red">
                                    <i class="fa-solid {{ $popular['icon'] }}"></i>
                                </span>
                                <i class="fa-solid fa-arrow-right text-xs text-brand-red transition-transform group-hover:translate-x-1"></i>
                            </div>
                            <p class="mt-4 text-sm font-extrabold text-gray-900">{{ $popular['title'] }}</p>
                            <p class="mt-1.5 text-xs leading-relaxed text-gray-600">{{ $popular['desc'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
