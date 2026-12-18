<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $settings['seo_about_title'] ?? 'Tentang Kami | Produsen Kaos & Polo Shirt Custom Profesional - ZIPZAP Garment' }}</title>
  <meta name="title" content="{{ $settings['seo_about_title'] ?? 'Tentang Kami | Produsen Kaos & Polo Shirt Custom Profesional - ZIPZAP Garment' }}" />
  <meta name="description" content="{{ $settings['seo_about_description'] ?? 'Kenali PT ZIPZAP Garment, produsen kaos custom dan polo shirt korporat berpengalaman lebih dari 18 tahun dengan fasilitas produksi terintegrasi, QC ketat, dan pengiriman tepat waktu.' }}" />
  <link rel="canonical" href="{{ url()->current() }}" />
  <meta property="og:image" content="{{ asset('assets/images/og/og-tentang-kami-zipzap-garment-v2.webp') }}" />
  <meta property="twitter:image" content="{{ asset('assets/images/og/og-tentang-kami-zipzap-garment-v2.webp') }}" />

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="CV Zipzap Corporation Indonesia" />
  <meta property="og:locale" content="id_ID" />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta property="og:title" content="{{ $settings['seo_about_title'] ?? 'Tentang Kami | Produsen Kaos & Polo Shirt Custom Profesional - ZIPZAP Garment' }}" />
  <meta property="og:description" content="{{ $settings['seo_about_description'] ?? 'Kenali PT ZIPZAP Garment, produsen kaos custom dan polo shirt korporat berpengalaman lebih dari 18 tahun dengan fasilitas produksi terintegrasi, QC ketat, dan pengiriman tepat waktu.' }}" />
  <meta property="og:image" content="{{ asset('assets/images/og/og-tentang-kami-zipzap-garment.webp') }}" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="Tentang Kami - CV Zipzap Corporation Indonesia" />
  <meta property="og:image:type" content="image/webp" />

  <!-- Twitter -->
  <meta property="twitter:card" content="summary_large_image" />
  <meta property="twitter:url" content="{{ url()->current() }}" />
  <meta property="twitter:title" content="{{ $settings['seo_about_title'] ?? 'Tentang Kami | Produsen Kaos & Polo Shirt Custom Profesional - ZIPZAP Garment' }}" />
  <meta property="twitter:description" content="{{ $settings['seo_about_description'] ?? 'Kenali PT ZIPZAP Garment, produsen kaos custom dan polo shirt korporat berpengalaman lebih dari 18 tahun dengan fasilitas produksi terintegrasi, QC ketat, dan pengiriman tepat waktu.' }}" />
  <meta property="twitter:image" content="{{ asset('assets/images/og/og-tentang-kami-zipzap-garment.webp') }}" />

  <link rel="icon" href="{{ asset('assets/images/logos/logo-tab-browser.webp') }}" type="image/png" />

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,800&display=swap" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          },
          colors: {
            brand: {
              red: '#EB1B21',
              darkRed: '#B81217',
              deepRed: '#8F0D11',
              lightRed: '#FFF1F2',
              softRed: '#FFE4E6',
              dark: '#111827',
              gray: '#4B5563',
            }
          },
          boxShadow: {
            'red-glow': '0 10px 35px -5px rgba(235, 27, 33, 0.28)',
            'red-soft': '0 12px 30px -8px rgba(235, 27, 33, 0.14)',
            'card': '0 10px 30px -10px rgba(17, 24, 39, 0.08)',
          }
        }
      }
    };
  </script>

  <style>
    /* Overlay gradien full-bleed hero agar teks tajam dan gambar warehouse tetap terlihat */
    .about-hero-overlay {
      background: linear-gradient(
        95deg,
        rgba(10, 10, 10, 0.94) 0%,
        rgba(18, 18, 18, 0.85) 45%,
        rgba(235, 27, 33, 0.52) 75%,
        rgba(10, 10, 10, 0.35) 100%
      );
    }

    @media (max-width: 1023px) {
      .about-hero-overlay {
        background: linear-gradient(
          180deg,
          rgba(10, 10, 10, 0.92) 0%,
          rgba(18, 18, 18, 0.86) 60%,
          rgba(235, 27, 33, 0.72) 100%
        );
      }
    }

    /* Pola dot grid halus & radial glow seperti gaya Beranda */
    .bg-dot-pattern {
      background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
      background-size: 24px 24px;
    }

    /* Animasi Marquee Logo Klien Geser ke Kiri */
    @keyframes marqueeLeft {
      0% { transform: translateX(0%); }
      100% { transform: translateX(-50%); }
    }
    .animate-marquee-left {
      display: flex;
      width: max-content;
      animation: marqueeLeft 26s linear infinite;
    }
    .marquee-wrapper:hover .animate-marquee-left {
      animation-play-state: paused;
    }
    .marquee-mask {
      -webkit-mask-image: linear-gradient(to right, transparent, black 8%, black 92%, transparent);
      mask-image: linear-gradient(to right, transparent, black 8%, black 92%, transparent);
    }

    /* Transisi halus pada auto-slider foto */
    .hero-slide {
      transition: opacity 0.7s ease-in-out, transform 0.7s ease-in-out;
    }

        /* Utility Hilangkan Scrollbar Horizontal */
    .no-scrollbar::-webkit-scrollbar {
      display: none !important;
    }
    .no-scrollbar {
      -ms-overflow-style: none !important;
      scrollbar-width: none !important;
    }
    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }
    ::-webkit-scrollbar-track {
      background: #f8fafc;
    }
    ::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 9999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #EB1B21;
    }
  
    /* ========================================================
       TRANSPARENT-TO-SOLID NAVBAR TRANSITION STYLES
       ======================================================== */
    #main-navbar {
      transition: background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    /* 1. Kondisi Awal di Paling Atas (Transparent over Hero - Tanpa Kotak Logo) */
    #main-navbar.is-transparent {
      background-color: transparent !important;
      border-color: transparent !important;
      box-shadow: none !important;
      backdrop-filter: none !important;
      -webkit-backdrop-filter: none !important;
    }
    #main-navbar.is-transparent .nav-link-item {
      color: rgba(255, 255, 255, 0.9) !important;
    }
    #main-navbar.is-transparent .nav-link-item:hover {
      color: #ffffff !important;
    }
    #main-navbar.is-transparent .nav-link-item.active {
      color: #ffffff !important;
    }
    
    #main-navbar.is-transparent #nav-logo-zipzap {
      color: #ffffff !important;
      text-shadow: 0 2px 8px rgba(0,0,0,0.35);
    }
    #main-navbar.is-transparent #nav-logo-garment {
      color: rgba(255, 255, 255, 0.85) !important;
      text-shadow: 0 1px 5px rgba(0,0,0,0.35);
    }
    #main-navbar.is-transparent #mobile-menu-btn {
      color: #ffffff !important;
    }
    #main-navbar.is-transparent #mobile-menu-btn:hover {
      background-color: rgba(255, 255, 255, 0.15) !important;
    }

    /* 2. Kondisi Saat Di-scroll (Solid White Navbar) */
    #main-navbar.is-solid {
      background-color: rgba(255, 255, 255, 0.95) !important;
      border-bottom: 1px solid #f3f4f6 !important;
      box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05) !important;
      backdrop-filter: blur(12px) !important;
      -webkit-backdrop-filter: blur(12px) !important;
    }
    #main-navbar.is-solid .nav-link-item {
      color: #374151 !important;
    }
    #main-navbar.is-solid .nav-link-item:hover {
      color: #EB1B21 !important;
    }
    #main-navbar.is-solid .nav-link-item.active {
      color: #EB1B21 !important;
    }
    
    #main-navbar.is-solid #nav-logo-zipzap {
      color: #EB1B21 !important;
      text-shadow: none !important;
    }
    #main-navbar.is-solid #nav-logo-garment {
      color: #111827 !important;
      text-shadow: none !important;
    }
    #main-navbar.is-solid #mobile-menu-btn {
      color: #374151 !important;
    }
    #main-navbar.is-solid #mobile-menu-btn:hover {
      background-color: #FFF1F2 !important;
      color: #EB1B21 !important;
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

  <script type="application/ld+json">
  {!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@' . 'graph' => [
      [
        '@' . 'type' => 'AboutPage',
        '@' . 'id' => url('/tentang-kami') . '#webpage',
        'url' => url('/tentang-kami'),
        'name' => 'Tentang Kami — CV Zipzap Corporation',
        'isPartOf' => ['@' . 'id' => url('/') . '#website'],
        'mainEntity' => ['@' . 'id' => url('/') . '#organization']
      ]
    ]
  ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
  </script>
</head>
<body class="font-sans text-brand-dark bg-white antialiased selection:bg-brand-red selection:text-white overflow-x-clip">

  @include('components.shared.navbar', ['settings' => $settings ?? [], 'useOrderModal' => true, 'lightHero' => true])
  @include('pages.tentang-kami.sections.hero')
  @include('pages.tentang-kami.sections.facilities')
  @include('pages.tentang-kami.sections.product-focus')
  @include('pages.tentang-kami.sections.visi-misi')
  @include('pages.tentang-kami.sections.target-market')
  @include('pages.tentang-kami.sections.impact-values')
  @include('pages.beranda.sections.about-location')
  @include('components.shared.ready-production')

  <!-- Corporate Footer (4 Columns) -->
  @include('components.shared.footer', ['settings' => $settings ?? []])

  @include('components.shared.order-modal', [
    'modalTitle' => 'Form Konsultasi & Penawaran',
    'modalSubtitle' => 'Isi detail kebutuhan seragam perusahaan Anda. Tim kami segera mengirimkan estimasi harga & mockup gratis.',
    'productLabel' => 'Kebutuhan Layanan',
    'defaultProduct' => 'Konsultasi Kebutuhan Seragam Korporat',
    'qtyLabel' => 'Estimasi Jumlah (Min. 24 Pcs)',
    'minQty' => 24,
    'defaultQty' => 100,
    'notesLabel' => 'Catatan Tambahan (Cabang Terdekat / Jenis Bahan / Deadline)',
    'notesPlaceholder' => 'Contoh: Konsultasi via Office Jakarta Selatan untuk 150 pcs Polo Lacoste...',
    'submitLabel' => 'Kirim Permintaan Konsultasi',
    'withCsrf' => false,
    'animateClass' => '',
  ])
  @include('pages.tentang-kami.sections.scripts')
</body>
</html>
