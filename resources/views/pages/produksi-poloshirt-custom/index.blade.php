@extends('components.layouts.frontend')

@section('light_hero', '1')
@section('title', $settings['seo_product_polo_title'] ?? 'Kaos Polo Custom Berkualitas untuk Perusahaan | ZIPZAP')
@section('og_image', asset('assets/images/og/og-layanan-produksi-polo-shirt-custom.webp'))
@section('meta_description', $settings['seo_product_polo_description'] ??
    'Produksi kaos polo custom berkualitas di ZIPZAP. Tersedia berbagai model, pilihan bahan, bordir, dan sablon untuk kebutuhan seragam perusahaan.')
@section('meta_keywords', 'produksi polo shirt custom, konveksi polo shirt, vendor polo shirt, bikin wangki bordir, polo shirt seragam')

@push('meta')
@php
    $currentUrl = url()->current();
    $itemListElements = [];
    foreach($products as $index => $item) {
        $itemListElements[] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'url' => route('product.show', [$category->public_slug ?? 'produksi-kaos-polo', $item->slug]),
            'name' => strip_tags($item->title)
        ];
    }
    $schemaPolo = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'CollectionPage',
                '@id' => $currentUrl . '#webpage',
                'url' => $currentUrl,
                'name' => 'Katalog Produksi ' . ($category->name ?? 'Polo Shirt') . ' - Konveksi Jakarta',
                'keywords' => 'produksi polo shirt custom, konveksi polo shirt, bordir polo shirt, vendor polo shirt',
                'isPartOf' => [ '@id' => 'https://konveksijakarta.co.id/#website' ],
                'mainEntity' => [ '@id' => $currentUrl . '#itemlist' ]
            ],
            [
                '@type' => 'ItemList',
                '@id' => $currentUrl . '#itemlist',
                'itemListElement' => $itemListElements
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
@endphp
<script type="application/ld+json">
{!! $schemaPolo !!}
</script>
@endpush

@push('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
    @keyframes poloMarqueeLeft {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .animate-polo-marquee {
        display: flex;
        width: max-content;
        animation: poloMarqueeLeft 24s linear infinite;
        will-change: transform;
    }
    .animate-polo-marquee:hover {
        animation-play-state: paused;
    }

    /* Swiper Coverflow Galeri Polo Klien */
    .polo-coverflow-swiper {
        width: 100%;
        height: 410px;
        padding-top: 12px !important;
        padding-bottom: 52px !important;
    }

    .polo-coverflow-swiper .swiper-slide {
        width: 260px;
        height: 340px;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 14px 32px rgba(17, 24, 39, 0.16);
    }

    @media (min-width: 768px) {
        .polo-coverflow-swiper .swiper-slide {
            width: 300px;
            height: 355px;
        }
    }

    .polo-coverflow-swiper .swiper-pagination-bullet {
        background-color: #cbd5e1;
        opacity: 1;
        transition: all 0.25s ease;
    }

    .polo-coverflow-swiper .swiper-pagination-bullet-active {
        background-color: #EB1B21 !important;
        width: 22px;
        border-radius: 9999px;
    }

    .polo-coverflow-swiper .swiper-button-prev,
    .polo-coverflow-swiper .swiper-button-next {
        width: 42px;
        height: 42px;
        border-radius: 9999px;
        background-color: rgba(255, 255, 255, 0.92);
        border: 1px solid #fecaca;
        box-shadow: 0 8px 20px rgba(17, 24, 39, 0.12);
        transition: all 0.25s ease;
    }

    .polo-coverflow-swiper .swiper-button-prev:hover,
    .polo-coverflow-swiper .swiper-button-next:hover {
        background-color: #EB1B21;
        color: #ffffff !important;
        border-color: #EB1B21;
    }

    .polo-coverflow-swiper .swiper-button-prev::after,
    .polo-coverflow-swiper .swiper-button-next::after {
        font-size: 15px;
        font-weight: 800;
    }
</style>
@endpush

@section('content')
@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waDefaultMessage = urlencode('Halo PT ZIPZAP GARMENT, saya ingin konsultasi pemesanan polo shirt korporat skala besar.');
    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . $waDefaultMessage;

    // Client logos for Hero Trust Bar
    $clientList = [
        (object)['name' => 'BCA', 'logo' => 'clients/1jL6tWKdGTvZLbvypenUW3dlOatbiWIF0rzGzcN0.webp'],
        (object)['name' => 'Mandiri', 'logo' => 'clients/GrmCtZgaTGdhmIG5SCS70uJS2VNJIaFXt8g7JuVg.webp'],
        (object)['name' => 'Shopee', 'logo' => 'clients/ZC79MBWCgghkSpJo1pShnyvFt5OgogMBCxssl4ab.webp'],
        (object)['name' => 'Benyu', 'logo' => 'clients/kia1fzKWskcKaWCOIaB7vwxQ05fIgoIgpVtvrb58.webp'],
        (object)['name' => 'Astra', 'logo' => 'clients/vEyum4dvRtxD9vjVG64L51nRMzVdnlpylAGGQmh2.webp'],
        (object)['name' => 'HP', 'logo' => 'clients/pYfl021FliFZ9GVT1xFQ9kIsl0xZgFOCwiIRkQFC.webp'],
        (object)['name' => 'PLN', 'logo' => 'clients/pln.webp'],
        (object)['name' => 'Adaro', 'logo' => 'clients/Zl6nRhF00o4rsDtREFp8NjWBWCeDwQCcCj3vMnFm.webp'],
    ];
@endphp

    @include('pages.produksi-poloshirt-custom.sections.hero')
    @include('pages.produksi-poloshirt-custom.sections.models')
    @include('pages.produksi-poloshirt-custom.sections.materials')
    @include('pages.produksi-poloshirt-custom.sections.features')
    @include('pages.produksi-poloshirt-custom.sections.production-flow')
    @include('pages.produksi-poloshirt-custom.sections.gallery')
    @include('pages.produksi-poloshirt-custom.sections.pricing')
    @include('pages.produksi-poloshirt-custom.sections.faq')
    @include('components.shared.ready-production')

@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const swiperEl = document.querySelector('.polo-coverflow-swiper');
        if (!swiperEl) return;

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
    });
</script>
@endpush
