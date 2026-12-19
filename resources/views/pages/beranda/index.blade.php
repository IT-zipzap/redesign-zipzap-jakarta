@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    if (empty($waNumber)) {
        $waNumber = '6281911377827';
    }

    $orgConfig = config('schema.organization');
    $schemaGraph = [
        [
            '@type' => 'Organization',
            '@id' => config('schema.ids.organization'),
            'name' => $orgConfig['name'],
            'alternateName' => $orgConfig['alternateName'],
            'url' => $orgConfig['url'],
            'email' => $orgConfig['email'],
            'telephone' => $orgConfig['telephone'],
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('assets/images/logos/logo-navbar.webp'),
            ],
            'image' => asset('assets/images/logos/logo-navbar.webp'),
            'slogan' => $orgConfig['slogan'],
            'description' => 'Mitra Produksi Garment Terbaik untuk Seragam Kerja, Gathering & Merchandise Perusahaan dengan Standar Jahitan Presisi dan Ketepatan Waktu Terjamin.',
            'foundingDate' => $orgConfig['foundingDate'],
            'knowsAbout' => [
                'Konveksi Kaos',
                'Konveksi Polo Shirt',
                'Produksi Kaos Custom',
                'Produksi Polo Shirt Custom',
                'Seragam Kantor Korporat',
            ],
            'sameAs' => $orgConfig['sameAs'],
        ],
        array_merge(config('schema.locations.jakarta'), [
            'areaServed' => config('schema.areaServed'),
            'openingHoursSpecification' => config('schema.openingHoursSpecification'),
        ]),
        array_merge(config('schema.locations.yogyakarta'), [
            'areaServed' => config('schema.areaServed'),
            'openingHoursSpecification' => config('schema.openingHoursSpecification'),
        ]),
        [
            '@type' => 'WebSite',
            '@id' => 'https://zipzap.co.id/#website',
            'url' => url('/'),
            'name' => 'CV Zipzap Corporation',
        ],
        [
            '@type' => 'LocalBusiness',
            '@id' => 'https://zipzap.co.id/#localbusiness',
            'name' => 'CV Zipzap Corporation - Konveksi Kaos & Polo Jakarta',
            'image' => asset('assets/images/logos/logo-navbar.webp'),
            'url' => url('/'),
            'telephone' => '+' . $waNumber,
            'priceRange' => '$$',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Kawasan Industri & Garment Blok C No. 18',
                'addressLocality' => 'Jakarta Timur',
                'addressRegion' => 'DKI Jakarta',
                'addressCountry' => 'ID',
            ],
            'areaServed' => ['Jakarta', 'Bogor', 'Depok', 'Tangerang', 'Bekasi', 'Seluruh Indonesia'],
        ],
        [
            '@type' => 'WebPage',
            '@id' => url()->current() . '#webpage',
            'url' => url()->current(),
            'name' => 'CV Zipzap Corporation — Konveksi Kaos & Polo Terpercaya',
            'keywords' => 'konveksi kaos jakarta, konveksi polo shirt, vendor seragam kantor, kaos gathering, merchandise perusahaan',
        ],
    ];

    $jsonSchema = json_encode(
        [
            '@context' => 'https://schema.org',
            '@graph' => $schemaGraph,
        ],
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT,
    );
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Konveksi Profesional untuk Seragam &amp; Apparel | ZIPZAP</title>
  <meta name="description" content="ZIPZAP menyediakan layanan konveksi profesional untuk kaos, polo shirt, seragam perusahaan, dan apparel custom dengan standar kualitas korporat." />
  <meta name="keywords" content="konveksi kaos jakarta, konveksi polo shirt, vendor seragam kerja, kaos gathering combed, polo pique, pt zipzap garment" />
  <link rel="canonical" href="{{ url()->current() }}" />

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="CV Zipzap Corporation Indonesia" />
  <meta property="og:locale" content="id_ID" />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta property="og:title" content="Konveksi Profesional untuk Seragam &amp; Apparel | ZIPZAP" />
  <meta property="og:description" content="ZIPZAP menyediakan layanan konveksi profesional untuk kaos, polo shirt, seragam perusahaan, dan apparel custom dengan standar kualitas korporat." />
  <meta property="og:image" content="{{ asset('assets/images/og/og-zipzap-konveksi-seragam-perusahaan.webp') }}" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="CV Zipzap Corporation Indonesia - Konveksi Kaos &amp; Polo Custom" />
  <meta property="og:image:type" content="image/webp" />

  <!-- Twitter -->
  <meta property="twitter:card" content="summary_large_image" />
  <meta property="twitter:url" content="{{ url()->current() }}" />
  <meta property="twitter:title" content="Konveksi Profesional untuk Seragam &amp; Apparel | ZIPZAP" />
  <meta property="twitter:description" content="ZIPZAP menyediakan layanan konveksi profesional untuk kaos, polo shirt, seragam perusahaan, dan apparel custom dengan standar kualitas korporat." />
  <meta property="twitter:image" content="{{ asset('assets/images/og/og-zipzap-konveksi-seragam-perusahaan.webp') }}" />

  <link rel="icon" href="{{ asset('assets/images/logos/logo-tab-browser.webp') }}" type="image/png" />

  <!-- Vite Production Assets (CSS only: homepage interactions are inline vanilla JS, no Alpine/axios needed) -->
  @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css'])
  @endif
  <link rel="preload" as="image" href="{{ asset('assets/images/beranda/hero-model-left-mobile.webp') }}" media="(max-width: 1023px)" fetchpriority="high" />
  <link rel="preload" as="image" href="{{ asset('assets/images/beranda/hero-model-right-mobile.webp') }}" media="(max-width: 1023px)" fetchpriority="high" />
  <link rel="preload" as="image" href="{{ asset('assets/images/beranda/hero-model-left.webp') }}" media="(min-width: 1024px)" fetchpriority="high" />
  <link rel="preload" as="image" href="{{ asset('assets/images/beranda/hero-model-right.webp') }}" media="(min-width: 1024px)" fetchpriority="high" />
  <link rel="preload" href="/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-normal.woff2" as="font" type="font/woff2" crossorigin />
  <!-- Font Awesome: self-hosted subset (only icons used on this page) -->
  <link rel="preload" href="/fonts/fontawesome/fa-solid-subset.woff2" as="font" type="font/woff2" crossorigin />
  <link rel="preload" href="/fonts/fontawesome/fa-brands-subset.woff2" as="font" type="font/woff2" crossorigin />

  <style>
    /* Plus Jakarta Sans self-hosted (latin subset) */
    @font-face { font-family: 'Plus Jakarta Sans'; font-style: normal; font-weight: 400; font-display: swap; src: url('/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-normal.woff2') format('woff2'); }
    @font-face { font-family: 'Plus Jakarta Sans'; font-style: normal; font-weight: 500; font-display: swap; src: url('/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-normal.woff2') format('woff2'); }
    @font-face { font-family: 'Plus Jakarta Sans'; font-style: normal; font-weight: 600; font-display: swap; src: url('/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-normal.woff2') format('woff2'); }
    @font-face { font-family: 'Plus Jakarta Sans'; font-style: normal; font-weight: 700; font-display: swap; src: url('/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-normal.woff2') format('woff2'); }
    @font-face { font-family: 'Plus Jakarta Sans'; font-style: normal; font-weight: 800; font-display: swap; src: url('/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-normal.woff2') format('woff2'); }
    @font-face { font-family: 'Plus Jakarta Sans'; font-style: italic; font-weight: 400; font-display: swap; src: url('/fonts/plus-jakarta-sans/plus-jakarta-sans-latin-italic.woff2') format('woff2'); }
    /* Font Awesome subset (@font-face + only the icons used on the homepage) */
    /* Font Awesome Free 6.5.1 (icons CC BY 4.0, fonts SIL OFL 1.1) - subset of homepage icons */
    @font-face { font-family: 'Font Awesome 6 Free'; font-style: normal; font-weight: 900; font-display: swap; src: url('/fonts/fontawesome/fa-solid-subset.woff2') format('woff2'); }
    @font-face { font-family: 'Font Awesome 6 Brands'; font-style: normal; font-weight: 400; font-display: swap; src: url('/fonts/fontawesome/fa-brands-subset.woff2') format('woff2'); }
    .fa-solid, .fa-brands { -moz-osx-font-smoothing: grayscale; -webkit-font-smoothing: antialiased; display: inline-block; font-style: normal; font-variant: normal; line-height: 1; text-rendering: auto; }
    .fa-solid { font-family: 'Font Awesome 6 Free'; font-weight: 900; }
    .fa-brands { font-family: 'Font Awesome 6 Brands'; font-weight: 400; }
    .fa-address-book::before { content: "\f2b9"; }
    .fa-arrow-right::before { content: "\f061"; }
    .fa-arrow-up-right-from-square::before { content: "\f08e"; }
    .fa-award::before { content: "\f559"; }
    .fa-bars::before { content: "\f0c9"; }
    .fa-bolt::before { content: "\f0e7"; }
    .fa-building::before { content: "\f1ad"; }
    .fa-check::before { content: "\f00c"; }
    .fa-chevron-down::before { content: "\f078"; }
    .fa-chevron-left::before { content: "\f053"; }
    .fa-chevron-right::before { content: "\f054"; }
    .fa-circle-check::before { content: "\f058"; }
    .fa-circle-play::before { content: "\f144"; }
    .fa-circle-question::before { content: "\f059"; }
    .fa-clock::before { content: "\f017"; }
    .fa-comments::before { content: "\f086"; }
    .fa-expand::before { content: "\f065"; }
    .fa-file-invoice-dollar::before { content: "\f571"; }
    .fa-gears::before { content: "\f085"; }
    .fa-hand-pointer::before { content: "\f25a"; }
    .fa-headset::before { content: "\f590"; }
    .fa-hotel::before { content: "\f594"; }
    .fa-industry::before { content: "\f275"; }
    .fa-list-check::before { content: "\f0ae"; }
    .fa-location-dot::before { content: "\f3c5"; }
    .fa-magnifying-glass::before { content: "\f002"; }
    .fa-palette::before { content: "\f53f"; }
    .fa-pen-ruler::before { content: "\f5ae"; }
    .fa-play::before { content: "\f04b"; }
    .fa-plus::before { content: "\2b"; }
    .fa-ruler-combined::before { content: "\f546"; }
    .fa-scroll::before { content: "\f70e"; }
    .fa-shield-halved::before { content: "\f3ed"; }
    .fa-shirt::before { content: "\f553"; }
    .fa-star::before { content: "\f005"; }
    .fa-swatchbook::before { content: "\f5c3"; }
    .fa-truck-fast::before { content: "\f48b"; }
    .fa-vest::before { content: "\e085"; }
    .fa-xmark::before { content: "\f00d"; }
    .fa-google::before { content: "\f1a0"; }
    .fa-whatsapp::before { content: "\f232"; }
    .fa-youtube::before { content: "\f167"; }
    /* CSS Fallback Khusus Pasti Ter-render Sempurna */
    .bg-brand-red { background-color: #EB1B21 !important; }
    .text-brand-red { color: #EB1B21 !important; }
    .border-brand-red { border-color: #EB1B21 !important; }
    .bg-brand-lightRed { background-color: #FFF1F2 !important; }
    .text-brand-dark { color: #111827 !important; }

    /* Overlay gradien full-bleed hero agar teks kiri super tajam dan foto workshop kanan tetap terlihat jelas */
    .hero-full-overlay {
      background: linear-gradient(
        95deg,
        rgba(17, 24, 39, 0.94) 0%,
        rgba(17, 24, 39, 0.84) 42%,
        rgba(184, 18, 23, 0.52) 72%,
        rgba(17, 24, 39, 0.25) 100%
      );
    }

    @media (max-width: 1023px) {
      .hero-full-overlay {
        background: linear-gradient(
          180deg,
          rgba(17, 24, 39, 0.90) 0%,
          rgba(17, 24, 39, 0.85) 60%,
          rgba(184, 18, 23, 0.78) 100%
        );
      }
    }

    /* Efek garis merah diagonal halus */
    .mesh-accent {
      background-image: repeating-linear-gradient(
        -35deg,
        rgba(235, 27, 33, 0.035),
        rgba(235, 27, 33, 0.035) 1px,
        transparent 1px,
        transparent 14px
      );
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }
    ::-webkit-scrollbar-track {
      background: #f9fafb;
    }
    ::-webkit-scrollbar-thumb {
      background: #d1d5db;
      border-radius: 9999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #EB1B21;
    }

    /* Infinite Seamless Marquee Logo Klien */
    @keyframes clientMarquee {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    .animate-marquee-infinite {
      display: flex;
      width: max-content;
      animation: clientMarquee 32s linear infinite;
    }
    .animate-marquee-infinite:hover {
      animation-play-state: paused;
    }

    /* Latar merah logo (#EB1B21) di-mix merah maroon mewah */
    .section-brand-blend,
    .section-dark-hero {
      background:
        radial-gradient(circle at 10% 15%, rgba(255, 255, 255, 0.25) 0%, rgba(255, 255, 255, 0.06) 35%, transparent 60%),
        radial-gradient(circle at 90% 90%, rgba(74, 4, 7, 0.75) 0%, rgba(74, 4, 7, 0.3) 45%, transparent 70%),
        linear-gradient(125deg, #EB1B21 0%, #C4141A 28%, #8A0A0F 62%, #420407 100%);
    }
  </style>
  @include('components.shared.hero-standard-style')
  @include('components.shared.global-standards-style')
  <style>
    @media (max-width: 1023px) {
      .overflow-x-auto { scrollbar-width: none; -ms-overflow-style: none; }
      .overflow-x-auto::-webkit-scrollbar { display: none; }
    }
  </style>

  <!-- Schema.org JSON-LD -->
  <script type="application/ld+json">
{!! $jsonSchema !!}
  </script>
</head>
<body class="font-sans text-brand-dark bg-white antialiased selection:bg-brand-red selection:text-white overflow-x-clip">

  <!-- Navbar (section bersama) -->
  @include('components.shared.navbar', ['settings' => $settings ?? [], 'lightHero' => true])

  {{-- Section Halaman Beranda --}}
  @include('pages.beranda.sections.hero')
  @include('pages.beranda.sections.video-testimonials')
  @include('pages.beranda.sections.catalog')
  @include('pages.beranda.sections.gallery')
  @include('pages.beranda.sections.order-steps')
  @include('pages.beranda.sections.testimonials-consultation')
  @include('pages.beranda.sections.faq')
  @include('pages.beranda.sections.about-location')

  <!-- ==================== 9. FOOTER ==================== -->
  @include('components.shared.footer', ['settings' => $settings ?? []])

  @include('components.shared.order-modal')
  @include('pages.beranda.sections.scripts')
</body>
</html>
