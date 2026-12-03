    <!-- ========================================================
         SECTION 6: GALERI POLO KLIEN (SWIPER 3D COVERFLOW)
         ======================================================== -->
    @php
        $galeriPolo = $galeriPolo ?? [
            [
                'src' => asset('storage/site-assets/' . rawurlencode('poloshirt seragam perusahaan lintec.webp')),
                'alt' => 'Polo Shirt Seragam Perusahaan PT Lintec Indonesia',
                'caption' => 'PT Lintec Indonesia — Polo Lacoste Hitam List Oranye',
            ],
            [
                'src' => asset('storage/site-assets/' . rawurlencode('poloshirt seragam kantor ormat.webp')),
                'alt' => 'Polo Shirt Seragam Kantor PT Ormat',
                'caption' => 'PT Ormat — Polo Navy Bordir Komputer',
            ],
            [
                'src' => asset('storage/site-assets/' . rawurlencode('poloshirt seragam kantor sicer.webp')),
                'alt' => 'Polo Shirt Seragam Kantor Sicer Indonesia',
                'caption' => 'Sicer Indonesia — Polo Putih List Kerah Merah',
            ],
            [
                'src' => asset('storage/site-assets/' . rawurlencode('poloshirt seragam bank bca.webp')),
                'alt' => 'Polo Shirt Seragam Bakti BCA',
                'caption' => 'Bakti BCA — Polo Lengan Panjang Kombinasi Batik',
            ],
            [
                'src' => asset('storage/site-assets/produk-polo1.jpeg'),
                'alt' => 'Polo Shirt Seragam Medical Clinic PT GPM',
                'caption' => 'Medical Clinic PT GPM — Polo Maroon Kerah Kontras',
            ],
            [
                'src' => asset('storage/site-assets/produk-polo2.jpeg'),
                'alt' => 'Polo Shirt Custom Two-Tone PT Goodhope',
                'caption' => 'PT Goodhope — Polo Custom Two-Tone Diagonal',
            ],
            [
                'src' => asset('storage/site-assets/produk-polo3.jpeg'),
                'alt' => 'Polo Shirt Kombinasi 3 Warna JIC',
                'caption' => 'Seragam Korporat — Polo Lengan Panjang 3 Warna',
            ],
        ];
    @endphp
    <section id="galeri-polo-klien" class="w-full overflow-hidden bg-gradient-to-b from-[#FFF5F5]/75 via-white to-[#FFF5F5]/75 py-14 lg:py-20 relative border-t border-gray-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8 lg:mb-10 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-red-50 text-brand-red text-xs font-extrabold tracking-[0.18em] uppercase mb-3 border border-red-200/80 shadow-xs">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
                GALERI POLO KLIEN
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-neutral-900 tracking-tight">
                Hasil Produksi <span class="text-brand-red">Kaos Polo Custom ZIPZAP</span>
            </h2>
            <div class="mt-4 h-1.5 w-24 bg-gradient-to-r from-transparent via-brand-red to-transparent mx-auto rounded-full"></div>
        </div>

        <div class="swiper polo-coverflow-swiper px-4">
            <div class="swiper-wrapper">
                @foreach ($galeriPolo as $item)
                    <div class="swiper-slide group relative bg-white border border-gray-200/80">
                        <img
                            src="{{ $item['src'] }}"
                            alt="{{ $item['alt'] }}"
                            class="h-full w-full object-cover object-top transition-transform duration-500 group-hover:scale-105"
                            loading="lazy"
                            decoding="async"
                        />
                        @if (!empty($item['caption']))
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 via-black/45 to-transparent p-4 text-white">
                                <p class="text-xs sm:text-sm font-bold leading-snug">{{ $item['caption'] }}</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev !text-red-700"></div>
            <div class="swiper-button-next !text-red-700"></div>
        </div>
    </section>
