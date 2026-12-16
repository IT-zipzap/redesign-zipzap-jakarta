    <section class="bg-white py-14 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-[2rem] border border-red-100 bg-gradient-to-br from-red-50 via-white to-white p-5 shadow-card sm:p-8 lg:p-10">
                <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr] lg:items-center lg:gap-12">
                    <div class="relative order-2 lg:order-1">
                        <div class="absolute -left-4 top-8 h-40 w-40 rounded-full bg-brand-red/10 blur-2xl"></div>
                        <div class="relative overflow-hidden rounded-[1.75rem] border border-white bg-white shadow-xl">
                            <img src="{{ asset('assets/images/cara-pemesanan/persiapan-pemesanan-seragam-zipzap.webp') }}"
                                alt="Tim ZIPZAP menyiapkan data ukuran dan kebutuhan seragam"
                                class="h-[300px] w-full object-cover object-[65%_center] sm:h-[420px] lg:h-[520px]"
                                loading="lazy" decoding="async">
                        </div>
                        <div class="absolute -bottom-4 -right-2 rounded-2xl bg-brand-red px-4 py-3 text-white shadow-red-glow">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-red-100">Konsultasi</p>
                            <p class="text-lg font-extrabold leading-none">Gratis</p>
                        </div>
                    </div>

                    <div class="order-1 lg:order-2">
                        <span class="inline-flex items-center gap-2 rounded-full border border-red-200/80 bg-white px-4 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-brand-red shadow-xs sm:text-xs">
                            <span class="h-1.5 w-1.5 rounded-full bg-brand-red"></span>
                            PERSIAPAN PEMESANAN
                        </span>
                        <h2 class="text-3xl sm:text-4xl font-extrabold mt-3.5 leading-tight tracking-tight text-gray-900">
                            Siapkan Data Ini Sebelum <span class="text-brand-red">Menghubungi Kami</span>
                        </h2>
                <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
                        <p class="mt-4 text-sm leading-relaxed text-gray-600">
                            Informasi yang lengkap membantu tim menyusun rekomendasi bahan, estimasi biaya, dan jadwal produksi yang lebih cepat.
                        </p>

                        <div class="mt-6 grid gap-3.5 sm:grid-cols-2">
                            @foreach($preparations as $item)
                                <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-xs transition-all hover:border-red-200 hover:shadow-md">
                                    <div class="flex items-start gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-lightRed text-brand-red">
                                            <i class="fa-solid {{ $item['icon'] }}"></i>
                                        </span>
                                        <div>
                                            <h3 class="text-sm font-extrabold text-gray-900">{{ $item['title'] }}</h3>
                                            <p class="mt-1.5 text-xs leading-relaxed text-gray-600">{{ $item['desc'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <a href="{{ route('pages.panduan-ukuran') }}"
                            class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-brand-red transition-colors hover:text-brand-darkRed">
                            <i class="fa-solid fa-ruler-combined"></i>
                            Lihat Panduan Ukuran
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
