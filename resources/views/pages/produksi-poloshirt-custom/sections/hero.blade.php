@php
    $poloSlides = [
        [
            'img' => asset('assets/images/katalog/konveksi-kemeja-seragam-kantor-zipzap.webp'),
            'thumb' => asset('assets/images/katalog/konveksi-kemeja-seragam-kantor-zipzap-160.webp'),
            'alt' => 'Konveksi Kemeja Seragam Kantor ZIPZAP',
            'avatar' => asset('assets/images/produksi-poloshirt-custom/about-hero-team.webp'),
            'comment' => 'Bahan Lacoste-nya adem dan bordir logo perusahaan kami sangat rapi. Pengiriman tepat waktu!',
        ],
        [
            'img' => asset('assets/images/katalog/poloshirt-seragam-bank-bca.webp'),
            'thumb' => asset('assets/images/katalog/poloshirt-seragam-bank-bca-160.webp'),
            'alt' => 'Polo Shirt Seragam Bank BCA ZIPZAP',
            'avatar' => asset('assets/images/produksi-poloshirt-custom/about-hero-workshop.webp'),
            'comment' => 'Sudah 3 kali repeat order seragam polo kantor di Zipzap, kualitas jahitan dan bordir selalu konsisten.',
        ],
        [
            'img' => asset('assets/images/katalog/konveksi-jersey-custom-zipzap.webp'),
            'thumb' => asset('assets/images/katalog/konveksi-jersey-custom-zipzap-160.webp'),
            'alt' => 'Konveksi Jersey Custom ZIPZAP',
            'avatar' => asset('assets/images/produksi-poloshirt-custom/about-hero-team.webp'),
            'comment' => 'Kombinasi warna seragam sesuai brand guideline perusahaan kami. Sangat direkomendasikan!',
        ],
        [
            'img' => asset('assets/images/katalog/poloshirt-seragam-kantor-ormat.webp'),
            'thumb' => asset('assets/images/katalog/poloshirt-seragam-kantor-ormat-160.webp'),
            'alt' => 'Polo Shirt Seragam Kantor Ormat ZIPZAP',
            'avatar' => asset('assets/images/produksi-poloshirt-custom/about-hero-workshop.webp'),
            'comment' => 'Pelayanan CS sangat responsif dari konsultasi bahan sampai barang diterima oleh tim kami.',
        ],
    ];
@endphp

@push('meta')
<link rel="preload" as="image" type="image/webp" href="{{ $poloSlides[0]['img'] }}" fetchpriority="high">
@endpush

<section id="polo-hero"
         x-data="{
             active: 0,
             slides: {{ \Illuminate\Support\Js::from($poloSlides) }},
             init() {
                 setInterval(() => {
                     this.active = (this.active + 1) % this.slides.length;
                 }, 3500);
             }
         }"
         class="hero-standard relative w-full overflow-hidden bg-white pt-20 pb-8 sm:pt-28 sm:pb-14 lg:min-h-[88vh] lg:flex lg:items-center">
    <div class="w-full mx-auto flex max-w-7xl flex-col gap-6 sm:gap-10 lg:gap-12 px-4 sm:px-6 lg:px-8">

        <!-- Top Row: Copy + Main Image -->
        <div class="grid grid-cols-1 items-center gap-6 sm:gap-10 lg:grid-cols-5">
            <div class="flex flex-col justify-center gap-5 lg:col-span-3 text-left items-start">
                <span class="eyebrow-std">
                    <span class="dot"></span>
                    PRODUKSI KAOS POLO CUSTOM
                </span>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#111827] leading-[1.12] tracking-tight text-left">
                    Kaos Polo Custom Berkualitas untuk <span class="text-brand-red">Kebutuhan Bisnis Anda</span>
                </h1>

                <p class="max-w-xl text-base sm:text-lg text-gray-600 leading-relaxed text-left">
                    Produksi kaos polo custom dengan pilihan model, bahan, dan detail desain sesuai identitas perusahaan Anda. Didukung proses produksi profesional untuk hasil yang nyaman, rapi, dan berkualitas.
                </p>

                <div class="flex flex-wrap items-center justify-start gap-3.5 mt-2">
                    <a href="#model-polo"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border-2 border-gray-900 bg-white px-6 py-3 text-sm font-bold text-gray-900 transition-all hover:bg-gray-900 hover:text-white">
                        <span>Lihat Model Polo</span>
                        <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-gray-900 text-white text-[10px]">
                            <i class="fa-solid fa-chevron-right"></i>
                        </span>
                    </a>
                </div>

                <!-- 4 Stats with Dividers -->
                <div class="mt-4 pt-4 sm:mt-8 sm:pt-6 border-t border-gray-200/80 grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 w-full max-w-2xl">
                    <div>
                        <p class="text-xl sm:text-2xl font-black text-gray-900 leading-none">1.020+</p>
                        <p class="mt-1.5 text-xs text-gray-500">Ulasan Google</p>
                    </div>
                    <div class="sm:border-l sm:border-gray-200 sm:pl-4">
                        <p class="text-xl sm:text-2xl font-black text-gray-900 leading-none">3.000+</p>
                        <p class="mt-1.5 text-xs text-gray-500">Mitra Perusahaan</p>
                    </div>
                    <div class="sm:border-l sm:border-gray-200 sm:pl-4">
                        <p class="text-xl sm:text-2xl font-black text-gray-900 leading-none">300.000+</p>
                        <p class="mt-1.5 text-xs text-gray-500">Seragam Diproduksi</p>
                    </div>
                    <div class="sm:border-l sm:border-gray-200 sm:pl-4">
                        <p class="text-xl sm:text-2xl font-black text-gray-900 leading-none">10+</p>
                        <p class="mt-1.5 text-xs text-gray-500">Tahun Pengalaman</p>
                    </div>
                </div>
            </div>

            <!-- Main Active Slide Image -->
            <div class="lg:col-span-2 flex items-center justify-center">
                <div class="relative w-full max-w-sm aspect-square rounded-3xl overflow-hidden bg-slate-50 border border-gray-100 shadow-xl p-3">
                    <img width="800" height="800" loading="eager" fetchpriority="high" :src="slides[active].img"
                         :alt="slides[active].alt"
                         src="{{ $poloSlides[0]['img'] }}"
                         alt="{{ $poloSlides[0]['alt'] }}"
                         class="w-full h-full object-contain rounded-2xl transition-all duration-300">
                </div>
            </div>
        </div>

        <!-- Bottom Row: Thumbnails + Synced Testimonial -->
        <div class="grid grid-cols-1 items-center gap-5 sm:gap-8 lg:gap-10 lg:grid-cols-5">
            <!-- Thumbnail Selector -->
            <div class="lg:col-span-3 grid grid-cols-4 gap-2.5 sm:gap-4">
                @foreach ($poloSlides as $index => $slide)
                    <button type="button"
                            @click="active = {{ $index }}"
                            class="relative flex h-16 sm:h-24 items-center justify-center rounded-xl sm:rounded-2xl p-1 sm:p-2 transition-all focus:outline-none">
                        <div class="hidden sm:flex absolute bottom-0 inset-x-0 justify-center pointer-events-none"
                             :class="active === {{ $index }} ? 'text-brand-red' : 'text-gray-200'">
                            <svg width="150" height="84" viewBox="0 0 161 92" fill="none" aria-hidden="true">
                                <path d="M0.682517 80.6118L0.501193 39.6946C0.480127 34.9409 3.80852 30.8294 8.46241 29.8603L148.426 0.713985C154.636 -0.579105 160.465 4.16121 160.465 10.504V80.7397C160.465 86.2674 155.98 90.7465 150.453 90.7397L10.6701 90.5674C5.16936 90.5607 0.706893 86.1125 0.682517 80.6118Z" stroke="currentColor" stroke-width="1.5"/>
                            </svg>
                        </div>
                        <img loading="lazy" src="{{ $slide['img'] }}"
                             alt="{{ $slide['alt'] }}"
                             decoding="async"
                             :class="active === {{ $index }} ? 'ring-2 ring-brand-red sm:ring-0' : 'opacity-75 sm:opacity-100'"
                             class="relative z-10 h-14 w-14 sm:h-20 sm:w-20 rounded-xl object-cover shadow-sm transition-all">
                    </button>
                @endforeach
            </div>

            <!-- Synced Customer Comment -->
            <div class="lg:col-span-2 flex items-center gap-4 rounded-2xl bg-slate-50/80 p-5 border border-gray-100">
                <img loading="lazy" width="160" height="160" :src="slides[active].avatar"
                     src="{{ $poloSlides[0]['avatar'] }}"
                     alt="Klien Zipzap"
                     class="h-11 w-11 shrink-0 rounded-full object-cover border-2 border-white shadow-md">
                <div class="hidden sm:block h-8 w-0.5 shrink-0 rounded-full bg-brand-red"></div>
                <p class="text-sm text-gray-700 leading-relaxed" x-text="slides[active].comment">
                    {{ $poloSlides[0]['comment'] }}
                </p>
            </div>
        </div>

    </div>
</section>
