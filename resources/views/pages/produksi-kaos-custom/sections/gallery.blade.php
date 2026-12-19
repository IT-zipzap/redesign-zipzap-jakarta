@push('css')
<link rel="stylesheet" href="{{ asset('css/swiper-bundle.min.css') }}" media="print" onload="this.media='all'">
<noscript><link rel="stylesheet" href="{{ asset('css/swiper-bundle.min.css') }}"></noscript>
<style>
    .polo-coverflow-swiper {
        width: 100%;
        padding-top: 20px;
        padding-bottom: 52px;
    }
    .polo-coverflow-swiper .swiper-slide {
        width: 280px;
        height: 360px;
        border-radius: 1.5rem;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 18px 40px -16px rgba(15, 23, 42, 0.25);
    }
    @media (min-width: 640px) {
        .polo-coverflow-swiper .swiper-slide {
            width: 320px;
            height: 410px;
        }
    }
    .polo-coverflow-swiper .swiper-pagination-bullet {
        background: #d1d5db;
        opacity: 1;
        width: 8px;
        height: 8px;
        transition: all 0.25s ease;
    }
    .polo-coverflow-swiper .swiper-pagination-bullet-active {
        background: #eb1b21;
        width: 22px;
        border-radius: 999px;
    }
    .polo-coverflow-swiper .swiper-button-prev,
    .polo-coverflow-swiper .swiper-button-next {
        width: 42px;
        height: 42px;
        border-radius: 9999px;
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid #fecaca;
        color: #eb1b21;
        box-shadow: 0 10px 25px -8px rgba(15, 23, 42, 0.25);
        transition: all 0.2s ease;
    }
    .polo-coverflow-swiper .swiper-button-prev:hover,
    .polo-coverflow-swiper .swiper-button-next:hover {
        background: #eb1b21;
        color: #ffffff;
        border-color: #eb1b21;
    }
    .polo-coverflow-swiper .swiper-button-prev::after,
    .polo-coverflow-swiper .swiper-button-next::after {
        font-size: 14px;
        font-weight: 900;
    }
</style>
@endpush

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const swiperEl = document.querySelector('.polo-coverflow-swiper');
        if (!swiperEl) return;

        function initSwiper() {
            new Swiper(swiperEl, {
                effect: 'coverflow',
                grabCursor: true,
                centeredSlides: true,
                slidesPerView: 'auto',
                loop: true,
                autoplay: {
                    delay: 2000,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                },
                coverflowEffect: {
                    rotate: 35,
                    stretch: 0,
                    depth: 100,
                    modifier: 1,
                    slideShadows: true,
                },
                pagination: {
                    el: '.polo-coverflow-swiper .swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.polo-coverflow-swiper .swiper-button-next',
                    prevEl: '.polo-coverflow-swiper .swiper-button-prev',
                },
            });
        }

        function loadSwiper() {
            if (window.Swiper) return initSwiper();
            const script = document.createElement('script');
            script.src = "{{ asset('js/swiper-bundle.min.js') }}";
            script.onload = initSwiper;
            document.head.appendChild(script);
        }

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(function (entries, obs) {
                if (entries.some(function (entry) { return entry.isIntersecting; })) {
                    obs.disconnect();
                    loadSwiper();
                }
            }, { rootMargin: '400px 0px' });
            observer.observe(swiperEl);
        } else {
            loadSwiper();
        }
    });
</script>
@endpush

    <!-- ========================================================
         SECTION 6: GALERI KAOS KLIEN (SWIPER 3D COVERFLOW)
         ======================================================== -->
    @php
        $galeriPolo = $galeriPolo ?? [
            [
                'src' => asset('assets/images/produksi-kaos-custom/kaos-custom-perusahaan-cotton-combed-zipzap.webp'),
                'alt' => 'Hasil Produksi Kaos Custom ZIPZAP',
                'caption' => 'Kaos Custom Perusahaan — Cotton Combed Premium',
            ],
            [
                'src' => asset('assets/images/produksi-kaos-custom/kaos-custom-event-gathering-sablon-zipzap.webp'),
                'alt' => 'Hasil Produksi Kaos Event & Komunitas ZIPZAP',
                'caption' => 'Kaos Custom Event & Gathering — Sablon Presisi',
            ],
            [
                'src' => asset('assets/images/produksi-kaos-custom/kaos-seragam-tim-jahitan-rantai-zipzap.webp'),
                'alt' => 'Hasil Produksi Kaos Seragam Kantor ZIPZAP',
                'caption' => 'Kaos Seragam Tim — Jahitan Rantai Standar Distro',
            ],
            [
                'src' => asset('assets/images/produksi-kaos-custom/kaos-merchandise-brand-cotton-combed-zipzap.webp'),
                'alt' => 'Hasil Produksi Kaos Merchandise ZIPZAP',
                'caption' => 'Kaos Merchandise Brand — Bahan Adem & Nyaman',
            ],
            [
                'src' => asset('assets/images/produksi-kaos-custom/konveksi-rompi-seragam-kerja-zipzap.webp'),
                'alt' => 'Hasil Produksi Seragam Kerja ZIPZAP',
                'caption' => 'Seragam Kerja Lapangan & Komunitas ZIPZAP',
            ],
            [
                'src' => asset('assets/images/produksi-kaos-custom/kaos-custom-perusahaan-cotton-combed-zipzap.webp'),
                'alt' => 'Kaos Custom Perusahaan ZIPZAP',
                'caption' => 'Kaos Custom Perusahaan — Cotton Combed 30s',
            ],
            [
                'src' => asset('assets/images/produksi-kaos-custom/kaos-custom-event-gathering-sablon-zipzap.webp'),
                'alt' => 'Kaos Custom Event ZIPZAP',
                'caption' => 'Kaos Custom Event — Sablon DTF & Plastisol',
            ],
        ];
    @endphp
    <section id="galeri-polo-klien" class="w-full overflow-hidden bg-gradient-to-b from-[#FFF5F5]/75 via-white to-[#FFF5F5]/75 py-14 lg:py-20 relative border-t border-gray-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8 lg:mb-10 text-center">
            <span class="eyebrow-std mb-3">
                <span class="dot"></span>
                GALERI KAOS KLIEN
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-neutral-900 tracking-tight">
                Hasil Produksi <span class="text-brand-red">Kaos Custom ZIPZAP</span>
            </h2>
                <div class="mt-4 h-1.5 w-24 bg-gradient-to-r from-transparent via-brand-red to-transparent mx-auto rounded-full"></div>
        </div>

        <div class="swiper polo-coverflow-swiper px-4">
            <div class="swiper-wrapper">
                @foreach (array_merge($galeriPolo, $galeriPolo) as $item)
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
