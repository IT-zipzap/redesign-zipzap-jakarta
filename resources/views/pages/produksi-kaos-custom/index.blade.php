@extends('components.layouts.frontend')

@section('light_hero', '1')
@section('title', $settings['seo_product_kaos_title'] ?? 'Kaos Custom Berkualitas untuk Bisnis & Komunitas | ZIPZAP')
@section('og_image', asset('assets/images/og/og-layanan-produksi-kaos-custom.webp'))
@section('meta_description', $settings['seo_product_kaos_description'] ?? 'Pesan kaos custom berkualitas di ZIPZAP. Tersedia pilihan bahan, model, dan teknik sablon untuk kebutuhan perusahaan, komunitas, dan event.')
@section('meta_keywords', 'produksi kaos custom, konveksi kaos jakarta, vendor kaos sablon, bikin kaos partai besar, kaos event perusahaan')

@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waDefaultMessage = urlencode('Halo PT ZIPZAP GARMENT, saya ingin konsultasi pemesanan kaos custom skala besar.');
    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . $waDefaultMessage;
@endphp

@push('meta')
@php
    $schemaKaos = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Service',
                '@id' => url()->current() . '#service',
                'name' => 'Jasa Produksi Kaos Custom',
                'serviceType' => 'Konveksi Kaos Custom & Sablon',
                'provider' => [
                    '@type' => 'Organization',
                    '@id' => 'https://konveksijakarta.co.id/#organization',
                    'name' => 'PT ZIPZAP GARMENT',
                    'url' => 'https://konveksijakarta.co.id',
                ],
                'areaServed' => [
                    '@type' => 'Country',
                    'name' => 'Indonesia',
                ],
                'description' => 'Pesan kaos custom berkualitas di ZIPZAP. Tersedia pilihan bahan Cotton Combed, model, dan teknik sablon untuk kebutuhan perusahaan, komunitas, dan event.',
                'url' => url()->current(),
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Produksi Kaos Custom', 'item' => url()->current()],
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($schemaKaos, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@push('css')
<style>
    .bg-dot-pattern {
        background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1.5px, transparent 1.5px);
        background-size: 24px 24px;
    }

    /* Infinite Seamless Marquee Slider Bergerak ke Samping Kiri */
    @keyframes clientMarqueeLeft {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(-50%);
        }
    }

    .animate-marquee-left {
        display: flex;
        width: max-content;
        animation: clientMarqueeLeft 28s linear infinite;
        will-change: transform;
    }

    .animate-marquee-left:hover {
        animation-play-state: paused;
    }

    /* Infinite Seamless Gallery Marquee Bergerak ke Kiri + Pause & Spotlight on Hover */
    .animate-gallery-marquee {
        display: flex;
        width: max-content;
        animation: clientMarqueeLeft 42s linear infinite;
        will-change: transform;
    }

    .animate-gallery-marquee:hover,
    .animate-gallery-marquee:focus-within {
        animation-play-state: paused;
    }

    .gallery-marquee-card {
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
    }

    .animate-gallery-marquee:hover .gallery-marquee-card:not(:hover) {
        opacity: 0.62;
        transform: scale(0.98);
    }

    /* Bouncy Spring Pop Transition untuk Baju Terpilih */
    .hanger-pop-transition {
        transition: transform 0.38s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.3s ease, opacity 0.3s ease;
        transform-origin: top center;
    }
</style>
@endpush

@section('content')

    @include('pages.produksi-kaos-custom.sections.hero')
    @include('pages.produksi-kaos-custom.sections.models')
    @include('pages.produksi-kaos-custom.sections.materials')
    @include('pages.produksi-kaos-custom.sections.printing-techniques')
    @include('pages.produksi-kaos-custom.sections.gallery')
    @include('pages.produksi-kaos-custom.sections.pricing')
    @include('pages.produksi-kaos-custom.sections.production-flow')
    @include('pages.produksi-kaos-custom.sections.faq')
    @include('components.shared.ready-production')

@endsection
