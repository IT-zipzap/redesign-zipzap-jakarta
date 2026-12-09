    <section class="py-14 lg:py-20 bg-slate-50/70 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-lightRed border border-red-200/80 text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                    LOKASI KAMI
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight leading-tight">
                    Office, Production Center &amp; <span class="text-brand-red">Store Jakarta</span>
                </h2>
                <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
                <p class="mt-4 text-sm sm:text-base text-gray-600 leading-relaxed">
                    Anda dapat mengunjungi office representatif, melihat proses produksi, atau datang langsung ke store Jakarta.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 lg:grid-cols-3 gap-5">
                @foreach([
                    [
                        'icon' => 'fa-hotel',
                        'title' => 'ZIPZAP Representative Office',
                        'address' => 'Jl. Bintaro Tengah, RT.3/RW.8, Bintaro, Kec. Pesanggrahan, Jakarta Selatan, DKI Jakarta, 12330',
                        'maps' => 'https://maps.google.com/?q=Jl.+Bintaro+Tengah,+Pesanggrahan,+Jakarta+Selatan',
                        'embed' => 'https://maps.google.com/maps?q=Jl.%20Bintaro%20Tengah%2C%20Pesanggrahan%2C%20Jakarta%20Selatan&z=15&output=embed',
                    ],
                    [
                        'icon' => 'fa-industry',
                        'title' => 'ZIPZAP Production Center',
                        'address' => 'Jl. Menayu Lor No.112, Plurugan, Tirtonirmolo, Kec. Kasihan, Bantul, Daerah Istimewa Yogyakarta 55181',
                        'maps' => 'https://maps.google.com/?q=Jl.+Menayu+Lor+No.112,+Tirtonirmolo,+Kasihan,+Bantul,+Yogyakarta',
                        'embed' => 'https://maps.google.com/maps?q=Jl.%20Menayu%20Lor%20No.112%2C%20Tirtonirmolo%2C%20Kasihan%2C%20Bantul%2C%20Yogyakarta&z=15&output=embed',
                    ],
                    [
                        'icon' => 'fa-store',
                        'title' => 'Zipzap Store Jakarta',
                        'address' => 'Jl. Plumpang Semper No. 21, RT.8/RW.1, Tugu Selatan, Koja, Jakarta Utara, DKI Jakarta 14260',
                        'maps' => 'https://maps.google.com/?q=Jl.+Plumpang+Semper+No.+21,+Koja,+Jakarta+Utara',
                        'embed' => 'https://maps.google.com/maps?q=Jl.%20Plumpang%20Semper%20No.%2021%2C%20Koja%2C%20Jakarta%20Utara&z=15&output=embed',
                    ],
                ] as $location)
                    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm flex flex-col">
                        <div class="p-5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-red text-white">
                                    <i class="fa-solid {{ $location['icon'] }}"></i>
                                </div>
                                <h3 class="text-base font-extrabold text-gray-900 leading-snug">{{ $location['title'] }}</h3>
                            </div>
                            <p class="mt-3 text-xs sm:text-sm text-gray-600 leading-relaxed">{{ $location['address'] }}</p>
                            <a href="{{ $location['maps'] }}" target="_blank" rel="noopener noreferrer"
                                class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-brand-red hover:text-brand-darkRed transition-colors">
                                Buka di Google Maps
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                            </a>
                        </div>
                        <div class="relative mt-auto h-44 bg-slate-100 border-t border-gray-100">
                            <iframe src="{{ $location['embed'] }}" title="Peta {{ $location['title'] }}"
                                class="h-full w-full" style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
