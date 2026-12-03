    <!-- ========================================================
         SECTION 2: PILIHAN MODEL POLO TERBAIK (BG-WHITE)
         ======================================================== -->
    @php
        if (isset($products) && $products->isNotEmpty()) {
            $poloModels = $products->values()->map(function ($product, $index) {
                $specs = is_array($product->specs) ? $product->specs : [];
                return [
                    'num' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                    'title' => $product->title,
                    'tag' => $index === 0 ? 'Best Seller' : 'Custom',
                    'tag_dark' => $index % 2 === 1,
                    'spec' => $specs[0] ?? 'Custom Spesifikasi',
                    'image' => $product->image ? asset('storage/' . $product->image) : asset('storage/site-assets/model-polo-klasik.jpg'),
                    'desc' => $product->short_description ?: \Illuminate\Support\Str::limit(strip_tags($product->description ?? ''), 110),
                    'wa_text' => 'Halo PT ZIPZAP GARMENT, saya tertarik memesan ' . $product->title . '.',
                ];
            })->toArray();
        } else {
            $poloModels = [
            [
                'num' => '01',
                'title' => 'Polo Klasik',
                'tag' => 'Best Seller',
                'tag_dark' => false,
                'spec' => 'Placket 2–3 Kancing',
                'image' => asset('storage/site-assets/model-polo-klasik.jpg'),
                'desc' => 'Untuk acara semi-formal & promosi, placket standar 2–3 kancing, rib kerah warna senada.',
                'wa_text' => 'Halo PT ZIPZAP GARMENT, saya tertarik memesan Polo Klasik.',
            ],
            [
                'num' => '02',
                'title' => 'Polo Raglan',
                'tag' => 'Two-Tone Cut',
                'tag_dark' => true,
                'spec' => 'Potongan Serong',
                'image' => asset('storage/site-assets/model-polo-raglan.jpg'),
                'desc' => 'Potongan serong dari kerah ke ketiak, variasi dua warna aktif berkesan dinamis & modern.',
                'wa_text' => 'Halo PT ZIPZAP GARMENT, saya tertarik memesan Polo Raglan.',
            ],
            [
                'num' => '03',
                'title' => 'Polo Kombinasi',
                'tag' => 'Custom Warna',
                'tag_dark' => false,
                'spec' => '2–3 Warna Identitas',
                'image' => asset('storage/site-assets/model-polo-kombinasi.jpg'),
                'desc' => 'Perpaduan 2–3 warna custom, list kancing senada, aksen modern untuk identitas perusahaan.',
                'wa_text' => 'Halo PT ZIPZAP GARMENT, saya tertarik memesan Polo Kombinasi.',
            ],
            [
                'num' => '04',
                'title' => 'Polo Sport',
                'tag' => 'Active Wear',
                'tag_dark' => true,
                'spec' => 'Panel Samping Atletis',
                'image' => asset('storage/site-assets/model-polo-sport.jpg'),
                'desc' => 'Desain sporty dengan aksen panel samping, bahan dryfit/lacoste sport adem & elastis.',
                'wa_text' => 'Halo PT ZIPZAP GARMENT, saya tertarik memesan Polo Sport.',
            ],
            [
                'num' => '05',
                'title' => 'Polo Panjang',
                'tag' => 'Full Sleeve',
                'tag_dark' => false,
                'spec' => 'Manset Rib Rapi',
                'image' => asset('storage/site-assets/model-polo-panjang.jpg'),
                'desc' => 'Polo shirt lengan panjang premium, proteksi cuaca, cocok untuk lapangan & seragam hijabi.',
                'wa_text' => 'Halo PT ZIPZAP GARMENT, saya tertarik memesan Polo Lengan Panjang.',
            ],
        ];
        }
    @endphp
    <section id="model-polo" class="py-14 lg:py-20 bg-gradient-to-b from-white via-[#FFF5F5]/65 to-white relative overflow-hidden">
        <!-- Dekorasi Ambient Halus -->
        <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[560px] h-[220px] bg-red-500/5 blur-3xl rounded-full"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <!-- Header Section -->
            <div class="text-center max-w-3xl mx-auto mb-10 lg:mb-12">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-lightRed text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3.5 border border-red-200/80 shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
                    KATALOG MODEL
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight leading-tight">
                    Berbagai Model Kaos Polo Custom <span class="text-brand-red">Sesuai Kebutuhan</span>
                </h2>
                <div class="mt-4 h-1.5 w-24 bg-gradient-to-r from-transparent via-brand-red to-transparent mx-auto rounded-full"></div>
            </div>

            <!-- Grid 5 Model Polo Shirt -->
            <style>
                @media (max-width: 639px) {
                    #polo-models-grid > div {
                        min-width: 78vw !important;
                        max-width: 300px !important;
                        flex-shrink: 0 !important;
                    }
                }
            </style>
            <div id="polo-models-grid" class="flex overflow-x-auto snap-x snap-mandatory gap-4 pb-4 -mx-4 px-4 sm:mx-0 sm:px-0 sm:pb-0 sm:grid sm:grid-cols-2 lg:grid-cols-5 sm:gap-6 sm:overflow-visible [&>*]:snap-center">
                @foreach($poloModels as $model)
                    <div class="group bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <!-- Bar Aksen Gradien Atas -->
                            <div class="h-1 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>

                            <!-- Area Visual Studio Polo -->
                            <div class="relative aspect-[4/5] bg-[#f6f6f6] overflow-hidden">
                                <img src="{{ $model['image'] }}"
                                     alt="{{ $model['title'] }}"
                                     class="w-full h-full object-cover object-center scale-[1.03] group-hover:scale-110 transition-transform duration-500"
                                     loading="lazy"
                                     decoding="async">

                                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-black/10 to-transparent"></div>

                                <!-- Tag Fitur di Kiri Atas -->
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider shadow-sm {{ $model['tag_dark'] ? 'bg-neutral-900 text-white' : 'bg-brand-red text-white' }}">
                                    {{ $model['tag'] }}
                                </span>

                                <!-- Nomor Model di Kanan Atas -->
                                <span class="absolute top-3 right-3 w-7 h-7 rounded-full bg-white/90 backdrop-blur-xs border border-gray-200/80 text-[10px] font-extrabold text-gray-700 flex items-center justify-center shadow-xs">
                                    {{ $model['num'] }}
                                </span>
                            </div>

                            <div class="p-4 sm:p-5 pb-3">
                                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-brand-red uppercase tracking-wider">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                                    {{ $model['spec'] }}
                                </span>
                                <h3 class="mt-1 text-base sm:text-lg font-extrabold text-gray-900 group-hover:text-brand-red transition-colors">
                                    {{ $model['title'] }}
                                </h3>
                                <p class="mt-1.5 text-xs text-gray-600 leading-relaxed text-justify hyphens-auto">
                                    {{ $model['desc'] }}
                                </p>
                            </div>
                        </div>

                        <div class="px-4 sm:px-5 pb-4 sm:pb-5 pt-2">
                            <a href="{{ $waUrl }}&text={{ urlencode($model['wa_text']) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl bg-slate-100 group-hover:bg-gradient-to-r group-hover:from-brand-red group-hover:to-brand-darkRed text-gray-800 group-hover:text-white text-xs font-extrabold transition-all shadow-xs group-hover:shadow-red-soft">
                                <span>Pilih Model</span>
                                <i class="fa-solid fa-arrow-right text-[11px] group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
