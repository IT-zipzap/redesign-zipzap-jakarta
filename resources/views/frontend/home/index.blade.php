@extends('layout.frontend')

@section('title', $settings['seo_home_title'] ?? 'Zipzap - Konveksi Kaos, Polo & Seragam Kantor Premium Jakarta')
@section('meta_description',
    $settings['seo_home_description'] ??
    'Zipzap Corporation adalah vendor konveksi & sablon
    terbaik di Jakarta. Spesialis produksi kaos custom, polo shirt, kemeja, dan seragam kualitas premium dengan pengerjaan
    cepat.')
@section('meta_keywords',
    'produksi polo shirt custom, produksi kaos custom, konveksi kaos, konveksi polo shirt,
    konveksi seragam jakarta')

    @push('meta')
        @php
            // Inisialisasi Schema Graph Primer
            $schemaGraph = [
                [
                    '@type' => 'Organization',
                    '@id' => 'https://konveksijakarta.co.id/#organization',
                    'name' => 'CV Zipzap Corporation',
                    'alternateName' => 'Zipzap Corporation',
                    'url' => 'https://konveksijakarta.co.id',
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => 'https://konveksijakarta.co.id/storage/site-assets/logo-zipzap.png',
                    ],
                    'image' => 'https://konveksijakarta.co.id/storage/site-assets/logo-zipzap.png',
                    'slogan' => 'Corporate Uniform Solution',
                    'description' => 'Konveksi Seragam Jakarta Berkualitas untuk Perusahaan & Instansi',
                    'foundingDate' => '2015',
                    'founder' => ['@type' => 'Person', 'name' => 'Rois Sintesa'],
                    'knowsAbout' => [
                        'Konveksi Kaos',
                        'Konveksi Polo Shirt',
                        'Produksi Kaos Custom',
                        'Produksi Polo Shirt Custom',
                    ],
                    'sameAs' => [
                        'https://www.instagram.com/zipzap.cloth/',
                        'https://www.tiktok.com/@zipzapcloth',
                        'https://web.facebook.com/zipzapcloth',
                        'https://www.youtube.com/@zipzapcloth',
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => 'https://konveksijakarta.co.id/#website',
                    'url' => 'https://konveksijakarta.co.id',
                    'name' => 'Konveksi Jakarta',
                    'publisher' => ['@id' => 'https://konveksijakarta.co.id/#organization'],
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => [
                            '@type' => 'EntryPoint',
                            'urlTemplate' => 'https://konveksijakarta.co.id/blog?search={search_term_string}'
                        ],
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
                [
                    '@type' => 'LocalBusiness',
                    '@id' => 'https://konveksijakarta.co.id/#localbusiness',
                    'parentOrganization' => ['@id' => 'https://konveksijakarta.co.id/#organization'],
                    'name' => 'Konveksi Jakarta',
                    'image' => 'https://konveksijakarta.co.id/storage/site-assets/logo-zipzap.png',
                    'url' => 'https://konveksijakarta.co.id',
                    'telephone' => '+6285183089573',
                    'priceRange' => '$$',
                    'geo' => [
                        '@type' => 'GeoCoordinates',
                        'latitude' => '-6.258661',
                        'longitude' => '106.760132',
                    ],
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Jl. Bintaro Tengah, RT.3/RW.8, Bintaro, Kec. Pesanggrahan',
                        'addressLocality' => 'Jakarta Selatan',
                        'addressRegion' => 'DKI Jakarta',
                        'postalCode' => '12330',
                        'addressCountry' => 'ID',
                    ],
                    'areaServed' => ['Jakarta', 'Bogor', 'Depok', 'Tangerang', 'Bekasi'],
                    'openingHoursSpecification' => [
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                            'opens' => '08:00',
                            'closes' => '16:30',
                        ],
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => 'Saturday',
                            'opens' => '08:00',
                            'closes' => '14:00',
                        ],
                    ],
                    'makesOffer' => [
                        ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Produksi Kaos Custom']],
                        [
                            '@type' => 'Offer',
                            'itemOffered' => ['@type' => 'Service', 'name' => 'Produksi Polo Shirt Custom'],
                        ],
                    ],
                ],

                [
                    '@type' => 'WebPage',
                    '@id' => 'https://konveksijakarta.co.id/#webpage',
                    'url' => 'https://konveksijakarta.co.id',
                    'name' => 'Pusat Konveksi Kaos & Seragam Jakarta - Zipzap Corporation',
                    'keywords' =>
                        'produksi polo shirt custom, produksi kaos custom, konveksi kaos, konveksi polo shirt, vendor seragam',
                    'isPartOf' => ['@id' => 'https://konveksijakarta.co.id/#website'],
                    'about' => ['@id' => 'https://konveksijakarta.co.id/#organization'],
                ],
            ];

            // Inject FAQ Secara Dinamis Jika Ada
            if (isset($faqs) && $faqs->count() > 0) {
                $faqItems = [];
                foreach ($faqs as $faq) {
                    $faqItems[] = [
                        '@type' => 'Question',
                        'name' => strip_tags($faq->question),
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => strip_tags($faq->answer),
                        ],
                    ];
                }

                $schemaGraph[] = [
                    '@type' => 'FAQPage',
                    'mainEntity' => $faqItems,
                ];
            }

            // Build JSON Master
            $jsonSchema = json_encode(
                [
                    '@context' => 'https://schema.org',
                    '@graph' => $schemaGraph,
                ],
                JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT,
            );
        @endphp

        <script type="application/ld+json">
{!! $jsonSchema !!}
</script>
    @endpush


@section('content')
    @include('components.section.hero')
    @include('components.section.trusted-by')
    @include('components.section.features')
    @include('components.section.product')
    @include('components.section.pricing')
    @include('components.section.contact-cs1')
    @include('components.section.testimonials')
    @include('components.section.faq')
    @include('components.section.blog')
@endsection
