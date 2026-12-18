@extends('components.layouts.frontend')

@section('light_hero', '1')
@section('title', 'FAQ Konveksi Zipzap - Pertanyaan yang Sering Diajukan')
@section('og_image', asset('assets/images/og/og-faq-zipzap-garment-v2.webp'))
@section('meta_description', 'Jawaban atas pertanyaan umum seputar pemesanan, bahan, produksi, pengiriman, dan garansi konveksi di ZIPZAP.')

@push('meta')
    @php
        $faqSchema = json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($faqItems)->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => strip_tags($faq['answer']),
                ],
            ])->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    @endphp
    <script type="application/ld+json">{!! $faqSchema !!}</script>
@endpush

@section('content')
    @php
        $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62' . substr($waNumber, 1);
        }
        $waUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode('Halo CV Zipzap Corporation, saya ingin bertanya seputar layanan konveksi.');
    @endphp

    @include('pages.faq.sections.hero')

    @include('components.shared.faq', [
        'faqId' => 'faq-page',
        'badge' => 'FAQ KONVEKSI ZIPZAP',
        'faqHeading' => 'Temukan Jawaban dengan Cepat',
        'faqDescription' => 'Gunakan pencarian atau pilih kategori untuk menemukan jawaban yang Anda butuhkan.',
        'consultDesc' => 'Tim konsultan ZIPZAP Garment siap membantu kebutuhan seragam Anda, mulai dari pemilihan bahan, desain, estimasi harga, hingga penawaran resmi perusahaan.',
        'consultPoints' => [
            'Gratis konsultasi & mockup desain',
            'Bisa kirim sampel fisik kain',
            'Dukungan administrasi & faktur B2B',
        ],
        'waText' => 'Halo CV Zipzap Corporation, saya ingin bertanya seputar layanan konveksi.',
        'faqCategories' => $faqCategories,
        'faqItems' => $faqItems,
        'faqFilterable' => true,
        'faqSearchable' => true,
    ])

    @include('pages.faq.sections.popular')
    @include('pages.faq.sections.cta')
@endsection
