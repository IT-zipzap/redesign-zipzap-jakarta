@extends('components.layouts.frontend')

@section('light_hero', '1')
@section('title', 'Cara Pemesanan Konveksi di ZIPZAP - Alur Produksi & Ketentuan')
@section('og_image', asset('assets/images/og/og-cara-pemesanan-zipzap.webp'))
@section('meta_description', 'Panduan cara pemesanan konveksi di ZIPZAP: konsultasi, sampel dan penawaran, produksi dan QC, packing, hingga pengiriman tepat waktu.')

@push('meta')
    @php
        $howToSchema = json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'HowTo',
            'name' => 'Cara Pemesanan Konveksi di ZIPZAP',
            'description' => 'Alur pemesanan konveksi kaos, polo, dan kemeja custom di ZIPZAP.',
            'step' => collect($steps)->map(fn ($step) => [
                '@type' => 'HowToStep',
                'position' => (int) $step['num'],
                'name' => $step['title'],
                'text' => $step['desc'],
            ])->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    @endphp
    <script type="application/ld+json">{!! $howToSchema !!}</script>
@endpush

@section('content')
    @php
        $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62' . substr($waNumber, 1);
        }
        $waUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode('Halo CV Zipzap Corporation, saya ingin konsultasi cara pemesanan konveksi.');
        $terms = [
            ['icon' => 'fa-cart-shopping', 'text' => 'Pemesanan dan produksi mengikuti ketentuan minimum order (MOQ) sesuai jenis produk.'],
            ['icon' => 'fa-gear', 'text' => 'Perubahan spesifikasi setelah produksi berjalan dapat memengaruhi waktu dan biaya.'],
            ['icon' => 'fa-calendar-days', 'text' => 'Estimasi produksi disesuaikan dengan antrian dan jumlah pesanan.'],
            ['icon' => 'fa-shield-halved', 'text' => 'Pengiriman dilakukan setelah pelunasan sesuai kesepakatan bersama.'],
        ];
    @endphp

    @include('pages.cara-pemesanan.sections.hero')
    @include('pages.cara-pemesanan.sections.alur-produksi')
    @include('pages.cara-pemesanan.sections.persiapan')
    @include('pages.cara-pemesanan.sections.ketentuan')
    @include('pages.cara-pemesanan.sections.cta')
@endsection
