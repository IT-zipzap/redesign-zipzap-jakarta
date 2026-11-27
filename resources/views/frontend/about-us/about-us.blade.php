<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>{{ $settings['seo_about_title'] ?? 'Tentang Kami — PT ZIPZAP GARMENT | Konveksi Kaos & Polo Korporat' }}</title>
  <meta name="description" content="{{ $settings['seo_about_description'] ?? 'Pelajari profil PT ZIPZAP GARMENT, mitra manufaktur konveksi kaos dan polo berstandar korporat dengan pengalaman lebih dari 18 tahun.' }}" />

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
              red: '#DC2626',
              darkRed: '#B91C1C',
              deepRed: '#991B1B',
              lightRed: '#FEF2F2',
              softRed: '#FEE2E2',
              dark: '#111827',
              gray: '#4B5563',
            }
          },
          boxShadow: {
            'red-glow': '0 10px 35px -5px rgba(220, 38, 38, 0.28)',
            'red-soft': '0 12px 30px -8px rgba(220, 38, 38, 0.14)',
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
        rgba(17, 24, 39, 0.94) 0%,
        rgba(17, 24, 39, 0.85) 45%,
        rgba(155, 10, 33, 0.52) 75%,
        rgba(17, 24, 39, 0.35) 100%
      );
    }

    @media (max-width: 1023px) {
      .about-hero-overlay {
        background: linear-gradient(
          180deg,
          rgba(17, 24, 39, 0.92) 0%,
          rgba(17, 24, 39, 0.86) 60%,
          rgba(155, 10, 33, 0.78) 100%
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
      background: #DC2626;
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
      color: #C8102E !important;
    }
    #main-navbar.is-solid .nav-link-item.active {
      color: #C8102E !important;
    }
    
    #main-navbar.is-solid #nav-logo-zipzap {
      color: #C8102E !important;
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
      background-color: #FFF1F3 !important;
      color: #C8102E !important;
    }

  </style>

  <script type="application/ld+json">
  {!! json_encode([
    '@' . 'context' => 'https://schema.org',
    '@' . 'graph' => [
      [
        '@' . 'type' => 'AboutPage',
        '@' . 'id' => url('/about') . '#webpage',
        'url' => url('/about'),
        'name' => 'Tentang Kami — PT ZIPZAP GARMENT',
        'isPartOf' => ['@' . 'id' => url('/') . '#website'],
        'mainEntity' => ['@' . 'id' => url('/') . '#organization']
      ]
    ]
  ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
  </script>
</head>
<body class="font-sans text-brand-dark bg-white antialiased selection:bg-brand-red selection:text-white">

    <!-- ==================== 1. FIXED TRANSPARENT-TO-SOLID STICKY NAVBAR ==================== -->
    <!-- ==================== 1. FIXED TRANSPARENT-TO-SOLID STICKY NAVBAR ==================== -->
  <header id="main-navbar" class="fixed top-0 left-0 right-0 z-50 is-transparent transition-all duration-300">
    <div class="w-full max-w-[1536px] mx-auto px-6 sm:px-8 lg:px-12 xl:px-14">
      <div class="flex items-center justify-between h-20 transition-all duration-300">
        
        <!-- Logo PT ZIPZAP GARMENT (Murni Transparan Tanpa Kotak Putih) -->
        <a href="/" class="flex items-center gap-2.5 sm:gap-3 group focus:outline-none shrink-0">
          <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center shadow-md group-hover:scale-105 transition-transform shrink-0">
            <svg class="w-6 h-6 text-white" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="20" cy="20" r="16" stroke="white" stroke-width="3" stroke-dasharray="82 14" stroke-linecap="round"/>
              <path d="M13 13.5H27L14.5 26.5H27.5" stroke="white" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div class="leading-none">
            <span id="nav-logo-zipzap" class="block text-xl sm:text-2xl font-extrabold tracking-tight italic transition-colors">ZIPZAP</span>
            <span id="nav-logo-garment" class="block text-[9px] sm:text-[10px] font-bold tracking-[0.28em] uppercase mt-0.5 transition-colors">GARMENT</span>
          </div>
        </a>

                        <!-- Navigasi Desktop (Digeser Rapi ke Kanan Dekat Tombol Pesan Sesuai Halaman Beranda) -->
        <nav class="hidden lg:flex items-center gap-7 xl:gap-9 ml-auto mr-8 xl:mr-10 whitespace-nowrap">
          <a href="/" class="nav-link-item text-sm font-semibold transition-colors whitespace-nowrap">Beranda</a>
          <a href="/about" class="nav-link-item active text-sm font-bold transition-colors whitespace-nowrap">Tentang Kami</a>
          
          <!-- Dropdown Layanan (Sederhana & Simpel) -->
          <div class="relative group py-2">
            <button type="button" class="nav-link-item flex items-center gap-1.5 text-sm font-semibold transition-colors focus:outline-none cursor-pointer">
              <span>Layanan</span>
              <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200 group-hover:rotate-180 opacity-70"></i>
            </button>
            <!-- Dropdown Menu Bersih & Simpel -->
            <div class="absolute top-full left-0 w-44 pt-1 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 z-50 pointer-events-none group-hover:pointer-events-auto">
              <div class="bg-white rounded-xl shadow-lg border border-gray-100 py-1.5 overflow-hidden">
                <a href="/kaos" class="block px-4 py-2 text-sm font-medium text-gray-700 hover:text-brand-red hover:bg-red-50/70 transition-colors">
                  Produk Kaos
                </a>
                <a href="/polo-shirt" class="block px-4 py-2 text-sm font-medium text-gray-700 hover:text-brand-red hover:bg-red-50/70 transition-colors">
                  Produk Polo
                </a>
              </div>
            </div>
          </div>

          <a href="/#katalog" class="nav-link-item text-sm font-semibold transition-colors">Katalog Produk</a>
          <a href="/blog" class="nav-link-item text-sm font-semibold transition-colors">Blog</a>
          <a href="/career" class="nav-link-item text-sm font-semibold transition-colors">Karir</a>
        </nav>

        <!-- Tombol CTA Merah Tunggal (Kanan) & Mobile Toggle -->
        <div class="flex items-center gap-3">
          <button onclick="openOrderModal('Konsultasi Kebutuhan Seragam Korporat')" class="hidden sm:inline-flex items-center gap-2 bg-gradient-to-r from-brand-red to-red-600 hover:from-red-600 hover:to-brand-red text-white text-sm font-bold px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl shadow-red-glow hover:shadow-lg transition-all transform hover:-translate-y-0.5 cursor-pointer">
            <span>Pesan Sekarang</span>
            <span aria-hidden="true">&rarr;</span>
          </button>

          <!-- Hamburger Button Mobile -->
          <button id="mobile-menu-btn" type="button" aria-label="Buka Menu" class="lg:hidden p-2.5 rounded-xl transition-colors">
            <i class="fa-solid fa-bars text-xl"></i>
          </button>
        </div>
      </div>
    </div>

        <!-- Mobile Dropdown Menu -->
    <div id="mobile-menu" class="hidden lg:hidden bg-white/98 backdrop-blur-md border-t border-gray-100 px-4 pt-3 pb-6 space-y-2 shadow-2xl">
      <a href="/" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50">Beranda</a>
      <a href="/about" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-bold text-brand-red bg-brand-lightRed">Tentang Kami</a>
      
            <!-- Mobile Layanan Submenu (Simpel) -->
      <div class="space-y-1">
        <button type="button" onclick="document.getElementById('mobile-layanan-menu').classList.toggle('hidden'); document.getElementById('mobile-layanan-arrow').classList.toggle('rotate-180');" class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50">
          <span>Layanan</span>
          <i id="mobile-layanan-arrow" class="fa-solid fa-chevron-down text-xs transition-transform duration-200 opacity-70"></i>
        </button>
        <div id="mobile-layanan-menu" class="hidden pl-6 pr-2 space-y-1">
          <a href="/kaos" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-brand-red hover:bg-red-50 transition-colors">
            Produk Kaos
          </a>
          <a href="/polo-shirt" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-brand-red hover:bg-red-50 transition-colors">
            Produk Polo
          </a>
        </div>
      </div>

      <a href="/#katalog" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50">Katalog Produk</a>
      <a href="/blog" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50">Blog</a>
      <a href="/career" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50">Karir</a>
      <div class="pt-2">
        <button onclick="openOrderModal('Konsultasi Kebutuhan Seragam Korporat')" class="w-full flex items-center justify-center gap-2 bg-brand-red text-white text-sm font-bold px-5 py-3 rounded-xl shadow-md">
          <span>Pesan Sekarang &rarr;</span>
        </button>
      </div>
    </div>
  </header>

  <!-- ==================== 2. FULL-BLEED PAGE HERO BANNER (TINGGI & STRUKTUR SAMA PERSIS BERANDA) ==================== -->
  <section id="profil-hero" class="relative w-full min-h-[85vh] lg:min-h-[750px] xl:min-h-[780px] flex items-center overflow-hidden bg-neutral-900 pt-28 pb-16 lg:py-32">
    
    <!-- Foto Latar Belakang Penuh Ruang Kantor & Wall Branding PT Nusa Garment Indonesia -->
    <img 
      src="{{ asset('storage/site-assets/hero-tentang-kami.png') }}" 
      onerror="this.onerror=null;this.src='https://placehold.co/1920x880/111827/FFFFFF?text=PT+Nusa+Garment+Indonesia';"
      alt="Ruang kantor PT Nusa Garment Indonesia dengan logo perusahaan dan mitra" 
      class="absolute inset-0 w-full h-full object-cover object-center scale-102"
    />

    <!-- Overlay Gradien Gelap-Merah di Sisi Kiri & Bawah -->
    <div class="about-hero-overlay absolute inset-0"></div>

    <!-- Konten Hero (Lebar & Dimensi Megah Persis Beranda - max-w-[1536px]) -->
    <div class="relative z-10 w-full max-w-[1536px] mx-auto px-6 sm:px-8 lg:px-12 xl:px-14">
      <div class="flex flex-col lg:flex-row items-center justify-between gap-12 w-full">
        
        <!-- Wrapper Konten Utama Sesuai Proporsi Beranda (Lapang, Megah & Seimbang) -->
        <div class="w-full lg:w-[68%] xl:w-[64%] text-left text-white">
          
          <!-- Breadcrumb Putih Halus (Kompak agar tidak mendorong tinggi konten utama) -->
          <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-gray-300 mb-3">
            <a href="/" class="hover:text-white transition-colors">Beranda</a>
            <i class="fa-solid fa-chevron-right text-[9px] text-gray-400"></i>
            <span class="text-red-400 font-bold">Tentang Kami</span>
          </nav>

          <!-- Pill Badge -->
          <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-xs sm:text-sm font-extrabold tracking-[0.16em] uppercase mb-5">
            <span class="w-2.5 h-2.5 rounded-full bg-brand-red animate-ping"></span>
            <span>TENTANG PT ZIPZAP GARMENT</span>
          </div>

          <!-- Headline Utama (Megah & Lapang Seperti Beranda) -->
          <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-[4.2rem] font-extrabold leading-[1.08] tracking-tight text-white">
            Dedikasi &amp; Presisi di <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-400 via-brand-red to-red-500 drop-shadow-sm">Setiap Helai Seragam</span>
          </h1>

          <!-- Subheadline (Persis Seperti Beranda) -->
          <div class="mt-5 flex items-center gap-3">
            <span class="h-0.5 w-10 bg-brand-red rounded-full shrink-0"></span>
            <p class="text-xs sm:text-sm font-extrabold tracking-[0.16em] text-red-400 uppercase">
              DIPERCAYA RIBUAN PERUSAHAAN &amp; INSTANSI
            </p>
          </div>

          <!-- Subheadline & Paragraf -->
          <p class="mt-4 text-base sm:text-lg lg:text-xl text-gray-200 leading-relaxed max-w-2xl font-normal">
            Lebih dari 18 tahun <strong class="text-white font-bold">PT ZIPZAP GARMENT</strong> dipercaya ribuan perusahaan BUMN, swasta nasional, hingga instansi dalam pengadaan seragam kerja, kaos gathering, dan merchandise berkualitas dengan kapasitas produksi terintegrasi.
          </p>

          <!-- 4 Kartu Statistik Terintegrasi (Lebar, Lapang max-w-4xl, Seragam & Proporsional Persis Beranda) -->
          <div id="about-stats-bar" class="mt-8 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-3.5 w-full max-w-4xl">
            
            <!-- Stat 1: 9.521+ Perusahaan -->
            <div class="bg-white/95 backdrop-blur-md rounded-xl sm:rounded-2xl px-3.5 py-3 sm:px-4 sm:py-3.5 shadow-lg border-b-[3px] border-brand-red flex items-center gap-2.5 sm:gap-3 transition-transform hover:-translate-y-0.5 min-h-[76px]">
              <div class="w-9 h-9 rounded-lg bg-brand-lightRed text-brand-red flex items-center justify-center shrink-0">
                <i class="fa-solid fa-building text-xs sm:text-sm text-brand-red"></i>
              </div>
              <div class="min-w-0 flex-1">
                <div class="text-base sm:text-lg lg:text-xl font-extrabold text-brand-dark leading-none tracking-tight whitespace-nowrap">
                  <span class="about-counter" data-target="9521" data-suffix="+">0</span>
                </div>
                <div class="text-[11px] font-bold text-gray-500 mt-1.5 leading-tight whitespace-nowrap">Perusahaan</div>
              </div>
            </div>

            <!-- Stat 2: 2.932.173+ Seragam -->
            <div class="bg-white/95 backdrop-blur-md rounded-xl sm:rounded-2xl px-3.5 py-3 sm:px-4 sm:py-3.5 shadow-lg border-b-[3px] border-brand-red flex items-center gap-2.5 sm:gap-3 transition-transform hover:-translate-y-0.5 min-h-[76px]">
              <div class="w-9 h-9 rounded-lg bg-brand-lightRed text-brand-red flex items-center justify-center shrink-0">
                <i class="fa-solid fa-shirt text-xs sm:text-sm text-brand-red"></i>
              </div>
              <div class="min-w-0 flex-1">
                <div class="text-base sm:text-lg lg:text-xl font-extrabold text-brand-dark leading-none tracking-tight whitespace-nowrap">
                  <span class="about-counter" data-target="2932173" data-suffix="+">0</span>
                </div>
                <div class="text-[11px] font-bold text-gray-500 mt-1.5 leading-tight whitespace-nowrap">Seragam</div>
              </div>
            </div>

            <!-- Stat 3: 18+ Tahun Pengalaman -->
            <div class="bg-white/95 backdrop-blur-md rounded-xl sm:rounded-2xl px-3.5 py-3 sm:px-4 sm:py-3.5 shadow-lg border-b-[3px] border-brand-red flex items-center gap-2.5 sm:gap-3 transition-transform hover:-translate-y-0.5 min-h-[76px]">
              <div class="w-9 h-9 rounded-lg bg-brand-lightRed text-brand-red flex items-center justify-center shrink-0">
                <i class="fa-solid fa-award text-xs sm:text-sm text-brand-red"></i>
              </div>
              <div class="min-w-0 flex-1">
                <div class="text-base sm:text-lg lg:text-xl font-extrabold text-brand-dark leading-none tracking-tight whitespace-nowrap">
                  <span class="about-counter" data-target="18" data-suffix="+">0</span>
                </div>
                <div class="text-[11px] font-bold text-gray-500 mt-1.5 leading-tight whitespace-nowrap">Tahun Pengalaman</div>
              </div>
            </div>

            <!-- Stat 4: 5 Kota Jaringan Operasional -->
            <div class="bg-white/95 backdrop-blur-md rounded-xl sm:rounded-2xl px-3.5 py-3 sm:px-4 sm:py-3.5 shadow-lg border-b-[3px] border-brand-red flex items-center gap-2.5 sm:gap-3 transition-transform hover:-translate-y-0.5 min-h-[76px]">
              <div class="w-9 h-9 rounded-lg bg-brand-lightRed text-brand-red flex items-center justify-center shrink-0">
                <i class="fa-solid fa-map-location-dot text-xs sm:text-sm text-brand-red"></i>
              </div>
              <div class="min-w-0 flex-1">
                <div class="text-base sm:text-lg lg:text-xl font-extrabold text-brand-dark leading-none tracking-tight whitespace-nowrap">
                  <span class="about-counter" data-target="5" data-suffix=" Kota">0</span>
                </div>
                <div class="text-[11px] font-bold text-gray-500 mt-1.5 leading-tight whitespace-nowrap">Jaringan Operasional</div>
              </div>
            </div>

          </div>
        </div>

        <!-- Kolom Kanan (Area Visual Warehouse) -->
        <div class="w-full lg:w-[32%] xl:w-[36%] hidden lg:flex items-center justify-end relative pointer-events-none">
          <div class="w-72 h-72 rounded-full bg-red-600/10 blur-3xl pointer-events-none"></div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==================== 3. VISI, MISI & NILAI INTI (CORE VALUES) ==================== -->
  <section id="visi-misi" class="relative py-16 lg:py-24 bg-gradient-to-b from-white via-slate-50/50 to-white overflow-hidden">
    <!-- Dekorasi Background Halus -->
    <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[560px] h-[220px] bg-red-500/10 blur-3xl rounded-full"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
      
      <!-- Header Section -->
      <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-lightRed border border-red-200/80 text-brand-red text-[11px] sm:text-xs font-extrabold tracking-[0.16em] uppercase shadow-xs mb-3.5">
          <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
          <span>ARAH &amp; KOMITMEN PERUSAHAAN</span>
        </span>
        <h2 class="text-3xl sm:text-4xl lg:text-[40px] font-extrabold text-brand-dark tracking-tight leading-tight">
          Visi &amp; <span class="text-brand-red">Misi Zipzap Garment</span>
        </h2>
        <div class="w-24 h-1.5 bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mx-auto mt-4"></div>
      </div>

      <!-- Split Layout: Visi Kami (Merah Korporat) & Misi Kami (Putih dengan Top-Accent Gradient) -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-stretch">
        
        <!-- Kartu Visi Kami (Merah Korporat) -->
        <div class="lg:col-span-5 bg-gradient-to-br from-brand-red via-brand-darkRed to-neutral-950 text-white rounded-3xl p-7 sm:p-9 shadow-red-glow border border-white/10 flex flex-col justify-between relative overflow-hidden">
          <!-- Dekorasi Tekstur Titik & Lingkaran Cahaya Halus -->
          <div class="pointer-events-none absolute inset-0 opacity-15" style="background-image: radial-gradient(rgba(255,255,255,0.45) 1px, transparent 1px); background-size: 20px 20px;"></div>
          <div class="absolute -right-12 -bottom-12 w-52 h-52 rounded-full bg-white/10 pointer-events-none"></div>
          <div class="absolute right-6 top-6 text-white/10 text-6xl pointer-events-none select-none">
            <i class="fa-solid fa-quote-right"></i>
          </div>

          <div class="relative z-10">
            <div class="flex items-center gap-3.5 mb-6">
              <div class="w-12 h-12 rounded-2xl bg-white/15 backdrop-blur-xs border border-white/25 flex items-center justify-center text-white text-xl shadow-xs shrink-0">
                <i class="fa-solid fa-eye"></i>
              </div>
              <div>
                <span class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-red-200 block">VISI PERUSAHAAN</span>
                <h3 class="text-2xl font-extrabold leading-snug text-white">Visi Kami</h3>
              </div>
            </div>

            <div class="w-14 h-1 bg-gradient-to-r from-white to-red-300/60 rounded-full mb-5"></div>

            <blockquote class="text-base sm:text-lg text-red-50 leading-relaxed font-medium">
              &ldquo;Menjadi perusahaan penyedia seragam terbaik dan terbesar di Indonesia yang berorientasi kepada kepuasan pelanggan.&rdquo;
            </blockquote>
          </div>

          <div class="relative z-10 mt-8 pt-5 border-t border-white/15 space-y-3">
            <div class="grid grid-cols-2 gap-2.5">
              <div class="rounded-xl bg-white/10 backdrop-blur-xs border border-white/15 px-3.5 py-2.5">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-red-200">Standar Mutu</span>
                <span class="text-xs sm:text-sm font-extrabold text-white">Kualitas Terbaik</span>
              </div>
              <div class="rounded-xl bg-white/10 backdrop-blur-xs border border-white/15 px-3.5 py-2.5">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-red-200">Orientasi</span>
                <span class="text-xs sm:text-sm font-extrabold text-white">Kepuasan Pelanggan</span>
              </div>
            </div>
            <div class="flex items-center gap-2.5 text-xs font-semibold text-red-100 pt-1">
              <i class="fa-solid fa-circle-check text-white text-sm shrink-0"></i>
              <span>Berdedikasi sejak 2008 untuk identitas visual perusahaan Anda</span>
            </div>
          </div>
        </div>

        <!-- Kartu Misi Kami (Putih Bersih dengan Top Gradient Bar & 5 Sub-Cards) -->
        <div class="lg:col-span-7 bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card flex flex-col">
          <div class="h-1.5 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-deepRed"></div>
          <div class="p-6 sm:p-8 flex-1 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between gap-3 mb-5">
                <div class="flex items-center gap-3.5">
                  <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-red to-brand-deepRed text-white flex items-center justify-center text-xl shadow-red-soft shrink-0">
                    <i class="fa-solid fa-bullseye"></i>
                  </div>
                  <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-brand-red block">MISI PERUSAHAAN</span>
                    <h3 class="text-2xl font-extrabold text-brand-dark">Misi Kami</h3>
                  </div>
                </div>
                <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-lightRed text-brand-red text-[11px] font-extrabold border border-red-100">
                  5 Pilar Misi
                </span>
              </div>

              <ul class="space-y-2.5">
                <li class="group flex items-center gap-3.5 rounded-2xl bg-slate-50/85 hover:bg-brand-lightRed/55 border border-gray-100 hover:border-red-200/80 p-3.5 sm:px-4 sm:py-3.5 transition-all duration-200">
                  <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-brand-red to-brand-deepRed text-white text-xs font-extrabold flex items-center justify-center shrink-0 shadow-xs group-hover:scale-105 transition-transform">01</span>
                  <p class="text-xs sm:text-sm font-semibold text-gray-700 leading-relaxed group-hover:text-brand-dark transition-colors">
                    Terus berinovasi, berorientasi pada kepuasan pelanggan.
                  </p>
                </li>

                <li class="group flex items-center gap-3.5 rounded-2xl bg-slate-50/85 hover:bg-brand-lightRed/55 border border-gray-100 hover:border-red-200/80 p-3.5 sm:px-4 sm:py-3.5 transition-all duration-200">
                  <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-brand-dark to-neutral-700 text-white text-xs font-extrabold flex items-center justify-center shrink-0 shadow-xs group-hover:scale-105 transition-transform">02</span>
                  <p class="text-xs sm:text-sm font-semibold text-gray-700 leading-relaxed group-hover:text-brand-dark transition-colors">
                    Hanya menghasilkan produk kualitas terbaik seragam.
                  </p>
                </li>

                <li class="group flex items-center gap-3.5 rounded-2xl bg-slate-50/85 hover:bg-brand-lightRed/55 border border-gray-100 hover:border-red-200/80 p-3.5 sm:px-4 sm:py-3.5 transition-all duration-200">
                  <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-brand-red to-brand-deepRed text-white text-xs font-extrabold flex items-center justify-center shrink-0 shadow-xs group-hover:scale-105 transition-transform">03</span>
                  <p class="text-xs sm:text-sm font-semibold text-gray-700 leading-relaxed group-hover:text-brand-dark transition-colors">
                    Terus menumbuhkan kapasitas SDM.
                  </p>
                </li>

                <li class="group flex items-center gap-3.5 rounded-2xl bg-slate-50/85 hover:bg-brand-lightRed/55 border border-gray-100 hover:border-red-200/80 p-3.5 sm:px-4 sm:py-3.5 transition-all duration-200">
                  <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-brand-dark to-neutral-700 text-white text-xs font-extrabold flex items-center justify-center shrink-0 shadow-xs group-hover:scale-105 transition-transform">04</span>
                  <p class="text-xs sm:text-sm font-semibold text-gray-700 leading-relaxed group-hover:text-brand-dark transition-colors">
                    Terus mengembangkan jaringan pemasaran, distribusi, dan kemitraan.
                  </p>
                </li>

                <li class="group flex items-center gap-3.5 rounded-2xl bg-slate-50/85 hover:bg-brand-lightRed/55 border border-gray-100 hover:border-red-200/80 p-3.5 sm:px-4 sm:py-3.5 transition-all duration-200">
                  <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-brand-red to-brand-deepRed text-white text-xs font-extrabold flex items-center justify-center shrink-0 shadow-xs group-hover:scale-105 transition-transform">05</span>
                  <p class="text-xs sm:text-sm font-semibold text-gray-700 leading-relaxed group-hover:text-brand-dark transition-colors">
                    Berkontribusi melalui program sosial bagi masyarakat Indonesia.
                  </p>
                </li>
              </ul>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==================== 3B. TARGET MARKET (SIAPA YANG KAMI LAYANI) - DARK HERO THEME ==================== -->
  <section id="target-market" class="relative py-10 lg:py-14 bg-neutral-950 overflow-hidden border-t border-neutral-800">
    <!-- Aksen Garis Merah Atas (seperti di Hero) -->
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-red-600 via-red-500 to-transparent z-10"></div>

    <!-- Background Gradien Gelap-Merah Mewah (Hero Variation) -->
    <div class="absolute inset-0 bg-gradient-to-br from-neutral-950 via-neutral-900 to-[#180407] pointer-events-none"></div>
    <div class="absolute -top-24 left-1/4 w-[500px] h-[320px] bg-red-600/15 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute -bottom-24 right-1/4 w-[550px] h-[350px] bg-red-600/20 blur-[130px] rounded-full pointer-events-none"></div>

    <!-- Pola Titik Grid Halus Gelap -->
    <div class="absolute inset-0 pointer-events-none opacity-20" 
         style="background-image: radial-gradient(#64748b 1px, transparent 1px); background-size: 24px 24px;"></div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 z-10">
      
      <!-- Header Section Tema Gelap Ringkas -->
      <div class="max-w-2xl mb-6 sm:mb-8">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 shadow-sm mb-3.5">
          <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
          <span class="text-xs font-bold tracking-widest text-red-400 uppercase">Target Market</span>
        </div>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight leading-tight">
          Siapa yang <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-400 via-red-500 to-red-600">Kami Layani</span>
        </h2>
      </div>

      <!-- Container: Foto Produksi di Kiri (Vertical Overhang) & Slider Kartu Overlapping di Kanan -->
      <div class="relative flex flex-col lg:flex-row items-center gap-6 lg:gap-0">
        
        <!-- Wadah Foto Kiri Lebih Tinggi (Vertical Overhang: h-[430px] lg:h-[460px] dengan Bingkai Halus) -->
        <div class="w-full lg:w-[34%] max-w-[320px] h-[360px] lg:h-[380px] rounded-2xl overflow-hidden relative shadow-xl shrink-0 group mx-auto lg:mx-0 z-0 border border-white/10">
          
          <!-- Layer 5 Foto Dinamis dengan Crossfade Smooth -->
          <!-- 0. Perusahaan & Corporate -->
          <img 
            id="tm-img-0"
            src="/storage/site-assets/target-market-team.webp" 
            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=800&q=80';"
            alt="Perusahaan & Corporate ZIPZAP GARMENT" 
            class="tm-dynamic-img absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-in-out opacity-100 scale-100"
          />
          <!-- 1. Instansi Pemerintah & Swasta -->
          <img 
            id="tm-img-1"
            src="/storage/site-assets/poloshirt seragam kantor ormat.webp" 
            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1541872703-74c5e44368f9?auto=format&fit=crop&w=800&q=80';"
            alt="Instansi Pemerintah & Swasta ZIPZAP GARMENT" 
            class="tm-dynamic-img absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-in-out opacity-0 scale-105 pointer-events-none"
          />
          <!-- 2. Event Organizer -->
          <img 
            id="tm-img-2"
            src="/storage/site-assets/kaos event jict.webp" 
            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=800&q=80';"
            alt="Event Organizer ZIPZAP GARMENT" 
            class="tm-dynamic-img absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-in-out opacity-0 scale-105 pointer-events-none"
          />
          <!-- 3. Yayasan & Komunitas -->
          <img 
            id="tm-img-3"
            src="/storage/site-assets/kaos gathering labiru tour.webp" 
            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=800&q=80';"
            alt="Yayasan & Komunitas ZIPZAP GARMENT" 
            class="tm-dynamic-img absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-in-out opacity-0 scale-105 pointer-events-none"
          />
          <!-- 4. Agency & Vendor Pihak Ketiga -->
          <img 
            id="tm-img-4"
            src="/storage/site-assets/zipzap produksi kaos custom.webp" 
            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=800&q=80';"
            alt="Agency & Vendor ZIPZAP GARMENT" 
            class="tm-dynamic-img absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-in-out opacity-0 scale-105 pointer-events-none"
          />

          <!-- Gradient Overlay Halus -->
          <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-black/30 pointer-events-none"></div>
          
          <!-- Logo ZIPZAP GARMENT di Pojok Kiri Atas Foto -->
          <div class="absolute top-5 left-5 z-20">
            <div class="px-3.5 py-1.5 rounded-2xl bg-white/95 backdrop-blur-md shadow-md inline-flex items-center gap-2">
              <span class="text-base font-black text-red-600 italic tracking-tight">ZIPZAP</span>
              <span class="text-[9px] font-extrabold text-gray-900 uppercase tracking-widest border-l border-gray-300 pl-2">GARMENT</span>
            </div>
          </div>

          <!-- Caption Lencana Dinamis di Pojok Kiri Bawah Foto -->
          <div class="absolute bottom-5 left-5 right-5 z-20 text-white">
            <div id="tm-caption-badge" class="px-3 py-1.5 rounded-xl bg-black/75 backdrop-blur-md border border-white/20 text-[11px] font-bold text-gray-100 shadow-md inline-flex items-center transition-all duration-500">
              <i id="tm-badge-icon" class="fa-solid fa-building text-red-500 mr-2"></i>
              <span id="tm-badge-text">Standar Mutu Seragam Korporat &amp; B2B</span>
            </div>
          </div>
        </div>

        <!-- Slider Kartu di Sisi Kanan (Overlapping Menumpuk Elegan ke Foto di Desktop) -->
        <div class="w-full lg:w-[72%] lg:-ml-10 z-10 relative flex flex-col justify-center py-1 overflow-hidden">
          
          <!-- Track Wrapper Overflow-Hidden (Pergeseran CSS transform: translateX presisi tanpa scrollbar) -->
          <div class="w-full overflow-hidden py-4 px-1">
            <div id="target-market-track" class="flex gap-5 sm:gap-6 items-center transition-transform duration-500 ease-out will-change-transform">
              
              <!-- 0. Perusahaan & Corporate (Default Aktif Merah) -->
              <div onclick="goToSlide(0)" data-tm-index="0" class="tm-card active cursor-pointer w-[255px] sm:w-[275px] h-[305px] lg:h-[325px] rounded-2xl p-5 sm:p-5.5 bg-red-600 text-white shadow-2xl shadow-red-900/50 flex flex-col justify-between shrink-0 transition-all duration-300 hover:-translate-y-1">
                <div>
                  <h3 class="tm-card-title text-base sm:text-lg font-extrabold leading-tight text-white">
                  Perusahaan &amp; Corporate
                </h3>
                <div class="tm-card-divider w-7 h-1 bg-white rounded-full my-3 transition-colors"></div>
                <p class="tm-card-desc text-xs sm:text-[13px] leading-relaxed text-red-50 font-normal">
                    Seragam kerja harian, polo kantor, hingga pakaian operasional staf dengan material nyaman dan standar garmen presisi.
                  </p>
                </div>
                <div class="flex justify-end">
                  <div class="tm-card-arrow w-9 h-9 rounded-xl bg-white/15 backdrop-blur-xs border border-white/20 text-white flex items-center justify-center text-sm font-bold transition-all">
                    <i class="fa-solid fa-arrow-up-right-from-square text-xs text-white"></i>
                  </div>
                </div>
              </div>

              <!-- 1. Instansi Pemerintah & Swasta (Kartu Putih Kontras) -->
              <div onclick="goToSlide(1)" data-tm-index="1" class="tm-card cursor-pointer w-[255px] sm:w-[275px] h-[305px] lg:h-[325px] rounded-2xl p-5 sm:p-5.5 bg-white text-gray-900 border border-white/10 shadow-2xl shadow-black/40 hover:shadow-red-900/20 flex flex-col justify-between shrink-0 transition-all duration-300 hover:-translate-y-1 group">
                <div>
                  <h3 class="tm-card-title text-base sm:text-lg font-extrabold leading-tight text-gray-900 group-hover:text-red-600 transition-colors">
                  Instansi Pemerintah &amp; Swasta
                </h3>
                <div class="tm-card-divider w-7 h-1 bg-red-600 rounded-full my-3 transition-colors"></div>
                <p class="tm-card-desc text-xs sm:text-[13px] leading-relaxed text-gray-600 font-normal">
                    Pengadaan pakaian dinas, kementerian, dinas daerah, BUMN, maupun institusi pendidikan berskala besar.
                  </p>
                </div>
                <div class="flex justify-end">
                  <div class="tm-card-arrow w-9 h-9 rounded-xl bg-gray-100 border border-gray-200 text-gray-700 flex items-center justify-center text-sm font-bold group-hover:bg-red-600 group-hover:text-white group-hover:border-red-600 transition-all">
                    <i class="fa-solid fa-arrow-up-right-from-square text-xs text-gray-700 group-hover:text-white transition-colors"></i>
                  </div>
                </div>
              </div>

              <!-- 2. Event Organizer (Kartu Putih Kontras) -->
              <div onclick="goToSlide(2)" data-tm-index="2" class="tm-card cursor-pointer w-[255px] sm:w-[275px] h-[305px] lg:h-[325px] rounded-2xl p-5 sm:p-5.5 bg-white text-gray-900 border border-white/10 shadow-2xl shadow-black/40 hover:shadow-red-900/20 flex flex-col justify-between shrink-0 transition-all duration-300 hover:-translate-y-1 group">
                <div>
                  <h3 class="tm-card-title text-base sm:text-lg font-extrabold leading-tight text-gray-900 group-hover:text-red-600 transition-colors">
                  Event Organizer
                </h3>
                <div class="tm-card-divider w-7 h-1 bg-red-600 rounded-full my-3 transition-colors"></div>
                <p class="tm-card-desc text-xs sm:text-[13px] leading-relaxed text-gray-600 font-normal">
                    Kaos panitia, crew lapangan, festival konser, gathering akbar, hingga official merchandise acara berkapasitas ribuan pcs.
                  </p>
                </div>
                <div class="flex justify-end">
                  <div class="tm-card-arrow w-9 h-9 rounded-xl bg-gray-100 border border-gray-200 text-gray-700 flex items-center justify-center text-sm font-bold group-hover:bg-red-600 group-hover:text-white group-hover:border-red-600 transition-all">
                    <i class="fa-solid fa-arrow-up-right-from-square text-xs text-gray-700 group-hover:text-white transition-colors"></i>
                  </div>
                </div>
              </div>

              <!-- 3. Yayasan & Komunitas (Kartu Putih Kontras) -->
              <div onclick="goToSlide(3)" data-tm-index="3" class="tm-card cursor-pointer w-[255px] sm:w-[275px] h-[305px] lg:h-[325px] rounded-2xl p-5 sm:p-5.5 bg-white text-gray-900 border border-white/10 shadow-2xl shadow-black/40 hover:shadow-red-900/20 flex flex-col justify-between shrink-0 transition-all duration-300 hover:-translate-y-1 group">
                <div>
                  <h3 class="tm-card-title text-base sm:text-lg font-extrabold leading-tight text-gray-900 group-hover:text-red-600 transition-colors">
                  Yayasan &amp; Komunitas
                </h3>
                <div class="tm-card-divider w-7 h-1 bg-red-600 rounded-full my-3 transition-colors"></div>
                <p class="tm-card-desc text-xs sm:text-[13px] leading-relaxed text-gray-600 font-normal">
                    Dresscode family gathering, bakti sosial, paguyuban alumni, klub hobi, dan organisasi nirlaba nasional.
                  </p>
                </div>
                <div class="flex justify-end">
                  <div class="tm-card-arrow w-9 h-9 rounded-xl bg-gray-100 border border-gray-200 text-gray-700 flex items-center justify-center text-sm font-bold group-hover:bg-red-600 group-hover:text-white group-hover:border-red-600 transition-all">
                    <i class="fa-solid fa-arrow-up-right-from-square text-xs text-gray-700 group-hover:text-white transition-colors"></i>
                  </div>
                </div>
              </div>

              <!-- 4. Agency & Vendor Pihak Ketiga (Kartu Putih Kontras) -->
              <div onclick="goToSlide(4)" data-tm-index="4" class="tm-card cursor-pointer w-[255px] sm:w-[275px] h-[305px] lg:h-[325px] rounded-2xl p-5 sm:p-5.5 bg-white text-gray-900 border border-white/10 shadow-2xl shadow-black/40 hover:shadow-red-900/20 flex flex-col justify-between shrink-0 transition-all duration-300 hover:-translate-y-1 group">
                <div>
                  <h3 class="tm-card-title text-base sm:text-lg font-extrabold leading-tight text-gray-900 group-hover:text-red-600 transition-colors">
                  Agency &amp; Vendor
                </h3>
                <div class="tm-card-divider w-7 h-1 bg-red-600 rounded-full my-3 transition-colors"></div>
                <p class="tm-card-desc text-xs sm:text-[13px] leading-relaxed text-gray-600 font-normal">
                    Mitra produksi white-label terpercaya dengan kapasitas masal, pengerjaan cepat, dan jaminan kerahasiaan klien agensi Anda.
                  </p>
                </div>
                <div class="flex justify-end">
                  <div class="tm-card-arrow w-9 h-9 rounded-xl bg-gray-100 border border-gray-200 text-gray-700 flex items-center justify-center text-sm font-bold group-hover:bg-red-600 group-hover:text-white group-hover:border-red-600 transition-all">
                    <i class="fa-solid fa-arrow-up-right-from-square text-xs text-gray-700 group-hover:text-white transition-colors"></i>
                  </div>
                </div>
              </div>

            </div>
          </div>

          <!-- Tombol Navigasi Slider Panah Kiri & Kanan (Frosted Glass Dark Theme) -->
          <div class="relative z-30 pointer-events-auto flex items-center justify-end gap-2.5 mt-3 pr-2">
            <button id="tm-prev-btn" onclick="prevSlide()" type="button" aria-label="Sebelumnya" class="relative z-30 pointer-events-auto cursor-pointer w-10 h-10 rounded-xl border border-white/20 bg-white/10 backdrop-blur-md text-white hover:bg-red-600 hover:border-red-600 hover:shadow-lg hover:shadow-red-600/30 active:scale-95 flex items-center justify-center transition-all shadow-md">
              <i class="fa-solid fa-arrow-left text-sm pointer-events-none"></i>
            </button>
            <button id="tm-next-btn" onclick="nextSlide()" type="button" aria-label="Selanjutnya" class="relative z-30 pointer-events-auto cursor-pointer w-10 h-10 rounded-xl border border-white/20 bg-white/10 backdrop-blur-md text-white hover:bg-red-600 hover:border-red-600 hover:shadow-lg hover:shadow-red-600/30 active:scale-95 flex items-center justify-center transition-all shadow-md">
              <i class="fa-solid fa-arrow-right text-sm pointer-events-none"></i>
            </button>
          </div>

        </div>

      </div>

    </div>
  </section>

  <!-- ==================== 3C. BUDAYA KERJA & IMPACT VALUES ==================== -->
  <section id="nilai-perusahaan" class="relative py-16 lg:py-24 bg-gradient-to-b from-slate-50 via-white to-slate-50/90 overflow-hidden border-t border-gray-100">
    <!-- Dekorasi Background Halus (Pola Titik & Pendaran Merah) -->
    <div class="absolute inset-0 pointer-events-none opacity-45" 
         style="background-image: radial-gradient(#cbd5e1 1.2px, transparent 1.2px); background-size: 24px 24px;"></div>
    <div class="absolute -top-24 right-0 w-[420px] h-[260px] bg-red-500/10 blur-3xl rounded-full pointer-events-none"></div>
    <div class="absolute -bottom-24 left-1/2 -translate-x-1/2 w-[620px] h-[240px] bg-red-600/10 blur-3xl rounded-full pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
      
      <!-- Header Section -->
      <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-lightRed border border-red-200/80 text-brand-red shadow-xs mb-3.5">
          <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
          <span class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] uppercase">NILAI-NILAI PERUSAHAAN</span>
        </span>
        <h2 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-brand-dark tracking-tight leading-tight">
          Budaya Kerja &amp; <span class="text-brand-red">IMPACT Values</span>
        </h2>
        <div class="w-24 h-1.5 bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mx-auto mt-4"></div>
      </div>

      <!-- Grid 6 Kartu IMPACT Values (2 Baris x 3 Kolom) -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7">
        
        <!-- I - Integrity -->
        <div class="group relative bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
          <div class="h-1.5 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-deepRed"></div>
          <span class="pointer-events-none absolute top-4 right-6 text-7xl font-black text-slate-100 group-hover:text-red-100/80 transition-colors select-none leading-none">I</span>
          <div class="relative p-7 sm:p-8 flex-1 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between gap-3 mb-5">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-red to-brand-deepRed text-white flex items-center justify-center text-lg shadow-red-soft group-hover:scale-105 transition-transform">
                  <i class="fa-solid fa-shield-halved"></i>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-brand-lightRed text-brand-red text-[10px] font-extrabold uppercase tracking-wider border border-red-100">
                  Pilar 01 &bull; I
                </span>
              </div>
              <h3 class="text-lg sm:text-xl font-extrabold text-brand-dark leading-snug mb-2.5 group-hover:text-brand-red transition-colors">
                <span class="text-brand-red">I</span>ntegrity
              </h3>
              <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                Menjunjung tinggi kejujuran, transparansi spesifikasi bahan, dan komitmen penuh di setiap kerjasama bisnis.
              </p>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center gap-2 text-xs font-semibold text-gray-700">
              <i class="fa-solid fa-circle-check text-brand-red"></i>
              <span>Transparansi Kontrak &amp; Material</span>
            </div>
          </div>
        </div>

        <!-- M - Market & Customer Focus -->
        <div class="group relative bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
          <div class="h-1.5 w-full bg-gradient-to-r from-neutral-900 via-brand-red to-red-500"></div>
          <span class="pointer-events-none absolute top-4 right-6 text-7xl font-black text-slate-100 group-hover:text-red-100/80 transition-colors select-none leading-none">M</span>
          <div class="relative p-7 sm:p-8 flex-1 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between gap-3 mb-5">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-dark to-neutral-700 text-white flex items-center justify-center text-lg shadow-md group-hover:scale-105 transition-transform">
                  <i class="fa-solid fa-user-check"></i>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-brand-dark text-[10px] font-extrabold uppercase tracking-wider border border-gray-200">
                  Pilar 02 &bull; M
                </span>
              </div>
              <h3 class="text-lg sm:text-xl font-extrabold text-brand-dark leading-snug mb-2.5 group-hover:text-brand-red transition-colors">
                <span class="text-brand-red">M</span>arket &amp; Customer Focus
              </h3>
              <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                Memprioritaskan kepuasan klien serta menghadirkan solusi desain dan garmen sesuai kebutuhan instansi Anda.
              </p>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center gap-2 text-xs font-semibold text-gray-700">
              <i class="fa-solid fa-circle-check text-brand-red"></i>
              <span>Solusi Custom Berbasis Klien</span>
            </div>
          </div>
        </div>

        <!-- P - Professional Excellence -->
        <div class="group relative bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
          <div class="h-1.5 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-deepRed"></div>
          <span class="pointer-events-none absolute top-4 right-6 text-7xl font-black text-slate-100 group-hover:text-red-100/80 transition-colors select-none leading-none">P</span>
          <div class="relative p-7 sm:p-8 flex-1 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between gap-3 mb-5">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-red to-brand-deepRed text-white flex items-center justify-center text-lg shadow-red-soft group-hover:scale-105 transition-transform">
                  <i class="fa-solid fa-award"></i>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-brand-lightRed text-brand-red text-[10px] font-extrabold uppercase tracking-wider border border-red-100">
                  Pilar 03 &bull; P
                </span>
              </div>
              <h3 class="text-lg sm:text-xl font-extrabold text-brand-dark leading-snug mb-2.5 group-hover:text-brand-red transition-colors">
                <span class="text-brand-red">P</span>rofessional Excellence
              </h3>
              <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                Bekerja dengan etika dan standar profesionalisme tinggi di setiap lini produksi maupun layanan B2B.
              </p>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center gap-2 text-xs font-semibold text-gray-700">
              <i class="fa-solid fa-circle-check text-brand-red"></i>
              <span>Standar Manufaktur Korporat</span>
            </div>
          </div>
        </div>

        <!-- A - Attention to Details -->
        <div class="group relative bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
          <div class="h-1.5 w-full bg-gradient-to-r from-neutral-900 via-brand-red to-red-500"></div>
          <span class="pointer-events-none absolute top-4 right-6 text-7xl font-black text-slate-100 group-hover:text-red-100/80 transition-colors select-none leading-none">A</span>
          <div class="relative p-7 sm:p-8 flex-1 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between gap-3 mb-5">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-dark to-neutral-700 text-white flex items-center justify-center text-lg shadow-md group-hover:scale-105 transition-transform">
                  <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-brand-dark text-[10px] font-extrabold uppercase tracking-wider border border-gray-200">
                  Pilar 04 &bull; A
                </span>
              </div>
              <h3 class="text-lg sm:text-xl font-extrabold text-brand-dark leading-snug mb-2.5 group-hover:text-brand-red transition-colors">
                <span class="text-brand-red">A</span>ttention to Details
              </h3>
              <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                Ketelitian ekstra pada setiap pola potongan, kerapatan jahitan, presisi bordir komputer, dan hasil sablon.
              </p>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center gap-2 text-xs font-semibold text-gray-700">
              <i class="fa-solid fa-circle-check text-brand-red"></i>
              <span>Inspeksi Quality Control Berlapis</span>
            </div>
          </div>
        </div>

        <!-- C - Consistency, Speed, Accuracy -->
        <div class="group relative bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
          <div class="h-1.5 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-deepRed"></div>
          <span class="pointer-events-none absolute top-4 right-6 text-7xl font-black text-slate-100 group-hover:text-red-100/80 transition-colors select-none leading-none">C</span>
          <div class="relative p-7 sm:p-8 flex-1 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between gap-3 mb-5">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-red to-brand-deepRed text-white flex items-center justify-center text-lg shadow-red-soft group-hover:scale-105 transition-transform">
                  <i class="fa-solid fa-stopwatch"></i>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-brand-lightRed text-brand-red text-[10px] font-extrabold uppercase tracking-wider border border-red-100">
                  Pilar 05 &bull; C
                </span>
              </div>
              <h3 class="text-lg sm:text-xl font-extrabold text-brand-dark leading-snug mb-2.5 group-hover:text-brand-red transition-colors">
                <span class="text-brand-red">C</span>onsistency, Speed, Accuracy
              </h3>
              <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                Menjaga konsistensi mutu ribuan pcs, kecepatan proses produksi, dan ketepatan waktu pengiriman.
              </p>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center gap-2 text-xs font-semibold text-gray-700">
              <i class="fa-solid fa-circle-check text-brand-red"></i>
              <span>Garansi Ketepatan Deadline</span>
            </div>
          </div>
        </div>

        <!-- T - Transformative Growth -->
        <div class="group relative bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
          <div class="h-1.5 w-full bg-gradient-to-r from-neutral-900 via-brand-red to-red-500"></div>
          <span class="pointer-events-none absolute top-4 right-6 text-7xl font-black text-slate-100 group-hover:text-red-100/80 transition-colors select-none leading-none">T</span>
          <div class="relative p-7 sm:p-8 flex-1 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between gap-3 mb-5">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-dark to-neutral-700 text-white flex items-center justify-center text-lg shadow-md group-hover:scale-105 transition-transform">
                  <i class="fa-solid fa-chart-line"></i>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-brand-dark text-[10px] font-extrabold uppercase tracking-wider border border-gray-200">
                  Pilar 06 &bull; T
                </span>
              </div>
              <h3 class="text-lg sm:text-xl font-extrabold text-brand-dark leading-snug mb-2.5 group-hover:text-brand-red transition-colors">
                <span class="text-brand-red">T</span>ransformative Growth
              </h3>
              <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                Terus berinovasi dalam teknologi mesin, material kain, dan layanan untuk bertumbuh bersama mitra.
              </p>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center gap-2 text-xs font-semibold text-gray-700">
              <i class="fa-solid fa-circle-check text-brand-red"></i>
              <span>Inovasi Teknologi &amp; Material</span>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- ==================== 3D. FOKUS PRODUK ZIPZAP GARMENT - DARK HERO THEME ==================== -->
  <section id="fokus-produk" class="py-12 lg:py-16 bg-neutral-950 relative overflow-hidden border-t border-neutral-800">
    <!-- Aksen Garis Merah Atas (seperti di Hero) -->
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-red-600 via-red-500 to-transparent z-10"></div>

    <!-- Background Gradien Gelap-Merah Mewah (Hero Variation) -->
    <div class="absolute inset-0 bg-gradient-to-br from-neutral-950 via-neutral-900 to-[#180407] pointer-events-none"></div>
    <div class="absolute -top-24 right-1/4 w-[450px] h-[280px] bg-red-600/15 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute -bottom-24 left-1/4 w-[500px] h-[300px] bg-red-600/20 blur-[130px] rounded-full pointer-events-none"></div>

    <!-- Pola Titik Grid Halus Gelap -->
    <div class="absolute inset-0 pointer-events-none opacity-20" 
         style="background-image: radial-gradient(#64748b 1px, transparent 1px); background-size: 24px 24px;"></div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 z-10">
      
      <!-- Header Section Tema Gelap -->
      <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 shadow-sm mb-3">
          <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
          <span class="text-xs font-bold tracking-widest text-red-400 uppercase">LAYANAN UTAMA</span>
        </div>
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight leading-tight">
          Fokus Produk <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-400 via-red-500 to-red-600">ZIPZAP GARMENT</span>
        </h2>
        <p class="mt-2.5 text-xs sm:text-sm text-gray-300 leading-relaxed max-w-xl mx-auto">
          Dua lini manufaktur utama dengan spesialisasi kapasitas produksi masal dan presisi standar korporat.
        </p>
      </div>

      <!-- Desain 2 Kartu Kontras (Dual-Tone) dengan Tampilan Foto Full & Elegan -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-7 items-stretch">
        
        <!-- Kartu Kiri — Kaos Custom (CORE VOLUME PRODUCT) -->
        <div class="group relative bg-white rounded-3xl border border-white/10 shadow-2xl shadow-black/50 hover:shadow-red-900/25 hover:-translate-y-1.5 transition-all duration-300 overflow-hidden flex flex-col sm:flex-row items-stretch gap-5 sm:gap-6 p-5 sm:p-6">
          <!-- Garis Aksen Gradasi Merah di Atas (h-1.5) -->
          <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-amber-500"></div>

          <!-- Wadah Foto Kaos Full-Bleed Portrait Modern -->
          <div class="relative w-full sm:w-52 lg:w-56 h-64 sm:h-auto min-h-[250px] sm:min-h-[280px] rounded-2xl overflow-hidden shrink-0 shadow-md group-hover:shadow-xl transition-all border border-gray-100 bg-gray-100">
            <!-- Foto Model Full Cover (Tampilan Penuh Tajam & Presisi) -->
            <img 
              src="/storage/site-assets/kaos1.webp" 
              onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=600&q=80';"
              alt="Kaos Custom ZIPZAP GARMENT" 
              class="absolute inset-0 w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-700 ease-out"
            />
            <!-- Gradient Overlay Halus Bawah -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-black/10 to-transparent pointer-events-none"></div>

            <!-- Badge Kaos Icon Pojok Kiri Atas -->
            <div class="absolute top-3 left-3 z-20 px-2.5 py-1 rounded-lg bg-black/60 backdrop-blur-md border border-white/20 flex items-center gap-1.5 text-white text-[10px] font-bold tracking-wider uppercase">
              <i class="fa-solid fa-shirt text-red-400"></i>
              <span>Kaos Custom</span>
            </div>

            <!-- Keterangan Mutu di Bawah Foto -->
            <div class="absolute bottom-3 left-3 right-3 z-20 flex items-center justify-between text-white text-[11px] font-semibold drop-shadow-sm">
              <span class="inline-flex items-center gap-1">
                <i class="fa-solid fa-award text-amber-400"></i> Standar Garmen
              </span>
              <span class="px-2 py-0.5 rounded-md bg-red-600 text-[10px] font-bold text-white shadow-xs">B2B</span>
            </div>
          </div>

          <!-- Konten Teks Kartu Kiri -->
          <div class="flex flex-col justify-between flex-1 py-1 text-left">
            <div>
              <span class="inline-block px-3 py-1 rounded-full bg-red-50 border border-red-100 text-red-600 text-[10px] sm:text-[11px] font-extrabold uppercase tracking-widest mb-2">
                CORE VOLUME PRODUCT
              </span>
              <h3 class="text-xl sm:text-2xl font-extrabold text-gray-900 group-hover:text-red-600 transition-colors leading-tight">
                Kaos Custom &amp; Event
              </h3>
              <p class="mt-2 text-xs sm:text-[13px] text-gray-600 leading-relaxed font-normal">
                Spesialis produksi skala masal untuk kaos gathering, seragam komunitas, event nasional, hingga merchandise berkualitas dengan kerapatan benang stabil dan hasil cetak tahan lama.
              </p>
            </div>

            <!-- 2 Tag Pill Spesifikasi -->
            <div class="mt-4 pt-3.5 border-t border-gray-100 flex flex-wrap items-center gap-2">
              <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-gray-50 border border-gray-200/80 text-gray-700 text-xs font-bold shadow-xs">
                <i class="fa-solid fa-circle-check text-red-600 text-[11px]"></i>
                <span>Combed 24s / 30s</span>
              </span>
              <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-gray-50 border border-gray-200/80 text-gray-700 text-xs font-bold shadow-xs">
                <i class="fa-solid fa-circle-check text-red-600 text-[11px]"></i>
                <span>Sablon Plastisol &amp; DTF</span>
              </span>
            </div>
          </div>
        </div>

        <!-- Kartu Kanan — Polo Shirt (CORE BRANDING PRODUCT) -->
        <div class="group relative bg-gradient-to-br from-red-700 via-red-600 to-red-700 rounded-3xl shadow-2xl shadow-red-900/50 hover:shadow-red-900/80 hover:-translate-y-1.5 transition-all duration-300 overflow-hidden flex flex-col sm:flex-row items-stretch gap-5 sm:gap-6 p-5 sm:p-6 border border-red-500/40 text-white">
          <!-- Garis Aksen Kaca Halus di Atas (h-1.5) -->
          <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-white/40 via-white/80 to-white/20"></div>

          <!-- Wadah Foto Polo Shirt Full-Bleed Portrait Modern -->
          <div class="relative w-full sm:w-52 lg:w-56 h-64 sm:h-auto min-h-[250px] sm:min-h-[280px] rounded-2xl overflow-hidden shrink-0 shadow-lg group-hover:shadow-2xl transition-all border border-white/25 bg-red-900/40">
            <!-- Foto Model Full Cover (Tampilan Penuh Tajam & Presisi) -->
            <img 
              src="/storage/site-assets/polo1.webp" 
              onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1581655353564-df123a1eb820?auto=format&fit=crop&w=600&q=80';"
              alt="Polo Shirt Korporat ZIPZAP GARMENT" 
              class="absolute inset-0 w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-700 ease-out"
            />
            <!-- Gradient Overlay Halus Bawah -->
            <div class="absolute inset-0 bg-gradient-to-t from-red-950/85 via-red-950/20 to-transparent pointer-events-none"></div>

            <!-- Badge Polo Icon Pojok Kiri Atas -->
            <div class="absolute top-3 left-3 z-20 px-2.5 py-1 rounded-lg bg-black/50 backdrop-blur-md border border-white/25 flex items-center gap-1.5 text-white text-[10px] font-bold tracking-wider uppercase">
              <i class="fa-solid fa-ribbon text-amber-300"></i>
              <span>Polo Shirt</span>
            </div>

            <!-- Keterangan Mutu di Bawah Foto -->
            <div class="absolute bottom-3 left-3 right-3 z-20 flex items-center justify-between text-white text-[11px] font-semibold drop-shadow-sm">
              <span class="inline-flex items-center gap-1">
                <i class="fa-solid fa-crown text-amber-300"></i> Kerah Kokoh &amp; Rapi
              </span>
              <span class="px-2 py-0.5 rounded-md bg-white/25 backdrop-blur-xs text-[10px] font-bold text-white shadow-xs">Eksekutif</span>
            </div>
          </div>

          <!-- Konten Teks Kartu Kanan -->
          <div class="flex flex-col justify-between flex-1 py-1 text-left">
            <div>
              <span class="inline-block px-3 py-1 rounded-full bg-white/20 backdrop-blur-xs text-white border border-white/25 text-[10px] sm:text-[11px] font-extrabold uppercase tracking-widest mb-2">
                CORE BRANDING PRODUCT
              </span>
              <h3 class="text-xl sm:text-2xl font-extrabold text-white leading-tight">
                Polo Shirt Korporat
              </h3>
              <p class="mt-2 text-xs sm:text-[13px] text-red-100 leading-relaxed font-normal">
                Pilihan utama busana korporat eksekutif, seragam kerja harian kantor, dan front-liner dengan konstruksi kerah kokoh, potongan proporsional, serta aura profesionalitas tinggi.
              </p>
            </div>

            <!-- 2 Tag Pill Spesifikasi -->
            <div class="mt-4 pt-3.5 border-t border-white/20 flex flex-wrap items-center gap-2">
              <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/20 backdrop-blur-xs border border-white/25 text-white text-xs font-bold shadow-xs">
                <i class="fa-solid fa-circle-check text-white text-[11px]"></i>
                <span>Lacoste CVC &amp; Pique</span>
              </span>
              <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/20 backdrop-blur-xs border border-white/25 text-white text-xs font-bold shadow-xs">
                <i class="fa-solid fa-circle-check text-white text-[11px]"></i>
                <span>Bordir Komputer Presisi</span>
              </span>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- ==================== 5. JARINGAN OPERASIONAL & LOKASI KAMI (INTERACTIVE MAPS) ==================== -->
  <section id="lokasi-kami" class="py-16 lg:py-24 bg-white">
    <div class="w-full max-w-[1536px] mx-auto px-6 sm:px-8 lg:px-12 xl:px-14">
      
      <!-- Header Section -->
      <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="inline-block px-3.5 py-1 rounded-full bg-brand-lightRed text-brand-red text-xs font-extrabold tracking-[0.18em] uppercase mb-3">
          JARINGAN OPERASIONAL &amp; LOKASI KAMI
        </span>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark tracking-tight leading-tight">
          Kantor Perwakilan &amp; <span class="text-brand-red">Pusat Produksi Terintegrasi</span>
        </h2>
        <p class="mt-3 text-sm sm:text-base text-gray-600">
          Kunjungi kantor perwakilan kami di wilayah Jabodetabek untuk konsultasi sampel bahan maupun fasilitas produksi utama kami di Yogyakarta.
        </p>
      </div>

      <!-- 2-Column Location Cards -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
        
        <!-- CARD 1: OFFICE REPRESENTATIVE (Interactive Tabs Jabodetabek) -->
        <div class="bg-white rounded-3xl border border-gray-200/80 border-t-4 border-t-brand-red shadow-card hover:shadow-xl transition-all overflow-hidden flex flex-col">
          <div class="p-6 sm:p-8 pb-5">
            <div class="flex items-start justify-between gap-4">
              <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-brand-red text-white flex items-center justify-center shrink-0 shadow-red-soft">
                  <i class="fa-solid fa-building text-lg"></i>
                </div>
                <div>
                  <span class="text-[11px] font-extrabold uppercase tracking-wider text-brand-red block">Kantor Perwakilan &amp; Konsultasi</span>
                  <h3 class="text-xl font-extrabold text-brand-dark">Office Representative</h3>
                </div>
              </div>
              <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-lightRed text-brand-red text-[11px] font-bold">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Jabodetabek
              </span>
            </div>

            <!-- Interactive Pill Tabs -->
            <div class="flex flex-wrap gap-2 mt-5" id="office-tabs">
              <button type="button" onclick="selectOfficeLocation(this, 'jakarta-utara')" class="office-tab px-3.5 py-1.5 rounded-xl text-xs font-bold bg-gray-100 text-gray-700 hover:bg-brand-lightRed hover:text-brand-red transition-all cursor-pointer">
                Jakarta Utara
              </button>
              <button type="button" onclick="selectOfficeLocation(this, 'jakarta-selatan')" class="office-tab active px-3.5 py-1.5 rounded-xl text-xs font-bold bg-brand-red text-white shadow-xs transition-all cursor-pointer">
                Jakarta Selatan
              </button>
              <button type="button" onclick="selectOfficeLocation(this, 'depok')" class="office-tab px-3.5 py-1.5 rounded-xl text-xs font-bold bg-gray-100 text-gray-700 hover:bg-brand-lightRed hover:text-brand-red transition-all cursor-pointer">
                Depok
              </button>
              <button type="button" onclick="selectOfficeLocation(this, 'bogor')" class="office-tab px-3.5 py-1.5 rounded-xl text-xs font-bold bg-gray-100 text-gray-700 hover:bg-brand-lightRed hover:text-brand-red transition-all cursor-pointer">
                Bogor
              </button>
            </div>

            <!-- Alamat Dinamis Sesuai Tab -->
            <div class="mt-4 p-4 rounded-2xl bg-slate-50 border border-gray-100 flex items-start justify-between gap-3">
              <div class="flex items-start gap-2.5">
                <i class="fa-solid fa-location-dot text-brand-red mt-1 shrink-0"></i>
                <div>
                  <p id="office-branch-title" class="text-xs font-extrabold text-brand-dark">Cabang Jakarta Selatan</p>
                  <p id="office-branch-address" class="text-xs text-gray-600 mt-0.5 leading-relaxed">
                    Jl. Bintaro Tengah, Pesanggrahan, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta
                  </p>
                </div>
              </div>
              <a id="office-maps-link" href="https://maps.google.com/?q=Jl.+Bintaro+Tengah,+Pesanggrahan,+Jakarta+Selatan" target="_blank" rel="noopener noreferrer" class="shrink-0 inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-[11px] font-bold text-brand-red hover:bg-brand-red hover:text-white transition-colors">
                <span>Maps</span>
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
              </a>
            </div>
          </div>

          <!-- Embedded Google Map Iframe -->
          <div class="relative h-64 sm:h-72 w-full bg-gray-100 border-t border-gray-100 mt-auto">
            <iframe 
              id="office-map-iframe"
              class="w-full h-full border-0"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              title="Peta Office Representative PT Zipzap Garment"
              src="https://maps.google.com/maps?q=Jl.%20Bintaro%20Tengah,%20Pesanggrahan,%20Jakarta%20Selatan&t=&z=14&ie=UTF8&iwloc=&output=embed">
            </iframe>
          </div>
        </div>

        <!-- CARD 2: PRODUCTION CENTER (Yogyakarta) -->
        <div class="bg-white rounded-3xl border border-gray-200/80 border-t-4 border-t-brand-red shadow-card hover:shadow-xl transition-all overflow-hidden flex flex-col">
          <div class="p-6 sm:p-8 pb-5">
            <div class="flex items-start justify-between gap-4">
              <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-brand-red text-white flex items-center justify-center shrink-0 shadow-red-soft">
                  <i class="fa-solid fa-industry text-lg"></i>
                </div>
                <div>
                  <span class="text-[11px] font-extrabold uppercase tracking-wider text-brand-red block">Pusat Workshop &amp; Manufaktur</span>
                  <h3 class="text-xl font-extrabold text-brand-dark">Production Center</h3>
                </div>
              </div>
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-brand-lightRed text-brand-red text-[11px] font-bold">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span> Main Garment Facility
              </span>
            </div>

            <!-- Badge Wilayah Utama -->
            <div class="mt-5 flex items-center gap-2">
              <span class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-brand-red text-white shadow-xs">
                Yogyakarta — Main Facility
              </span>
              <span class="px-3 py-1.5 rounded-xl text-xs font-semibold bg-gray-100 text-gray-700">
                Cutting • Sewing • Bordir • Sablon • QC
              </span>
            </div>

            <!-- Alamat Production Center -->
            <div class="mt-4 p-4 rounded-2xl bg-slate-50 border border-gray-100 flex items-start justify-between gap-3">
              <div class="flex items-start gap-2.5">
                <i class="fa-solid fa-location-dot text-brand-red mt-1 shrink-0"></i>
                <div>
                  <p class="text-xs font-extrabold text-brand-dark">Yogyakarta — Main Garment Facility</p>
                  <p class="text-xs text-gray-600 mt-0.5 leading-relaxed">
                    Jl. Menayu Lor No. 112, Tirtonirmolo, Kec. Kasihan, Kabupaten Bantul, Daerah Istimewa Yogyakarta 55181
                  </p>
                </div>
              </div>
              <a href="https://maps.google.com/?q=Jl.+Menayu+Lor+No.+112,+Tirtonirmolo,+Kasihan,+Bantul,+Yogyakarta" target="_blank" rel="noopener noreferrer" class="shrink-0 inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-[11px] font-bold text-brand-red hover:bg-brand-red hover:text-white transition-colors">
                <span>Maps</span>
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
              </a>
            </div>
          </div>

          <!-- Embedded Google Map Iframe Yogyakarta -->
          <div class="relative h-64 sm:h-72 w-full bg-gray-100 border-t border-gray-100 mt-auto">
            <iframe 
              class="w-full h-full border-0"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              title="Peta Production Center PT Zipzap Garment Yogyakarta"
              src="https://maps.google.com/maps?q=Jl.%20Menayu%20Lor%20No.%20112,%20Tirtonirmolo,%20Kasihan,%20Bantul,%20Yogyakarta&t=&z=14&ie=UTF8&iwloc=&output=embed">
            </iframe>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==================== 6. CLIENT TRUST INFINITE MARQUEE ==================== -->
  <section class="bg-slate-50/70 py-10 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Judul dengan Garis Horizontal Tipis -->
      <div class="flex items-center justify-center gap-4 mb-6">
        <span class="h-px w-12 sm:w-24 bg-gray-200"></span>
        <p class="text-[11px] sm:text-xs font-extrabold tracking-[0.2em] text-gray-800 uppercase text-center">
          SEBAGIAN KLIEN YANG TELAH KAMI LAYANI
        </p>
        <span class="h-px w-12 sm:w-24 bg-gray-200"></span>
      </div>

      <!-- Container Bar Membulat -->
      <div class="bg-white border border-gray-200/80 rounded-2xl px-4 sm:px-6 py-4 flex items-center shadow-xs">
        
        <!-- Area Marquee Logo Klien dari Storage (Bergerak Geser ke Kiri Seamless, Full Color) -->
        <div class="marquee-wrapper marquee-mask relative flex-1 overflow-hidden">
          <div class="animate-marquee-left items-center gap-12 sm:gap-14">
            @php
              $clientList = (isset($clients) && count($clients) > 0) ? $clients : [
                (object)['name' => 'Wijaya Karya', 'logo' => 'clients/pYfl021FliFZ9GVT1xFQ9kIsl0xZgFOCwiIRkQFC.webp'],
                (object)['name' => 'Waskita', 'logo' => 'clients/vEyum4dvRtxD9vjVG64L51nRMzVdnlpylAGGQmh2.webp'],
                (object)['name' => 'Adaro', 'logo' => 'clients/Zl6nRhF00o4rsDtREFp8NjWBWCeDwQCcCj3vMnFm.webp'],
                (object)['name' => 'Garuda Indonesia', 'logo' => 'clients/GrmCtZgaTGdhmIG5SCS70uJS2VNJIaFXt8g7JuVg.webp'],
                (object)['name' => 'BCA', 'logo' => 'clients/kia1fzKWskcKaWCOIaB7vwxQ05fIgoIgpVtvrb58.webp'],
                (object)['name' => 'BRI', 'logo' => 'clients/ZxPhhzjRDWJP60GCaWud1M4s25DGPVX2Dx8x3SX8.webp'],
                (object)['name' => 'Dompet Dhuafa', 'logo' => 'clients/1jL6tWKdGTvZLbvypenUW3dlOatbiWIF0rzGzcN0.webp'],
                (object)['name' => 'Shopee', 'logo' => 'clients/ZC79MBWCgghkSpJo1pShnyvFt5OgogMBCxssl4ab.webp'],
              ];
            @endphp

            <!-- Set 1 Logo Klien (Full Color) -->
            <div class="flex items-center gap-12 sm:gap-14 shrink-0">
              @foreach($clientList as $client)
                <img 
                  src="{{ Str::startsWith($client->logo, ['http://', 'https://']) ? $client->logo : asset('storage/' . $client->logo) }}" 
                  alt="{{ $client->name }}" 
                  class="h-8 sm:h-9 w-auto max-w-[140px] object-contain shrink-0 hover:scale-105 transition-transform duration-300 cursor-pointer" 
                  loading="lazy"
                >
              @endforeach
            </div>

            <!-- Set 2 Duplikat Logo Klien untuk Infinite Loop (Full Color) -->
            <div class="flex items-center gap-12 sm:gap-14 shrink-0" aria-hidden="true">
              @foreach($clientList as $client)
                <img 
                  src="{{ Str::startsWith($client->logo, ['http://', 'https://']) ? $client->logo : asset('storage/' . $client->logo) }}" 
                  alt="{{ $client->name }}" 
                  class="h-8 sm:h-9 w-auto max-w-[140px] object-contain shrink-0 hover:scale-105 transition-transform duration-300 cursor-pointer" 
                  loading="lazy"
                >
              @endforeach
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==================== 7. CORPORATE CTA BANNER & CLEAN FOOTER ==================== -->
  <section class="py-12 lg:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="relative rounded-3xl bg-gradient-to-r from-brand-red via-brand-darkRed to-brand-deepRed p-8 sm:p-12 lg:p-14 text-white shadow-red-glow overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-8">
        <!-- Dekorasi Geometris -->
        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-white/10 pointer-events-none"></div>
        <div class="absolute left-1/3 -bottom-20 w-56 h-56 rounded-full bg-black/10 pointer-events-none"></div>

        <div class="relative z-10 text-center lg:text-left max-w-2xl">
          <span class="inline-block px-3.5 py-1 rounded-full bg-white/15 text-white text-xs font-extrabold tracking-widest uppercase mb-3">
            SIAP BERKOLABORASI
          </span>
          <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold leading-tight">
            Wujudkan Seragam &amp; Kaos Terbaik untuk Identitas Perusahaan Anda
          </h2>
          <p class="mt-3 text-sm sm:text-base text-red-100 leading-relaxed">
            Dapatkan konsultasi pemilihan bahan, sampel fisik, serta penawaran harga grosir terbaik langsung dari tim ahli PT ZIPZAP GARMENT.
          </p>
        </div>

        <div class="relative z-10 shrink-0">
          <button onclick="openOrderModal('Konsultasi Kebutuhan Seragam Korporat')" class="inline-flex items-center gap-3 bg-white text-brand-red hover:bg-gray-50 font-extrabold text-sm sm:text-base px-7 py-4 rounded-2xl shadow-xl transition-all transform hover:-translate-y-0.5 cursor-pointer">
            <i class="fa-brands fa-whatsapp text-xl"></i>
            <span>Konsultasikan Kebutuhan Seragam Anda</span>
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- Corporate Footer (4 Columns) -->
  <x-footer :settings="$settings ?? []" />

<!-- ==================== MODAL KONSULTASI & PENAWARAN ==================== -->
  <div id="order-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-gray-100 relative">
      <button onclick="closeOrderModal()" aria-label="Tutup Modal" class="absolute top-5 right-5 w-9 h-9 rounded-full bg-gray-100 hover:bg-brand-lightRed text-gray-600 hover:text-brand-red flex items-center justify-center transition-colors cursor-pointer">
        <i class="fa-solid fa-xmark"></i>
      </button>

      <div class="flex items-center gap-2.5 mb-2">
        <span class="w-2.5 h-2.5 rounded-full bg-brand-red"></span>
        <span class="text-xs font-extrabold uppercase tracking-wider text-brand-red">PT ZIPZAP GARMENT</span>
      </div>
      <h3 class="text-2xl font-extrabold text-brand-dark">Form Konsultasi &amp; Penawaran</h3>
      <p class="text-xs sm:text-sm text-gray-600 mt-1">Isi detail kebutuhan seragam perusahaan Anda. Tim kami segera mengirimkan estimasi harga &amp; mockup gratis.</p>

      <form id="order-form" class="mt-5 space-y-4">
        <div>
          <label class="block text-xs font-bold text-gray-700 mb-1">Nama PIC / Pemesan *</label>
          <input type="text" id="form-name" required placeholder="Contoh: Budi Santoso" class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-brand-red focus:outline-none" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Perusahaan / Instansi</label>
            <input type="text" id="form-company" placeholder="Nama Perusahaan" class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-brand-red focus:outline-none" />
          </div>
          <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Nomor WhatsApp *</label>
            <input type="tel" id="form-phone" required placeholder="0812xxxxxxxx" class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-brand-red focus:outline-none" />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Kebutuhan Layanan</label>
            <input type="text" id="form-product" value="Konsultasi Kebutuhan Seragam Korporat" class="w-full rounded-xl border border-gray-300 bg-gray-50 px-3.5 py-2.5 text-sm font-semibold text-gray-800 focus:border-brand-red focus:outline-none" />
          </div>
          <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Estimasi Jumlah (Min. 24 Pcs)</label>
            <input type="number" id="form-qty" min="24" value="100" class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-brand-red focus:outline-none" />
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Tambahan (Cabang Terdekat / Jenis Bahan / Deadline)</label>
          <textarea id="form-notes" rows="2" placeholder="Contoh: Konsultasi via Office Jakarta Selatan untuk 150 pcs Polo Lacoste..." class="w-full rounded-xl border border-gray-300 px-3.5 py-2 text-sm focus:border-brand-red focus:outline-none"></textarea>
        </div>

        <button type="submit" class="w-full flex items-center justify-center gap-2 bg-brand-red hover:bg-brand-darkRed text-white font-extrabold text-sm py-3.5 rounded-xl shadow-red-glow transition-all cursor-pointer">
          <i class="fa-brands fa-whatsapp text-lg"></i>
          <span>Kirim Permintaan Konsultasi</span>
        </button>
      </form>

      <!-- Notifikasi Sukses -->
      <div id="form-success" class="hidden mt-4 p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-xs sm:text-sm">
        <div class="flex items-center gap-2 font-extrabold text-green-700 mb-1">
          <i class="fa-solid fa-circle-check text-base"></i>
          <span>Permintaan Berhasil Dicatat!</span>
        </div>
        <p id="form-success-text"></p>
      </div>
    </div>
  </div>

  <!-- ==================== JAVASCRIPT INTERAKTIVITAS ==================== -->
  <script>
    const WA_TARGET_NUMBER = "{{ $settings['contact_whatsapp'] ?? '6281288997766' }}";

    // 1. Toggle Mobile Navigation Menu
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuBtn && mobileMenu) {
      mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
      });

      document.querySelectorAll('.mobile-nav-link').forEach(link => {
        link.addEventListener('click', () => {
          mobileMenu.classList.add('hidden');
        });
      });
    }

    // 2. Auto-Sliding Photo Showcase di Hero Tentang Kami
    const heroSlides = document.querySelectorAll('.hero-slide');
    const heroDots = document.querySelectorAll('.hero-dot');
    let currentHeroSlide = 0;
    let heroSliderInterval;

    function goToHeroSlide(index) {
      currentHeroSlide = index;
      heroSlides.forEach((slide, i) => {
        if (i === index) {
          slide.classList.remove('opacity-0', 'scale-105', 'pointer-events-none');
          slide.classList.add('opacity-100', 'scale-100');
        } else {
          slide.classList.remove('opacity-100', 'scale-100');
          slide.classList.add('opacity-0', 'scale-105', 'pointer-events-none');
        }
      });

      heroDots.forEach((dot, i) => {
        if (i === index) {
          dot.classList.remove('w-2', 'bg-white/60');
          dot.classList.add('w-5', 'bg-brand-red');
        } else {
          dot.classList.remove('w-5', 'bg-brand-red');
          dot.classList.add('w-2', 'bg-white/60');
        }
      });
    }

    function startHeroAutoSlide() {
      heroSliderInterval = setInterval(() => {
        const nextIndex = (currentHeroSlide + 1) % heroSlides.length;
        goToHeroSlide(nextIndex);
      }, 4200);
    }

    if (heroSlides.length > 0) {
      startHeroAutoSlide();
    }

    // 3. Animasi Number Count-Up Statistics Bar
    function animateAboutCounter(el) {
      const target = parseFloat(el.getAttribute('data-target')) || 0;
      const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
      const suffix = el.getAttribute('data-suffix') || '';
      const duration = 2000;
      const startTime = performance.now();

      function update(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const easeOut = 1 - Math.pow(1 - progress, 3);
        const currentVal = easeOut * target;

        if (decimals > 0) {
          el.textContent = currentVal.toLocaleString('id-ID', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
          }) + suffix;
        } else {
          el.textContent = Math.floor(currentVal).toLocaleString('id-ID') + suffix;
        }

        if (progress < 1) {
          requestAnimationFrame(update);
        } else {
          el.textContent = target.toLocaleString('id-ID', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
          }) + suffix;
        }
      }

      requestAnimationFrame(update);
    }

    const aboutStatsBar = document.getElementById('about-stats-bar');
    let aboutCountersStarted = false;

    if ('IntersectionObserver' in window && aboutStatsBar) {
      const aboutStatsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting && !aboutCountersStarted) {
            aboutCountersStarted = true;
            document.querySelectorAll('.about-counter').forEach(counter => {
              animateAboutCounter(counter);
            });
            aboutStatsObserver.disconnect();
          }
        });
      }, { threshold: 0.25 });

      aboutStatsObserver.observe(aboutStatsBar);
    } else {
      document.querySelectorAll('.about-counter').forEach(animateAboutCounter);
    }

    // 4. Interactive Office Representative Map Switcher
    const officeLocationsData = {
      'jakarta-utara': {
        title: 'Cabang Jakarta Utara',
        address: 'Kawasan Kelapa Gading & Sunter Agung, Kota Jakarta Utara, Daerah Khusus Ibukota Jakarta',
        query: 'Kelapa Gading, Jakarta Utara'
      },
      'jakarta-selatan': {
        title: 'Cabang Jakarta Selatan',
        address: 'Jl. Bintaro Tengah, Pesanggrahan, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta',
        query: 'Jl. Bintaro Tengah, Pesanggrahan, Jakarta Selatan'
      },
      'depok': {
        title: 'Cabang Depok',
        address: 'Jl. Margonda Raya, Beji, Kota Depok, Jawa Barat',
        query: 'Jl. Margonda Raya, Depok'
      },
      'bogor': {
        title: 'Cabang Bogor',
        address: 'Jl. Raya Pajajaran, Bogor Tengah, Kota Bogor, Jawa Barat',
        query: 'Jl. Raya Pajajaran, Kota Bogor'
      }
    };

    function selectOfficeLocation(btn, branchKey) {
      const data = officeLocationsData[branchKey];
      if (!data) return;

      document.querySelectorAll('.office-tab').forEach(tab => {
        tab.classList.remove('active', 'bg-brand-red', 'text-white', 'shadow-xs');
        tab.classList.add('bg-gray-100', 'text-gray-700');
      });

      btn.classList.remove('bg-gray-100', 'text-gray-700');
      btn.classList.add('active', 'bg-brand-red', 'text-white', 'shadow-xs');

      const titleEl = document.getElementById('office-branch-title');
      const addrEl = document.getElementById('office-branch-address');
      const linkEl = document.getElementById('office-maps-link');
      const iframeEl = document.getElementById('office-map-iframe');

      if (titleEl) titleEl.textContent = data.title;
      if (addrEl) addrEl.textContent = data.address;
      if (linkEl) linkEl.href = `https://maps.google.com/?q=${encodeURIComponent(data.query)}`;
      if (iframeEl) iframeEl.src = `https://maps.google.com/maps?q=${encodeURIComponent(data.query)}&t=&z=14&ie=UTF8&iwloc=&output=embed`;
    }

    // 5. Modal Pemesanan & Konsultasi WhatsApp
    const orderModal = document.getElementById('order-modal');
    const formProductInput = document.getElementById('form-product');
    const orderForm = document.getElementById('order-form');
    const formSuccess = document.getElementById('form-success');
    const formSuccessText = document.getElementById('form-success-text');

    function openOrderModal(serviceName) {
      if (formProductInput) formProductInput.value = serviceName || 'Konsultasi Umum';
      if (formSuccess) formSuccess.classList.add('hidden');
      if (orderModal) {
        orderModal.classList.remove('hidden');
        orderModal.classList.add('flex');
      }
    }

    function closeOrderModal() {
      if (orderModal) {
        orderModal.classList.add('hidden');
        orderModal.classList.remove('flex');
      }
    }

    if (orderModal) {
      orderModal.addEventListener('click', (e) => {
        if (e.target === orderModal) closeOrderModal();
      });
    }

    if (orderForm) {
      orderForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('form-name').value.trim();
        const company = document.getElementById('form-company').value.trim() || 'Personal / Instansi';
        const phone = document.getElementById('form-phone').value.trim();
        const product = formProductInput ? formProductInput.value : '-';
        const qty = document.getElementById('form-qty').value;
        const notes = document.getElementById('form-notes').value.trim() || '-';

        if (formSuccessText && formSuccess) {
          formSuccessText.textContent = `Terima kasih, ${name} (${company}). Permintaan Anda sedang diarahkan ke WhatsApp CS PT ZIPZAP GARMENT...`;
          formSuccess.classList.remove('hidden');
        }

        const waMessage = 
`Halo PT ZIPZAP GARMENT, saya ingin konsultasi kebutuhan seragam:
• Nama PIC: ${name}
• Perusahaan / Instansi: ${company}
• No. WhatsApp: ${phone}
• Layanan: ${product}
• Estimasi Jumlah: ${qty} pcs
• Catatan: ${notes}

Mohon info penawaran harga resmi dan konsultasi sampel bahan. Terima kasih!`;

        const waUrl = `https://wa.me/${WA_TARGET_NUMBER}?text=${encodeURIComponent(waMessage)}`;

        // Kirim asynchronous ke endpoint leads jika ada
        try {
          fetch('/leads', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
              name: name,
              institution: company,
              whatsapp: phone,
              source: 'about_page',
              metadata: { product: product, qty: qty, notes: notes }
            })
          }).catch(() => {});
        } catch (err) {}

        setTimeout(() => {
          window.open(waUrl, '_blank');
        }, 700);
      });
    }

    // === SINKRONISASI SLIDER TARGET MARKET & DYNAMIC IMAGE SYNC ===
    const targetMarketData = [
      {
        icon: 'fa-solid fa-building',
        badge: 'Standar Mutu Seragam Korporat & B2B'
      },
      {
        icon: 'fa-solid fa-landmark',
        badge: 'Pengadaan Resmi BUMN, Dinas & Kementerian'
      },
      {
        icon: 'fa-solid fa-calendar-star',
        badge: 'Produksi Masal Kaos Event & Konser'
      },
      {
        icon: 'fa-solid fa-users',
        badge: 'Family Gathering & Seragam Komunitas'
      },
      {
        icon: 'fa-solid fa-handshake',
        badge: 'Kemitraan White-Label & Vendor B2B'
      }
    ];

    let currentIndex = 0;
    let isAnimating = false;
    const totalSlides = targetMarketData.length;

    // Menghitung lebar langkah pergeseran (lebar 1 kartu + gap) secara dinamis dari DOM
    function getStepWidth() {
      const cards = document.querySelectorAll('.tm-card');
      if (cards.length >= 2) {
        const diff = cards[1].offsetLeft - cards[0].offsetLeft;
        if (diff > 0) return diff;
      }
      const firstCard = cards[0];
      return firstCard ? firstCard.offsetWidth + 24 : 334;
    }

    // Pindah slide langsung ke indeks spesifik
    function goToSlide(index) {
      if (index < 0 || index >= totalSlides) return;
      currentIndex = index;

      // 1. Crossfade foto di sisi kiri
      document.querySelectorAll('.tm-dynamic-img').forEach((img, i) => {
        if (i === index) {
          img.classList.remove('opacity-0', 'scale-105', 'pointer-events-none');
          img.classList.add('opacity-100', 'scale-100');
        } else {
          img.classList.remove('opacity-100', 'scale-100');
          img.classList.add('opacity-0', 'scale-105', 'pointer-events-none');
        }
      });

      // 2. Update teks dan ikon caption badge di bawah foto
      const badgeIcon = document.getElementById('tm-badge-icon');
      const badgeText = document.getElementById('tm-badge-text');
      const badgeContainer = document.getElementById('tm-caption-badge');
      if (badgeIcon && badgeText && targetMarketData[index]) {
        if (badgeContainer) badgeContainer.classList.add('opacity-40');
        setTimeout(() => {
          badgeIcon.className = `${targetMarketData[index].icon} text-red-500 mr-2`;
          badgeText.textContent = targetMarketData[index].badge;
          if (badgeContainer) badgeContainer.classList.remove('opacity-40');
        }, 150);
      }

      // 3. Terapkan warna merah korporat (#DC2626) pada kartu aktif, dan putih pada kartu non-aktif
      const cards = document.querySelectorAll('.tm-card');
      cards.forEach((card, i) => {
        const title = card.querySelector('.tm-card-title');
        const divider = card.querySelector('.tm-card-divider');
        const desc = card.querySelector('.tm-card-desc');
        const arrow = card.querySelector('.tm-card-arrow');
        const arrowIcon = arrow ? arrow.querySelector('i') : null;

        if (i === index) {
          // Kartu Aktif Merah Korporat
          card.className = 'tm-card active cursor-pointer w-[255px] sm:w-[275px] h-[305px] lg:h-[325px] rounded-2xl p-5 sm:p-5.5 bg-red-600 text-white shadow-2xl shadow-red-900/50 flex flex-col justify-between shrink-0 transition-all duration-300 hover:-translate-y-1';
          if (title) title.className = 'tm-card-title text-xl sm:text-2xl font-extrabold leading-tight text-white';
          if (divider) divider.className = 'tm-card-divider w-8 h-1 bg-white rounded-full my-4 transition-colors';
          if (desc) desc.className = 'tm-card-desc text-xs sm:text-sm leading-relaxed text-red-50 font-normal';
          if (arrow) arrow.className = 'tm-card-arrow w-9 h-9 rounded-xl bg-white/15 backdrop-blur-xs border border-white/20 text-white flex items-center justify-center text-sm font-bold transition-all';
          if (arrowIcon) arrowIcon.className = 'fa-solid fa-arrow-up-right-from-square text-xs text-white';
        } else {
          // Kartu Non-Aktif Putih Bersih
          card.className = 'tm-card cursor-pointer w-[255px] sm:w-[275px] h-[305px] lg:h-[325px] rounded-2xl p-5 sm:p-5.5 bg-white text-gray-900 border border-white/10 shadow-2xl shadow-black/40 hover:shadow-red-900/20 flex flex-col justify-between shrink-0 transition-all duration-300 hover:-translate-y-1 group';
          if (title) title.className = 'tm-card-title text-xl sm:text-2xl font-extrabold leading-tight text-gray-900 group-hover:text-red-600 transition-colors';
          if (divider) divider.className = 'tm-card-divider w-8 h-1 bg-red-600 rounded-full my-4 transition-colors';
          if (desc) desc.className = 'tm-card-desc text-xs sm:text-sm leading-relaxed text-gray-600 font-normal';
          if (arrow) arrow.className = 'tm-card-arrow w-9 h-9 rounded-xl bg-gray-100 border border-gray-200 text-gray-700 flex items-center justify-center text-sm font-bold group-hover:bg-red-600 group-hover:text-white group-hover:border-red-600 transition-all';
          if (arrowIcon) arrowIcon.className = 'fa-solid fa-arrow-up-right-from-square text-xs text-gray-700 group-hover:text-white transition-colors';
        }
      });

      // 4. Pergeseran CSS transform: translateX presisi pada track kartu
      const track = document.getElementById('target-market-track');
      if (track) {
        const stepWidth = getStepWidth();
        track.style.transform = `translateX(-${index * stepWidth}px)`;
      }
    }

    // Navigasi berikutnya (+1 step tepat dengan proteksi isAnimating debounce)
    function nextSlide() {
      if (isAnimating) return;
      isAnimating = true;
      const nextIndex = (currentIndex + 1) % totalSlides;
      goToSlide(nextIndex);
      setTimeout(() => {
        isAnimating = false;
      }, 450);
    }

    // Navigasi sebelumnya (-1 step tepat dengan proteksi isAnimating debounce)
    function prevSlide() {
      if (isAnimating) return;
      isAnimating = true;
      const nextIndex = (currentIndex - 1 + totalSlides) % totalSlides;
      goToSlide(nextIndex);
      setTimeout(() => {
        isAnimating = false;
      }, 450);
    }

    // Daftarkan ke scope global window
    window.nextSlide = nextSlide;
    window.prevSlide = prevSlide;
    window.goToSlide = goToSlide;
    window.navTargetMarket = function(direction) {
      if (direction > 0) nextSlide();
      else prevSlide();
    };
    window.setTargetMarketActive = goToSlide;

    // Update posisi track saat layar di-resize
    window.addEventListener('resize', () => {
      const track = document.getElementById('target-market-track');
      if (track) {
        const stepWidth = getStepWidth();
        track.style.transform = `translateX(-${currentIndex * stepWidth}px)`;
      }
    });
  </script>

  <!-- Script Transparent-to-Solid Sticky Navbar (Class-Based Robust) -->
  <script>
    (function () {
      const navbar = document.getElementById('main-navbar');
      if (!navbar) return;

      function updateNavbarOnScroll() {
        if (window.scrollY > 40) {
          navbar.classList.remove('is-transparent');
          navbar.classList.add('is-solid');
        } else {
          navbar.classList.remove('is-solid');
          navbar.classList.add('is-transparent');
        }
      }

      window.addEventListener('scroll', updateNavbarOnScroll, { passive: true });
      updateNavbarOnScroll();
    })();
  </script>

</body>
</html>
