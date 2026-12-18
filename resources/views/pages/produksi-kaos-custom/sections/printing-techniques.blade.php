    <!-- ========================================================
         SECTION 4: TEKNIK SABLON & BORDIR (BG-WHITE)
         ======================================================== -->
    <section class="py-12 lg:py-16 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-8 lg:mb-10">
                <span class="eyebrow-std mb-3">
                    <span class="dot"></span>
                    TEKNOLOGI SABLON &amp; BORDIR
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                    Pilihan Teknik Sablon Kaos Custom Berkualitas
                </h2>
                <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
            </div>

            @php
                $techniques = [
                    [
                        'title' => 'Plastisol',
                        'img' => 'assets/images/produksi-kaos-custom/sablon-plastisol.webp',
                        'w' => 750,
                        'h' => 564,
                        'alt' => 'Hasil sablon plastisol warna pekat dan detail presisi pada kaos custom ZIPZAP',
                        'desc' => 'Karakter tinta berbasis minyak, warna pekat tahan lama, detail presisi, dan daya rekat sangat kuat.',
                    ],
                    [
                        'title' => 'Rubber',
                        'img' => 'assets/images/produksi-kaos-custom/sablon-rubber.webp',
                        'w' => 860,
                        'h' => 786,
                        'alt' => 'Hasil sablon rubber elastis dan lembut pada kaos custom ZIPZAP',
                        'desc' => 'Tinta water-based elastis yang menyatu lembut dengan pori kain, sangat fleksibel dan nyaman dipakai.',
                    ],
                    [
                        'title' => 'DTF (Direct to Film)',
                        'img' => 'assets/images/produksi-kaos-custom/sablon-dtf.webp',
                        'w' => 1500,
                        'h' => 1000,
                        'alt' => 'Hasil sablon DTF gradasi warna kompleks beresolusi tinggi pada kaos ZIPZAP',
                        'desc' => 'Teknologi digital modern untuk mencetak gradasi warna kompleks, foto, dan desain raster beresolusi tinggi.',
                    ],
                    [
                        'title' => 'Bordir Komputer',
                        'img' => 'assets/images/produksi-kaos-custom/sablon-bordir.webp',
                        'w' => 860,
                        'h' => 786,
                        'alt' => 'Hasil bordir komputer kerapatan benang tinggi dan timbul elegan pada seragam ZIPZAP',
                        'desc' => 'Kerapatan benang tinggi dengan jarum multi-head otomatis, hasil timbul elegan dan kokoh untuk seragam korporat.',
                    ],
                    [
                        'title' => 'Discharge',
                        'img' => 'assets/images/produksi-kaos-custom/sablon-discharge.webp',
                        'w' => 860,
                        'h' => 786,
                        'alt' => 'Hasil sablon discharge cabut warna menyatu rata dengan kain kaos ZIPZAP',
                        'desc' => 'Teknik cabut warna kain yang menghasilkan cetakan menyatu rata tanpa tekstur sablon, terasa adem alami.',
                    ],
                ];
            @endphp

            <!-- Grid 5 Teknik Sablon & Bordir -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-5">
                @foreach ($techniques as $item)
                    <div class="bg-slate-50 rounded-2xl p-4 border border-gray-100 hover:border-brand-red hover:bg-white hover:shadow-xl transition-all duration-300 group">
                        <div class="aspect-[4/3] rounded-xl overflow-hidden mb-4 bg-gray-200">
                            <img width="{{ $item['w'] }}" height="{{ $item['h'] }}" loading="lazy" src="{{ asset($item['img']) }}" alt="{{ $item['alt'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>
                        <h3 class="text-base font-bold text-gray-900 group-hover:text-brand-red transition-colors mb-1">
                            {{ $item['title'] }}
                        </h3>
                        <p class="text-xs text-gray-500 leading-relaxed text-left sm:text-justify sm:hyphens-auto">
                            {{ $item['desc'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
