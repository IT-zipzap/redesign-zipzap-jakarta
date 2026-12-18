<?php

return [
    'domain' => 'https://zipzap.co.id',

    'ids' => [
        'organization' => 'https://zipzap.co.id/#organization',
        'website' => 'https://zipzap.co.id/#website',
        'localbusiness_jakarta' => 'https://zipzap.co.id/#localbusiness-jakarta',
        'localbusiness_yogyakarta' => 'https://zipzap.co.id/#localbusiness-yogyakarta',
    ],

    'organization' => [
        'name' => 'CV Zipzap Corporation',
        'alternateName' => 'Zipzap Garment',
        'slogan' => 'Corporate Uniform Solution',
        'foundingDate' => '2015',
        'url' => 'https://zipzap.co.id',
        'email' => 'business@zipzap.co.id',
        'telephone' => '+6281911377827',
        'logo' => 'https://zipzap.co.id/assets/images/logos/logo-zipzap.webp',
        'sameAs' => [
            'https://www.instagram.com/zipzap.cloth/',
            'https://www.tiktok.com/@zipzapcloth',
            'https://www.youtube.com/@zipzapcloth',
        ],
    ],

    'areaServed' => [
        ['@type' => 'City', 'name' => 'Jakarta'],
        ['@type' => 'City', 'name' => 'Bogor'],
        ['@type' => 'City', 'name' => 'Depok'],
        ['@type' => 'City', 'name' => 'Tangerang'],
        ['@type' => 'City', 'name' => 'Bekasi'],
        ['@type' => 'City', 'name' => 'Yogyakarta'],
        ['@type' => 'Country', 'name' => 'Indonesia'],
    ],

    'openingHoursSpecification' => [
        [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
            'opens' => '08:30',
            'closes' => '16:30',
        ],
        [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Saturday'],
            'opens' => '08:30',
            'closes' => '14:00',
        ],
    ],

    'locations' => [
        'jakarta' => [
            '@type' => 'LocalBusiness',
            '@id' => 'https://zipzap.co.id/#localbusiness-jakarta',
            'name' => 'CV Zipzap Corporation — Jakarta',
            'url' => 'https://zipzap.co.id',
            'telephone' => '+6281911377827',
            'email' => 'business@zipzap.co.id',
            'priceRange' => 'Rp59.000 - Rp135.000',
            'parentOrganization' => ['@id' => 'https://zipzap.co.id/#organization'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jl. Bintaro Tengah, RT.3/RW.8, Bintaro, Kec. Pesanggrahan',
                'addressLocality' => 'Jakarta Selatan',
                'addressRegion' => 'DKI Jakarta',
                'postalCode' => '12330',
                'addressCountry' => 'ID',
            ],
        ],
        'yogyakarta' => [
            '@type' => 'LocalBusiness',
            '@id' => 'https://zipzap.co.id/#localbusiness-yogyakarta',
            'name' => 'CV Zipzap Corporation — Yogyakarta',
            'url' => 'https://zipzap.co.id',
            'telephone' => '+6281911377827',
            'email' => 'business@zipzap.co.id',
            'priceRange' => 'Rp59.000 - Rp135.000',
            'parentOrganization' => ['@id' => 'https://zipzap.co.id/#organization'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jl. Menayu Lor No.112, Plurugan, Tirtonirmolo, Kec. Kasihan',
                'addressLocality' => 'Bantul',
                'addressRegion' => 'Daerah Istimewa Yogyakarta',
                'postalCode' => '55181',
                'addressCountry' => 'ID',
            ],
        ],
    ],

    'pricing' => [
        'kaos' => [
            '@type' => 'AggregateOffer',
            'lowPrice' => 59000,
            'highPrice' => 89000,
            'priceCurrency' => 'IDR',
        ],
        'polo' => [
            '@type' => 'AggregateOffer',
            'lowPrice' => 79000,
            'highPrice' => 135000,
            'priceCurrency' => 'IDR',
        ],
    ],
];
