@extends('layout.frontend')

@section('light_hero', '1')
@section('title', $settings['seo_career_title'] ?? 'Karir di Zipzap - Bergabung dengan Tim Konveksi Kreatif Kami')
@section('meta_description', $settings['seo_career_description'] ?? 'Cari lowongan kerja konveksi, bordir, dan mekanik terbaru di Zipzap Corporation Yogyakarta. #MungkinLoCocok kerja bareng tim kami!')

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
    @include('frontend.career.hero')
    @include('frontend.career.why-zipzap')
    @include('frontend.career.openings')
    @include('frontend.career.cta')
@endsection
