@php
    $orgSchema = [
        '@type' => ['Organization', 'LocalBusiness'],
        '@id' => 'https://konveksijakarta.co.id/#organization',
        'name' => 'PT ZIPZAP GARMENT',
        'alternateName' => 'ZIPZAP Garment',
        'url' => 'https://konveksijakarta.co.id',
        'logo' => [
            '@type' => 'ImageObject',
            'url' => asset('assets/images/logos/logo_dinavbar.webp'),
        ],
        'email' => 'business@zipzap.co.id',
        'telephone' => '+628562785299',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Jl. Bintaro Tengah, RT.3/RW.8, Bintaro, Kec. Pesanggrahan',
            'addressLocality' => 'Jakarta Selatan',
            'addressRegion' => 'DKI Jakarta',
            'postalCode' => '12330',
            'addressCountry' => 'ID',
        ],
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'telephone' => '+628562785299',
            'contactType' => 'customer service',
            'email' => 'business@zipzap.co.id',
            'availableLanguage' => ['Indonesian'],
        ],
    ];

    $websiteSchema = [
        '@type' => 'WebSite',
        '@id' => 'https://konveksijakarta.co.id/#website',
        'url' => 'https://konveksijakarta.co.id',
        'name' => 'PT ZIPZAP GARMENT',
        'publisher' => [
            '@id' => 'https://konveksijakarta.co.id/#organization',
        ],
    ];
@endphp
