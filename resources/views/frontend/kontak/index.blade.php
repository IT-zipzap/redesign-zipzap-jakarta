@extends('layout.frontend')

@section('light_hero', '1')
@section('title', 'Hubungi Zipzap - Kontak, Alamat & Konsultasi Konveksi')
@section('meta_description', 'Hubungi ZIPZAP untuk konsultasi konveksi, alamat office Jakarta, production center Yogyakarta, dan Zipzap Store Jakarta. Tim kami siap membantu.')

@push('meta')
    @php
        $contactSchema = json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'ContactPage',
                    '@id' => url()->current() . '#contactpage',
                    'url' => url()->current(),
                    'name' => 'Hubungi Zipzap - Kontak, Alamat & Konsultasi Konveksi',
                ],
                [
                    '@type' => 'Organization',
                    '@id' => 'https://konveksijakarta.co.id/#organization',
                    'name' => 'PT ZIPZAP GARMENT',
                    'email' => 'business@zipzap.co.id',
                    'telephone' => '+62-856-2785-299',
                    'location' => [
                        [
                            '@type' => 'Place',
                            'name' => 'ZIPZAP Representative Office',
                            'address' => [
                                '@type' => 'PostalAddress',
                                'streetAddress' => 'Jl. Bintaro Tengah, RT.3/RW.8, Bintaro, Kec. Pesanggrahan',
                                'addressLocality' => 'Jakarta Selatan',
                                'addressRegion' => 'DKI Jakarta',
                                'postalCode' => '12330',
                                'addressCountry' => 'ID',
                            ],
                        ],
                        [
                            '@type' => 'Place',
                            'name' => 'ZIPZAP Production Center',
                            'address' => [
                                '@type' => 'PostalAddress',
                                'streetAddress' => 'Jl. Menayu Lor No.112, Plurugan, Tirtonirmolo, Kec. Kasihan',
                                'addressLocality' => 'Bantul',
                                'addressRegion' => 'Daerah Istimewa Yogyakarta',
                                'postalCode' => '55181',
                                'addressCountry' => 'ID',
                            ],
                        ],
                        [
                            '@type' => 'Place',
                            'name' => 'Zipzap Store Jakarta',
                            'address' => [
                                '@type' => 'PostalAddress',
                                'streetAddress' => 'Jl. Plumpang Semper No. 21, RT.8/RW.1, Tugu Selatan, Koja',
                                'addressLocality' => 'Jakarta Utara',
                                'addressRegion' => 'DKI Jakarta',
                                'postalCode' => '14260',
                                'addressCountry' => 'ID',
                            ],
                        ],
                    ],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    @endphp
    <script type="application/ld+json">{!! $contactSchema !!}</script>
@endpush

@section('content')
    @php
        $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62' . substr($waNumber, 1);
        }
        $waUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode('Halo PT ZIPZAP GARMENT, saya ingin konsultasi kebutuhan konveksi.');
    @endphp

    @include('frontend.kontak.sections.hero')

    @include('frontend.kontak.sections.info-cards')

    @include('frontend.home.partials.testimonials-consultation')

    @include('frontend.kontak.sections.lokasi')

    @include('frontend.kontak.sections.kunjungan')
@endsection

@push('js')
    @include('frontend.home.partials.scripts')
@endpush
