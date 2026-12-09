    <section class="border-t border-gray-100 bg-gradient-to-b from-[#FFF7F7] via-white to-white py-14 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center gap-2 rounded-full border border-red-200/80 bg-brand-lightRed px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider text-brand-red">
                    <i class="fa-solid fa-lightbulb"></i>
                    Tips Pengukuran
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold mt-3.5 leading-tight tracking-tight text-gray-900">
                    Ukur dengan Benar, <span class="text-brand-red">Hasil Lebih Nyaman</span>
                </h2>
                <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
                <p class="mt-4 text-sm leading-relaxed text-gray-600 sm:text-base">
                    Gunakan meteran kain dan ukur pakaian yang sudah pas di badan. Jangan mengukur langsung di tubuh dengan pakaian tebal.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($guides as $guide)
                    <article class="group overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-card transition-all duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-xl">
                        <div class="relative h-40 overflow-hidden bg-gray-100">
                            <img src="{{ asset('storage/gambar_per_menu/panduan-ukuran/' . $guide['image']) }}"
                                alt="{{ $guide['title'] }} - panduan ukuran ZIPZAP"
                                class="h-full w-full object-cover {{ $guide['position'] }} transition-transform duration-700 group-hover:scale-105"
                                loading="lazy" decoding="async">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent"></div>
                            <span class="absolute left-4 top-4 flex h-9 w-9 items-center justify-center rounded-xl bg-brand-red text-sm text-white shadow-red-soft">
                                <i class="fa-solid {{ $guide['icon'] }}"></i>
                            </span>
                        </div>
                        <div class="p-5">
                            <h3 class="text-base font-extrabold text-gray-900">{{ $guide['title'] }}</h3>
                            <p class="mt-2 text-xs leading-relaxed text-gray-600">{{ $guide['desc'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
