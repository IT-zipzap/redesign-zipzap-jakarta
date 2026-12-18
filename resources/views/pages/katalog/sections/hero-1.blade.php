@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    if (empty($waNumber)) {
        $waNumber = '6281911377827';
    }

    $katalogSlides = [
        [
            'img' => asset('assets/images/site-assets/' . rawurlencode('poloshirt-seragam-perusahaan-lintec.webp')),
            'alt' => 'Polo Shirt Lacoste Pique',
            'avatar' => asset('assets/images/katalog/about-hero-team.webp'),
            'comment' => 'Bahan Lacoste-nya adem dan bordir logo perusahaan kami sangat rapi. Pengiriman tepat waktu!',
        ],
        [
            'img' => asset('assets/images/katalog/kaos-hero-circle.webp'),
            'alt' => 'Kaos Cotton Combed 24s & 30s',
            'avatar' => asset('assets/images/katalog/about-hero-workshop.webp'),
            'comment' => 'Sudah 3 kali repeat order kaos event kantor di Zipzap, kualitas jahitan dan sablon selalu konsisten.',
        ],
        [
            'img' => asset('assets/images/katalog/folded-polo-stack.webp'),
            'alt' => 'Seragam Kerja & Gathering',
            'avatar' => asset('assets/images/katalog/about-hero-team.webp'),
            'comment' => 'Pelayanan CS sangat responsif dari konsultasi bahan sampai barang diterima oleh tim kami.',
        ],
        [
            'img' => asset('assets/images/katalog/hasil-produksi-polo-shirt-zipzap.webp'),
            'alt' => 'Polo Custom Two-Tone',
            'avatar' => asset('assets/images/katalog/about-hero-workshop.webp'),
            'comment' => 'Kombinasi warna seragam sesuai brand guideline perusahaan kami. Sangat direkomendasikan!',
        ],
    ];
@endphp

<section id="katalog-hero-1"
         x-data="{
             active: 0,
             slides: {{ \Illuminate\Support\Js::from($katalogSlides) }},
             init() {
                 setInterval(() => {
                     this.active = (this.active + 1) % this.slides.length;
                 }, 3500);
             }
         }"
         class="relative w-full overflow-hidden bg-white pt-28 pb-16 sm:pt-32 sm:pb-24">
    <div class="mx-auto flex max-w-7xl flex-col gap-12 px-4 sm:px-6 lg:px-8">

        <!-- Top Row: Copy + Main Image -->
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-5">
            <div class="flex flex-col justify-center gap-5 lg:col-span-3 text-left items-start">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#111827] leading-[1.12] tracking-tight text-left">
                    Katalog Produk <span class="text-brand-red">Konveksi Terbaik</span>
                </h1>

                <p class="max-w-xl text-base sm:text-lg text-gray-600 leading-relaxed text-left">
                    Temukan beragam pilihan kaos, polo shirt, kemeja, dan seragam kerja berkualitas tinggi dengan jahitan presisi untuk kebutuhan perusahaan Anda.
                </p>

                <div class="flex flex-wrap items-center justify-start gap-4 mt-2">
                    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Zipzap, saya ingin konsultasi pesanan katalog produk.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 rounded-full bg-brand-red px-7 py-3.5 text-sm font-bold text-white shadow-red-glow transition-all hover:bg-brand-darkRed hover:-translate-y-0.5">
                        <span>Pesan Sekarang</span>
                        
                    </a>
                    <a href="#katalog-produk"
                       class="inline-flex items-center gap-2 rounded-full bg-brand-lightRed px-7 py-3.5 text-sm font-bold text-brand-red transition-all hover:bg-brand-softRed">
                        <span>Lihat Katalog</span>
                    </a>
                </div>
            </div>

            <!-- Main Active Slide Image -->
            <div class="lg:col-span-2 flex items-center justify-center">
                <div class="relative w-full max-w-sm aspect-square rounded-3xl overflow-hidden bg-slate-50 border border-gray-100 shadow-xl p-3">
                    <img loading="eager" fetchpriority="high" :src="slides[active].img"
                         :alt="slides[active].alt"
                         src="{{ $katalogSlides[0]['img'] }}"
                         alt="{{ $katalogSlides[0]['alt'] }}"
                         class="w-full h-full object-cover rounded-2xl transition-all duration-300">
                </div>
            </div>
        </div>

        <!-- Bottom Row: Thumbnails + Synced Testimonial -->
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-5">
            <!-- Thumbnail Selector -->
            <div class="lg:col-span-3 grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach ($katalogSlides as $index => $slide)
                    <button type="button"
                            @click="active = {{ $index }}"
                            class="relative flex h-28 items-center justify-center rounded-2xl p-2 transition-all focus:outline-none">
                        <div class="absolute bottom-0 inset-x-0 flex justify-center pointer-events-none"
                             :class="active === {{ $index }} ? 'text-brand-red' : 'text-gray-200'">
                            <svg width="150" height="84" viewBox="0 0 161 92" fill="none" aria-hidden="true">
                                <path d="M0.682517 80.6118L0.501193 39.6946C0.480127 34.9409 3.80852 30.8294 8.46241 29.8603L148.426 0.713985C154.636 -0.579105 160.465 4.16121 160.465 10.504V80.7397C160.465 86.2674 155.98 90.7465 150.453 90.7397L10.6701 90.5674C5.16936 90.5607 0.706893 86.1125 0.682517 80.6118Z" stroke="currentColor" stroke-width="1.5"/>
                            </svg>
                        </div>
                        <img loading="eager" fetchpriority="high" src="{{ $slide['img'] }}"
                             alt="{{ $slide['alt'] }}"
                             decoding="async"
                             class="relative z-10 h-20 w-20 rounded-xl object-cover shadow-sm">
                    </button>
                @endforeach
            </div>

            <!-- Synced Customer Comment -->
            <div class="lg:col-span-2 flex items-center gap-4 rounded-2xl bg-slate-50/80 p-5 border border-gray-100">
                <img loading="eager" fetchpriority="high" :src="slides[active].avatar"
                     src="{{ $katalogSlides[0]['avatar'] }}"
                     alt="Klien Zipzap"
                     class="h-11 w-11 shrink-0 rounded-full object-cover border-2 border-white shadow-md">
                <div class="hidden sm:block h-8 w-0.5 shrink-0 rounded-full bg-brand-red"></div>
                <p class="text-sm text-gray-700 leading-relaxed" x-text="slides[active].comment">
                    {{ $katalogSlides[0]['comment'] }}
                </p>
            </div>
        </div>

    </div>
</section>
