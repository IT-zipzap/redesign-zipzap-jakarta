@extends('layout.frontend')

@section('light_hero', '1')
@section('title', $settings['seo_product_kaos_title'] ?? 'Produksi Kaos Custom Skala Besar untuk Korporat & Event - PT ZIPZAP GARMENT')
@section('meta_description', $settings['seo_product_kaos_description'] ?? 'Mitra konveksi kaos custom skala besar di Jakarta untuk perusahaan, event, dan brand. Bahan premium Cotton Combed 24s/30s, sablon DTF & Plastisol bergaransi tepat waktu.')
@section('meta_keywords', 'produksi kaos custom, konveksi kaos jakarta, vendor kaos sablon, bikin kaos partai besar, kaos event perusahaan')

@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waDefaultMessage = urlencode('Halo PT ZIPZAP GARMENT, saya ingin konsultasi pemesanan kaos custom skala besar.');
    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . $waDefaultMessage;
@endphp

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

    @if (request('hero') === 'kaos-3')
        @include('frontend.product.kaos.partials.hero-3')
    @elseif (request('hero') === 'kaos-2')
        @include('frontend.product.kaos.partials.hero-2')
    @elseif (request('hero') === 'kaos-1')
        @include('frontend.product.kaos.partials.hero-kaos-1')
    @elseif (request('hero') === 'alt')
        @include('frontend.product.kaos.partials.hero-alt')
    @else
        @include('frontend.product.kaos.partials.hero')
    @endif
    @include('frontend.product.kaos.partials.models')
    @include('frontend.product.kaos.partials.materials')
    @include('frontend.product.kaos.partials.printing-techniques')
    @include('frontend.product.kaos.partials.gallery')
    @include('frontend.product.kaos.partials.pricing')
    @include('frontend.product.kaos.partials.production-flow')
    @include('frontend.product.kaos.partials.faq')
    @include('frontend.product.kaos.partials.cta-banner')

@endsection
