@extends('components.layouts.frontend')

@section('light_hero', '1')
@section('title', $settings['seo_career_title'] ?? 'Lowongan Pekerjaan di ZIPZAP untuk Berkembang dan Berinovasi | ZIPZAP')
@section('og_image', asset('assets/images/og/og-karir-zipzap-garment-v2.webp'))
@section('meta_description', $settings['seo_career_description'] ?? 'Temukan informasi lowongan pekerjaan dan kesempatan berkarir bersama ZIPZAP. Bergabunglah dengan tim kami dan kembangkan kemampuan serta pengalaman profesional Anda.')

@push('meta')
    @php
        $currentUrl = url()->current();
        $careerListElements = [];
        foreach ($careers as $index => $careerItem) {
            $careerListElements[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'url' => route('career.show', $careerItem->slug),
                'name' => strip_tags($careerItem->title),
            ];
        }
        $schemaCareer = json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'CollectionPage',
                    '@id' => $currentUrl . '#webpage',
                    'url' => $currentUrl,
                    'name' => 'Karir & Lowongan Kerja - Konveksi Jakarta',
                    'description' => 'Temukan peluang karir dan daftar lowongan pekerjaan terbaru di Konveksi Jakarta.',
                    'isPartOf' => ['@id' => 'https://konveksijakarta.co.id/#website'],
                    'mainEntity' => ['@id' => $currentUrl . '#itemlist'],
                ],
                [
                    '@type' => 'ItemList',
                    '@id' => $currentUrl . '#itemlist',
                    'itemListElement' => $careerListElements,
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    @endphp
    <script type="application/ld+json">
        {!! $schemaCareer !!}
    </script>
@endpush

@section('content')
    @include('pages.karir.sections.hero')
    @include('pages.karir.sections.why-zipzap')
    @include('pages.karir.sections.openings')
    @include('pages.karir.sections.recruitment-flow')
    @include('pages.karir.sections.cta')
@endsection
