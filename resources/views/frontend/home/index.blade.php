@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    if (empty($waNumber)) {
        $waNumber = '6281911377827';
    }

    $schemaGraph = [
        [
            '@type' => 'Organization',
            '@id' => 'https://konveksijakarta.co.id/#organization',
            'name' => 'PT ZIPZAP GARMENT',
            'alternateName' => 'Zipzap Corporation',
            'url' => url('/'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('storage/logos/logo_dinavbar.webp'),
            ],
            'image' => asset('storage/logos/logo_dinavbar.webp'),
            'slogan' => 'Corporate Uniform Solution',
            'description' => 'Mitra Produksi Garment Terbaik untuk Seragam Kerja, Gathering & Merchandise Perusahaan dengan Standar Jahitan Presisi dan Ketepatan Waktu Terjamin.',
            'foundingDate' => '2008',
            'knowsAbout' => [
                'Konveksi Kaos',
                'Konveksi Polo Shirt',
                'Produksi Kaos Custom',
                'Produksi Polo Shirt Custom',
                'Seragam Kantor Korporat',
            ],
            'sameAs' => [
                'https://www.instagram.com/zipzap.cloth/',
                'https://www.tiktok.com/@zipzapcloth',
                'https://www.youtube.com/@zipzapcloth',
            ],
        ],
        [
            '@type' => 'WebSite',
            '@id' => 'https://konveksijakarta.co.id/#website',
            'url' => url('/'),
            'name' => 'PT ZIPZAP GARMENT',
        ],
        [
            '@type' => 'LocalBusiness',
            '@id' => 'https://konveksijakarta.co.id/#localbusiness',
            'name' => 'PT ZIPZAP GARMENT - Konveksi Kaos & Polo Jakarta',
            'image' => asset('storage/logos/logo_dinavbar.webp'),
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
            'name' => 'PT ZIPZAP GARMENT â€” Konveksi Kaos & Polo Terpercaya',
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
  <title>PT ZIPZAP GARMENT â€” Konveksi Kaos & Polo Terpercaya</title>
  <meta name="description" content="PT ZIPZAP GARMENT adalah mitra produksi konveksi kaos, polo shirt, dan seragam korporat terbaik dengan standar jahitan presisi, kapasitas produksi besar, dan garansi tepat waktu." />
  <meta name="keywords" content="konveksi kaos jakarta, konveksi polo shirt, vendor seragam kerja, kaos gathering combed, polo pique, pt zipzap garment" />
  <link rel="canonical" href="{{ url()->current() }}" />
  <link rel="icon" href="{{ asset('storage/logos/logo_ditabbrowser.webp') }}" type="image/png" />

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet" />
  <!-- Font Awesome Icons 6.5.1 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          },
          colors: {
            brand: {
              red: '#C8102E',
              darkRed: '#9B0A21',
              lightRed: '#FFF1F3',
              softRed: '#FFE4E8',
              dark: '#111827',
              gray: '#4B5563',
            }
          },
          boxShadow: {
            'red-glow': '0 10px 35px -5px rgba(200, 16, 46, 0.25)',
            'red-soft': '0 12px 30px -8px rgba(200, 16, 46, 0.14)',
            'card': '0 10px 30px -10px rgba(17, 24, 39, 0.08)',
          }
        }
      }
    };
  </script>

  <style>
    /* CSS Fallback Khusus Pasti Ter-render Sempurna */
    .bg-brand-red { background-color: #C8102E !important; }
    .text-brand-red { color: #C8102E !important; }
    .border-brand-red { border-color: #C8102E !important; }
    .bg-brand-lightRed { background-color: #FFF1F3 !important; }
    .text-brand-dark { color: #111827 !important; }

    /* Overlay gradien full-bleed hero agar teks kiri super tajam dan foto workshop kanan tetap terlihat jelas */
    .hero-full-overlay {
      background: linear-gradient(
        95deg,
        rgba(17, 24, 39, 0.94) 0%,
        rgba(17, 24, 39, 0.84) 42%,
        rgba(155, 10, 33, 0.52) 72%,
        rgba(17, 24, 39, 0.25) 100%
      );
    }

    @media (max-width: 1023px) {
      .hero-full-overlay {
        background: linear-gradient(
          180deg,
          rgba(17, 24, 39, 0.90) 0%,
          rgba(17, 24, 39, 0.85) 60%,
          rgba(155, 10, 33, 0.78) 100%
        );
      }
    }

    /* Efek garis merah diagonal halus */
    .mesh-accent {
      background-image: repeating-linear-gradient(
        -35deg,
        rgba(200, 16, 46, 0.035),
        rgba(200, 16, 46, 0.035) 1px,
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
      background: #C8102E;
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

    /* Latar gelap hitam-merah mengikuti hero */
    .section-dark-hero {
      background: linear-gradient(120deg, #111827 0%, #2b0e18 55%, #9B0A21 100%);
    }
  </style>

  <!-- Schema.org JSON-LD -->
  <script type="application/ld+json">
{!! $jsonSchema !!}
  </script>
</head>
<body class="font-sans text-brand-dark bg-white antialiased selection:bg-brand-red selection:text-white">

  <!-- Navbar (komponen bersama, sama seperti halaman Tentang Kami) -->
  <x-navbar :settings="$settings ?? []" />

  <!-- ==================== 2. HERO SECTION ==================== -->
  <section id="beranda" class="relative w-full min-h-[85vh] lg:min-h-[750px] xl:min-h-[780px] flex items-center overflow-hidden bg-neutral-900 bg-cover bg-center pt-28 pb-16 lg:py-32" style="background-image: url('/storage/site-assets/hero-beranda-garment.jpg?v={{ time() }}');">
    
    <!-- Satu Gambar Latar Belakang Penuh (Full-Bleed Workshop & Tim Konveksi Modern) -->
    <img 
      src="/storage/site-assets/hero-beranda-garment.jpg?v={{ time() }}" 
      alt="Suasana Workshop Produksi PT ZIPZAP GARMENT" 
      class="absolute inset-0 w-full h-full object-cover object-center scale-102 z-0"
      fetchpriority="high"
    />

    <!-- Overlay Gradien Merah & Gelap Elegan untuk Keterbacaan Tajam -->
    <div class="hero-full-overlay absolute inset-0"></div>

    <!-- Konten Utama di Atas Background Penuh (Sejajar Sempurna dengan Navbar & Menu Lainnya) -->
    <div class="w-full max-w-[1536px] mx-auto px-6 sm:px-8 lg:px-12 xl:px-14 relative z-10">
      <div class="flex flex-col lg:flex-row items-center justify-between gap-12 w-full">
        
        <!-- Kolom Teks Kiri (Lapang & Seimbang, Persis Sama dengan Halaman Tentang Kami) -->
        <div class="w-full lg:w-[68%] xl:w-[64%] text-left text-white">
          
          <!-- Pill Badge -->
          <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-xs sm:text-sm font-extrabold tracking-wider uppercase mb-5">
            <span class="w-2.5 h-2.5 rounded-full bg-brand-red animate-ping"></span>
            <span>Konveksi Kaos & Polo Korporat Terpercaya</span>
          </div>

          <!-- Headline Utama (Sedikit Lebih Besar & Megah) -->
          <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-[4.2rem] font-extrabold leading-[1.08] tracking-tight text-white">
            Bersama,<br />
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-400 via-brand-red to-red-500 drop-shadow-sm">
              Wujudkan Identitas
            </span><br />
            Anda!
          </h1>

          <!-- Subheadline (Persis Gambar 2) -->
          <div class="mt-5 flex items-center gap-3">
            <span class="h-0.5 w-10 bg-brand-red rounded-full shrink-0"></span>
            <p class="text-xs sm:text-sm font-extrabold tracking-[0.16em] text-red-400 uppercase">
              DIPERCAYA RIBUAN PERUSAHAAN
            </p>
          </div>

          <p class="mt-4 text-base sm:text-lg lg:text-xl text-gray-200 leading-relaxed max-w-2xl font-normal">
            Mitra Produksi Garment Terbaik untuk <strong class="text-white font-bold">Seragam Kerja, Gathering & Merchandise Perusahaan Anda</strong> dengan standar jahitan presisi dan ketepatan waktu terjamin.
          </p>

          <!-- Bar Statistik Terintegrasi (Lapang, Presisi 4 Kolom max-w-4xl Sama Ratakan dengan Tentang Kami) -->
          <div id="hero-stats" class="mt-8 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-3.5 w-full max-w-4xl">
            <!-- Stat 1: 9.521+ Perusahaan Terlayani -->
            <div class="bg-white/95 backdrop-blur-md rounded-xl sm:rounded-2xl px-3.5 py-3 sm:px-4 sm:py-3.5 shadow-lg border-b-[3px] border-brand-red flex items-center gap-2.5 sm:gap-3 transition-transform hover:-translate-y-0.5 min-h-[76px]">
              <div class="w-9 h-9 rounded-lg bg-brand-lightRed text-brand-red flex items-center justify-center shrink-0">
                <i class="fa-solid fa-building text-xs sm:text-sm text-brand-red"></i>
              </div>
              <div class="min-w-0 flex-1">
                <div class="text-base sm:text-lg lg:text-xl font-extrabold text-brand-dark leading-none tracking-tight whitespace-nowrap">
                  <span class="stat-counter" data-target="9521" data-suffix="+">0+</span>
                </div>
                <div class="text-[11px] font-bold text-gray-500 mt-1.5 leading-tight whitespace-nowrap">Perusahaan Terlayani</div>
              </div>
            </div>

            <!-- Stat 2: 2.932.173+ Seragam Diproduksi -->
            <div class="bg-white/95 backdrop-blur-md rounded-xl sm:rounded-2xl px-3.5 py-3 sm:px-4 sm:py-3.5 shadow-lg border-b-[3px] border-brand-red flex items-center gap-2.5 sm:gap-3 transition-transform hover:-translate-y-0.5 min-h-[76px]">
              <div class="w-9 h-9 rounded-lg bg-brand-lightRed text-brand-red flex items-center justify-center shrink-0">
                <i class="fa-solid fa-shirt text-xs sm:text-sm text-brand-red"></i>
              </div>
              <div class="min-w-0 flex-1">
                <div class="text-base sm:text-lg lg:text-xl font-extrabold text-brand-dark leading-none tracking-tight whitespace-nowrap">
                  <span class="stat-counter" data-target="2932173" data-suffix="+">0+</span>
                </div>
                <div class="text-[11px] font-bold text-gray-500 mt-1.5 leading-tight whitespace-nowrap">Seragam Diproduksi</div>
              </div>
            </div>

            <!-- Stat 3: 18+ Tahun Pengalaman -->
            <div class="bg-white/95 backdrop-blur-md rounded-xl sm:rounded-2xl px-3.5 py-3 sm:px-4 sm:py-3.5 shadow-lg border-b-[3px] border-brand-red flex items-center gap-2.5 sm:gap-3 transition-transform hover:-translate-y-0.5 min-h-[76px]">
              <div class="w-9 h-9 rounded-lg bg-brand-lightRed text-brand-red flex items-center justify-center shrink-0">
                <i class="fa-solid fa-award text-xs sm:text-sm text-brand-red"></i>
              </div>
              <div class="min-w-0 flex-1">
                <div class="text-base sm:text-lg lg:text-xl font-extrabold text-brand-dark leading-none tracking-tight whitespace-nowrap">
                  <span class="stat-counter" data-target="18" data-suffix="+">0+</span>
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
                  <span class="stat-counter" data-target="5" data-suffix=" Kota">0 Kota</span>
                </div>
                <div class="text-[11px] font-bold text-gray-500 mt-1.5 leading-tight whitespace-nowrap">Jaringan Operasional</div>
              </div>
            </div>
          </div>

        </div>

        <!-- Kolom Kanan (Area Visual/Workshop Lapang) -->
        <div class="w-full lg:w-[32%] xl:w-[36%] hidden lg:flex items-center justify-end relative pointer-events-none">
          <!-- Ruang visual terbuka memperlihatkan workshop modern & pendaran aksen merah -->
          <div class="w-72 h-72 rounded-full bg-red-600/10 blur-3xl pointer-events-none"></div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==================== 3. CLIENT TRUST & SOCIAL BAR (INFINITE MARQUEE) ==================== -->
  <section class="bg-white py-8 border-b border-gray-200/80 shadow-xs relative z-20">
    <div class="w-full max-w-[1536px] mx-auto px-6 sm:px-8 lg:px-12 xl:px-14">
      <div class="flex items-center justify-center gap-4 mb-5">
        <span class="h-px w-12 sm:w-24 bg-gray-300"></span>
        <p class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] text-gray-800 uppercase text-center">
          SEBAGIAN KLIEN YANG TELAH KAMI LAYANI
        </p>
        <span class="h-px w-12 sm:w-24 bg-gray-300"></span>
      </div>

      <div class="flex items-center justify-between gap-5 bg-gray-50/90 border border-gray-100 rounded-2xl px-4 sm:px-6 py-3.5 overflow-hidden">
        
        <!-- Area Infinite Marquee Logo Klien dengan Efek Fade Gradient Kiri-Kanan -->
        <div class="relative flex-1 w-full overflow-hidden">
          <!-- Gradient Fade Kiri -->
          <div class="pointer-events-none absolute inset-y-0 left-0 w-12 sm:w-20 bg-gradient-to-r from-gray-50/95 via-gray-50/70 to-transparent z-10"></div>
          <!-- Gradient Fade Kanan -->
          <div class="pointer-events-none absolute inset-y-0 right-0 w-12 sm:w-20 bg-gradient-to-l from-gray-50/95 via-gray-50/70 to-transparent z-10"></div>

          <!-- Track Animasi Marquee (Bergerak Mulus ke Kiri + Pause saat Hover) -->
          <div class="animate-marquee-infinite flex items-center py-1 select-none">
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

            {{-- Set 1: Logo Klien Asli dari Storage Folder Clients --}}
            <div class="flex items-center gap-10 sm:gap-14 shrink-0 pr-10 sm:pr-14">
              @foreach($clientList as $client)
                <img 
                  src="{{ Str::startsWith($client->logo, ['http://', 'https://']) ? $client->logo : asset('storage/' . $client->logo) }}" 
                  alt="{{ $client->name }}" 
                  class="h-7 sm:h-8 w-auto max-w-[130px] object-contain shrink-0 hover:scale-105 transition-all duration-300 cursor-pointer" 
                  loading="lazy"
                >
              @endforeach
            </div>

            {{-- Set 2: Duplikasi Persis untuk Seamless Infinite Loop --}}
            <div class="flex items-center gap-10 sm:gap-14 shrink-0 pr-10 sm:pr-14" aria-hidden="true">
              @foreach($clientList as $client)
                <img 
                  src="{{ Str::startsWith($client->logo, ['http://', 'https://']) ? $client->logo : asset('storage/' . $client->logo) }}" 
                  alt="{{ $client->name }}" 
                  class="h-7 sm:h-8 w-auto max-w-[130px] object-contain shrink-0 hover:scale-105 transition-all duration-300 cursor-pointer" 
                  loading="lazy"
                >
              @endforeach
            </div>
          </div>
        </div>
    </div>
  </section>

  <!-- ==================== 3B. TESTIMONI & STUDI KASUS KLIEN ==================== -->
  <section class="relative py-16 lg:py-24 bg-slate-50/80 border-b border-gray-200/80 overflow-hidden">
    <!-- Subtle Dot-Grid Pattern Background -->
    <div class="absolute inset-0 opacity-[0.38] pointer-events-none" style="background-image: radial-gradient(#94a3b8 1px, transparent 1px); background-size: 22px 22px;"></div>

    <!-- Soft Red Ambient Glow at Top Center -->
    <div class="pointer-events-none absolute -top-28 left-1/2 -translate-x-1/2 w-[540px] h-[340px] bg-red-600/10 blur-3xl rounded-full"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
      
      <!-- Section Header -->
      <div class="text-center max-w-3xl mx-auto mb-14">
        <span class="inline-flex items-center gap-2 text-[11px] sm:text-xs font-extrabold uppercase tracking-[0.16em] text-brand-red bg-red-100/70 border border-red-200/60 px-4 py-1.5 rounded-full shadow-xs">
          <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span> Testimoni Klien
        </span>
        <h2 class="mt-4 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-brand-dark leading-tight">
          Mengapa Perusahaan Besar Memilih <span class="text-brand-red">Zipzap Garment</span>
        </h2>
        <!-- Garis Aksen Gradasi Merah di Bawah Judul -->
        <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
      </div>

      <!-- Video Grid -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
        
        <!-- Testimoni Video 1 -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-md hover:shadow-2xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col group">
          <!-- Top Accent Gradient Line -->
          <div class="h-1.5 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>

          <!-- Video Wrapper with Custom Cover -->
          <div 
            class="relative w-full aspect-video bg-neutral-950 overflow-hidden cursor-pointer" 
            onclick="playTestimonialVideo(this, 'https://www.youtube.com/embed/4Lm81oi4kK4?autoplay=1&amp;start=8&amp;rel=0')"
            aria-label="Putar video testimoni merchandise custom"
          >
            <!-- Thumbnail Image -->
            <img 
              src="https://img.youtube.com/vi/4Lm81oi4kK4/maxresdefault.jpg" 
              onerror="this.onerror=null;this.src='https://img.youtube.com/vi/4Lm81oi4kK4/hqdefault.jpg';" 
              alt="Testimoni Merchandise Custom Zipzap Garment" 
              class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
              loading="lazy"
            >
            <!-- Dark Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-black/30 group-hover:from-black/75 group-hover:via-black/25 transition-all duration-300"></div>

            <!-- Badge Kategori Merah di Pojok Kiri Atas -->
            <div class="absolute top-3.5 left-3.5 z-10">
              <span class="inline-flex items-center gap-1.5 bg-brand-red text-white text-[10px] sm:text-[11px] font-bold px-3 py-1 rounded-full shadow-md backdrop-blur-xs">
                <i class="fa-solid fa-play text-[8px]"></i> Merchandise Custom
              </span>
            </div>

            <!-- Durasi / Watermark YouTube Kecil di Pojok Kanan Atas -->
            <div class="absolute top-3.5 right-3.5 z-10">
              <span class="inline-flex items-center gap-1 bg-black/60 text-white/90 text-[10px] font-bold px-2.5 py-0.5 rounded-md backdrop-blur-sm border border-white/10">
                <i class="fa-brands fa-youtube text-red-500"></i> Video
              </span>
            </div>

            <!-- Tombol Play Lingkaran Merah Ber-Ring Putih di Tengah -->
            <div class="absolute inset-0 flex items-center justify-center z-10">
              <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-brand-red text-white flex items-center justify-center shadow-red-glow ring-4 ring-white/70 group-hover:ring-white group-hover:scale-110 group-hover:bg-brand-darkRed transition-all duration-300">
                <i class="fa-solid fa-play text-lg sm:text-xl ml-1 text-white"></i>
              </div>
            </div>

            <!-- Hint Text di Bawah Cover -->
            <div class="absolute bottom-2.5 left-3.5 right-3.5 z-10 flex items-center justify-between text-white/80 text-[11px] font-semibold pointer-events-none">
              <span class="drop-shadow-sm flex items-center gap-1.5"><i class="fa-solid fa-circle-play text-red-400"></i> Klik untuk putar</span>
              <span class="text-[9px] text-white/60 uppercase tracking-widest">ZIPZAP TV</span>
            </div>
          </div>

          <!-- Body Card -->
          <div class="p-6 flex-1 flex flex-col justify-between">
            <div>
              <span class="inline-flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-brand-red">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Merchandise &amp; Apparel
              </span>
              <h3 class="mt-2 text-lg font-extrabold text-brand-dark leading-snug group-hover:text-brand-red transition-colors">
                Pengembangan Desain &amp; Jahitan Custom untuk Klien Korporat
              </h3>
              <p class="mt-2.5 text-sm text-gray-600 leading-relaxed">
                Mulai dari pemilihan bahan grade-A, presisi bordir komputer, hingga pengemasan rapi siap distribusi untuk kebutuhan branding instansi.
              </p>
            </div>

            <!-- Footer Meta Info Tipis (Tanpa Tombol CTA) -->
            <div class="pt-3.5 mt-5 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
              <span class="inline-flex items-center gap-1.5 font-semibold text-gray-700">
                <i class="fa-solid fa-circle-check text-brand-red text-xs"></i> Klien Terverifikasi
              </span>
              <span class="inline-flex items-center gap-1 text-[11px] font-medium text-gray-400">
                <i class="fa-regular fa-clock text-[10px]"></i> Dokumentasi QC
              </span>
            </div>
          </div>
        </div>

        <!-- Testimoni Video 2 -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-md hover:shadow-2xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col group">
          <!-- Top Accent Gradient Line -->
          <div class="h-1.5 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>

          <!-- Video Wrapper with Custom Cover -->
          <div 
            class="relative w-full aspect-video bg-neutral-950 overflow-hidden cursor-pointer" 
            onclick="playTestimonialVideo(this, 'https://www.youtube.com/embed/R0W3BIJ97qw?autoplay=1&amp;start=6&amp;rel=0')"
            aria-label="Putar video testimoni seragam kerja"
          >
            <!-- Thumbnail Image -->
            <img 
              src="https://img.youtube.com/vi/R0W3BIJ97qw/maxresdefault.jpg" 
              onerror="this.onerror=null;this.src='https://img.youtube.com/vi/R0W3BIJ97qw/hqdefault.jpg';" 
              alt="Testimoni Seragam Kerja Polo Zipzap Garment" 
              class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
              loading="lazy"
            >
            <!-- Dark Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-black/30 group-hover:from-black/75 group-hover:via-black/25 transition-all duration-300"></div>

            <!-- Badge Kategori Merah di Pojok Kiri Atas -->
            <div class="absolute top-3.5 left-3.5 z-10">
              <span class="inline-flex items-center gap-1.5 bg-brand-red text-white text-[10px] sm:text-[11px] font-bold px-3 py-1 rounded-full shadow-md backdrop-blur-xs">
                <i class="fa-solid fa-play text-[8px]"></i> Seragam Kerja &amp; Polo
              </span>
            </div>

            <!-- Durasi / Watermark YouTube Kecil di Pojok Kanan Atas -->
            <div class="absolute top-3.5 right-3.5 z-10">
              <span class="inline-flex items-center gap-1 bg-black/60 text-white/90 text-[10px] font-bold px-2.5 py-0.5 rounded-md backdrop-blur-sm border border-white/10">
                <i class="fa-brands fa-youtube text-red-500"></i> Video
              </span>
            </div>

            <!-- Tombol Play Lingkaran Merah Ber-Ring Putih di Tengah -->
            <div class="absolute inset-0 flex items-center justify-center z-10">
              <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-brand-red text-white flex items-center justify-center shadow-red-glow ring-4 ring-white/70 group-hover:ring-white group-hover:scale-110 group-hover:bg-brand-darkRed transition-all duration-300">
                <i class="fa-solid fa-play text-lg sm:text-xl ml-1 text-white"></i>
              </div>
            </div>

            <!-- Hint Text di Bawah Cover -->
            <div class="absolute bottom-2.5 left-3.5 right-3.5 z-10 flex items-center justify-between text-white/80 text-[11px] font-semibold pointer-events-none">
              <span class="drop-shadow-sm flex items-center gap-1.5"><i class="fa-solid fa-circle-play text-red-400"></i> Klik untuk putar</span>
              <span class="text-[9px] text-white/60 uppercase tracking-widest">ZIPZAP TV</span>
            </div>
          </div>

          <!-- Body Card -->
          <div class="p-6 flex-1 flex flex-col justify-between">
            <div>
              <span class="inline-flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-brand-red">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Seragam Korporat
              </span>
              <h3 class="mt-2 text-lg font-extrabold text-brand-dark leading-snug group-hover:text-brand-red transition-colors">
                1.900+ Pcs Polo &amp; Seragam Kerja Presisi untuk Mitra Perusahaan
              </h3>
              <p class="mt-2.5 text-sm text-gray-600 leading-relaxed">
                Dipercaya menghadirkan seragam kerja berbahan Lacoste CVC &amp; Cotton Pique yang sejuk, jahitan rapi, dan tahan lama untuk aktivitas harian.
              </p>
            </div>

            <!-- Footer Meta Info Tipis (Tanpa Tombol CTA) -->
            <div class="pt-3.5 mt-5 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
              <span class="inline-flex items-center gap-1.5 font-semibold text-gray-700">
                <i class="fa-solid fa-circle-check text-brand-red text-xs"></i> Klien Terverifikasi
              </span>
              <span class="inline-flex items-center gap-1 text-[11px] font-medium text-gray-400">
                <i class="fa-regular fa-clock text-[10px]"></i> Seragam Korporat
              </span>
            </div>
          </div>
        </div>

        <!-- Testimoni Video 3 -->
        <div class="bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-md hover:shadow-2xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col group">
          <!-- Top Accent Gradient Line -->
          <div class="h-1.5 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>

          <!-- Video Wrapper with Custom Cover -->
          <div 
            class="relative w-full aspect-video bg-neutral-950 overflow-hidden cursor-pointer" 
            onclick="playTestimonialVideo(this, 'https://www.youtube.com/embed/RFXqzlEFxpY?autoplay=1&amp;start=6&amp;rel=0')"
            aria-label="Putar video testimoni kaos event"
          >
            <!-- Thumbnail Image -->
            <img 
              src="https://img.youtube.com/vi/RFXqzlEFxpY/maxresdefault.jpg" 
              onerror="this.onerror=null;this.src='https://img.youtube.com/vi/RFXqzlEFxpY/hqdefault.jpg';" 
              alt="Testimoni Kaos Event Gathering Zipzap Garment" 
              class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
              loading="lazy"
            >
            <!-- Dark Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-black/30 group-hover:from-black/75 group-hover:via-black/25 transition-all duration-300"></div>

            <!-- Badge Kategori Merah di Pojok Kiri Atas -->
            <div class="absolute top-3.5 left-3.5 z-10">
              <span class="inline-flex items-center gap-1.5 bg-brand-red text-white text-[10px] sm:text-[11px] font-bold px-3 py-1 rounded-full shadow-md backdrop-blur-xs">
                <i class="fa-solid fa-play text-[8px]"></i> Kaos Gathering &amp; Event
              </span>
            </div>

            <!-- Durasi / Watermark YouTube Kecil di Pojok Kanan Atas -->
            <div class="absolute top-3.5 right-3.5 z-10">
              <span class="inline-flex items-center gap-1 bg-black/60 text-white/90 text-[10px] font-bold px-2.5 py-0.5 rounded-md backdrop-blur-sm border border-white/10">
                <i class="fa-brands fa-youtube text-red-500"></i> Video
              </span>
            </div>

            <!-- Tombol Play Lingkaran Merah Ber-Ring Putih di Tengah -->
            <div class="absolute inset-0 flex items-center justify-center z-10">
              <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-brand-red text-white flex items-center justify-center shadow-red-glow ring-4 ring-white/70 group-hover:ring-white group-hover:scale-110 group-hover:bg-brand-darkRed transition-all duration-300">
                <i class="fa-solid fa-play text-lg sm:text-xl ml-1 text-white"></i>
              </div>
            </div>

            <!-- Hint Text di Bawah Cover -->
            <div class="absolute bottom-2.5 left-3.5 right-3.5 z-10 flex items-center justify-between text-white/80 text-[11px] font-semibold pointer-events-none">
              <span class="drop-shadow-sm flex items-center gap-1.5"><i class="fa-solid fa-circle-play text-red-400"></i> Klik untuk putar</span>
              <span class="text-[9px] text-white/60 uppercase tracking-widest">ZIPZAP TV</span>
            </div>
          </div>

          <!-- Body Card -->
          <div class="p-6 flex-1 flex flex-col justify-between">
            <div>
              <span class="inline-flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-brand-red">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Event &amp; Komunitas
              </span>
              <h3 class="mt-2 text-lg font-extrabold text-brand-dark leading-snug group-hover:text-brand-red transition-colors">
                Produksi Kaos Event &amp; Family Gathering Tepat Waktu
              </h3>
              <p class="mt-2.5 text-sm text-gray-600 leading-relaxed">
                Kapasitas produksi skala besar dengan standar QC berlapis memastikan hasil sablon dan jahitan seragam komunitas selesai tepat sebelum acara.
              </p>
            </div>

            <!-- Footer Meta Info Tipis (Tanpa Tombol CTA) -->
            <div class="pt-3.5 mt-5 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
              <span class="inline-flex items-center gap-1.5 font-semibold text-gray-700">
                <i class="fa-solid fa-circle-check text-brand-red text-xs"></i> Klien Terverifikasi
              </span>
              <span class="inline-flex items-center gap-1 text-[11px] font-medium text-gray-400">
                <i class="fa-regular fa-clock text-[10px]"></i> Event &amp; Gathering
              </span>
            </div>
          </div>
        </div>
    </div>
  </section>

  <!-- ==================== 4. TENTANG KAMI & LOKASI (SESUAI DESAIN MOCKUP) ==================== -->
  <section id="tentang-kami" class="py-16 lg:py-24 section-dark-hero relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
        
        <!-- Kiri: Image Carousel dengan Partial Peek Slide Kanan & Badge 18+ Tahun -->
        <div class="lg:col-span-5 relative">
          <!-- Frame Carousel dengan Sudut Membulat -->
          <div class="relative overflow-hidden rounded-[28px] bg-gray-50 border border-gray-100 shadow-sm">
            <!-- Track Slides (Geser Mulus dengan Gap) -->
            <div id="about-carousel-track" class="flex gap-3 transition-transform duration-500 ease-out select-none">
              
              <!-- Slide 1: Polo Shirts on Hanger (Brown, Red, White, Gray, Black) -->
              <div class="w-[84%] shrink-0 aspect-[4/5] rounded-[24px] overflow-hidden bg-gray-100">
                <img 
                  src="https://images.unsplash.com/photo-1586363104862-3a5e2ab60d99?auto=format&fit=crop&w=900&q=80" 
                  onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=900&q=80';"
                  alt="Koleksi Polo Shirt dan Kaos Beragam Warna PT Zipzap Garment" 
                  class="w-full h-full object-cover"
                >
              </div>

              <!-- Slide 2: Workshop & Sewing Facility (Workers Sewing Polo Garment) -->
              <div class="w-[84%] shrink-0 aspect-[4/5] rounded-[24px] overflow-hidden bg-gray-100">
                <img 
                  src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=900&q=80" 
                  onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1604014237800-1c9102c219da?auto=format&fit=crop&w=900&q=80';"
                  alt="Aktivitas Produksi dan Tim Workshop Garment Zipzap" 
                  class="w-full h-full object-cover"
                >
              </div>

              <!-- Slide 3: Bahan Kain Lacoste CVC & Bordir Presisi -->
              <div class="w-[84%] shrink-0 aspect-[4/5] rounded-[24px] overflow-hidden bg-gray-100">
                <img 
                  src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?auto=format&fit=crop&w=900&q=80" 
                  alt="Quality Control dan Pemilihan Bahan Kain Premium" 
                  class="w-full h-full object-cover"
                >
              </div>

            </div>

            <!-- Red Experience Badge Overlapping Bottom Right (Sesuai Gambar) -->
            <div class="absolute bottom-4 right-4 sm:bottom-5 sm:right-5 bg-brand-red text-white rounded-2xl p-4 sm:p-5 shadow-2xl max-w-[245px] sm:max-w-[260px] z-20">
              <div class="flex items-center gap-3">
                <span class="text-3xl sm:text-4xl font-extrabold leading-none">18+</span>
                <span class="text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider leading-tight text-red-100">
                  TAHUN DEDIKASI<br>INDUSTRI GARMEN
                </span>
              </div>
              <p class="mt-2.5 text-[11px] sm:text-xs text-white/90 leading-relaxed font-normal">
                Melayani skala korporasi BUMN, swasta nasional, instansi, hingga event berskala besar.
              </p>
            </div>
          </div>

          <!-- Tombol Navigasi Carousel (< dan >) di Bawah Gambar Sesuai Mockup -->
          <div class="mt-4 flex items-center justify-center sm:justify-start gap-2">
            <button 
              type="button" 
              onclick="slideAboutCarousel(-1)" 
              class="w-9 h-9 rounded-lg border border-gray-200 bg-white text-gray-700 hover:text-brand-red hover:border-brand-red hover:shadow-xs flex items-center justify-center transition-all cursor-pointer"
              aria-label="Slide sebelumnya"
            >
              <i class="fa-solid fa-chevron-left text-xs"></i>
            </button>
            <button 
              type="button" 
              onclick="slideAboutCarousel(1)" 
              class="w-9 h-9 rounded-lg border border-gray-200 bg-white text-gray-700 hover:text-brand-red hover:border-brand-red hover:shadow-xs flex items-center justify-center transition-all cursor-pointer"
              aria-label="Slide berikutnya"
            >
              <i class="fa-solid fa-chevron-right text-xs"></i>
            </button>
          </div>
        </div>

        <!-- Kanan: Narasi & 2 Kartu Lokasi (Office Representative & Production Center) -->
        <div class="lg:col-span-7 pt-2 lg:pt-0">
          <span class="text-sm sm:text-base font-semibold text-brand-red tracking-normal">
            Tentang Kami &amp; Lokasi
          </span>
          <h2 class="mt-2 text-2xl sm:text-3xl lg:text-[34px] font-extrabold text-white leading-tight tracking-tight">
            Spesialis Konveksi Kaos &amp; Polo dengan <span class="text-brand-red">Standar Kualitas Korporat</span>
          </h2>
          <p class="mt-3.5 text-gray-300 text-sm sm:text-base leading-relaxed">
            Lebih dari 18 tahun menghadirkan seragam, kaos, dan merchandise premium dengan kapasitas besar dan hasil presisi.
          </p>

          <!-- 2 Kartu Lokasi Berdampingan Sesuai Mockup Gambar -->
          <div class="mt-7 grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
            
            <!-- Kartu 1: Office Representative -->
            <div class="rounded-2xl border border-gray-200 bg-white shadow-xs overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
              <div class="p-4 sm:p-5">
                <div class="flex items-start gap-3">
                  <div class="w-10 h-10 rounded-xl bg-brand-red text-white flex items-center justify-center shadow-xs shrink-0">
                    <i class="fa-solid fa-hotel text-base text-white"></i>
                  </div>
                  <div>
                    <h3 class="text-sm font-bold text-gray-900 leading-snug">Office Representative</h3>
                    <p id="office-address-text" class="text-xs text-gray-500 mt-0.5 font-normal leading-relaxed">
                      Jl. Bintaro Tengah, Jakarta Selatan
                    </p>
                  </div>
                </div>

                <!-- Filter Wilayah Jakarta, Bogor, Depok (Pills) -->
                <div class="mt-4 flex items-center gap-2">
                  <button type="button" onclick="switchOfficeRegion('jakarta', this)" class="office-region-btn px-4 py-1 rounded-full text-xs font-semibold bg-brand-darkRed text-white shadow-xs transition-all cursor-pointer">
                    Jakarta
                  </button>
                  <button type="button" onclick="switchOfficeRegion('bogor', this)" class="office-region-btn px-4 py-1 rounded-full text-xs font-medium border border-gray-200 bg-white text-gray-600 hover:border-brand-red hover:text-brand-red transition-all cursor-pointer">
                    Bogor
                  </button>
                  <button type="button" onclick="switchOfficeRegion('depok', this)" class="office-region-btn px-4 py-1 rounded-full text-xs font-medium border border-gray-200 bg-white text-gray-600 hover:border-brand-red hover:text-brand-red transition-all cursor-pointer">
                    Depok
                  </button>
                </div>
              </div>

              <!-- Peta Lokasi Card 1 dengan Tombol Maps di Kiri Atas -->
              <div class="relative h-40 bg-slate-100 border-t border-gray-100 overflow-hidden">
                <a id="office-map-link" href="https://maps.google.com/?q=Jl.+Bintaro+Tengah,+Pesanggrahan,+Jakarta+Selatan" target="_blank" rel="noopener noreferrer" class="absolute top-2.5 left-2.5 z-10 inline-flex items-center gap-1.5 bg-white/95 backdrop-blur-xs text-[11px] font-semibold text-gray-700 hover:text-brand-red px-2 py-0.5 rounded border border-gray-200 shadow-xs transition-colors">
                  <span>Maps</span>
                  <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                </a>

                <iframe
                  id="office-map-iframe"
                  src="https://maps.google.com/maps?q=Jl.%20Bintaro%20Tengah%2C%20Pesanggrahan%2C%20Jakarta%20Selatan&amp;z=14&amp;output=embed"
                  title="Peta lokasi Office Zipzap Garment"
                  class="w-full h-full"
                  style="border:0;"
                  loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
              </div>
            </div>

            <!-- Kartu 2: Production Center -->
            <div class="rounded-2xl border border-gray-200 bg-white shadow-xs overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
              <div class="p-4 sm:p-5">
                <div class="flex items-start gap-3">
                  <div class="w-10 h-10 rounded-xl bg-brand-red text-white flex items-center justify-center shadow-xs shrink-0">
                    <i class="fa-solid fa-industry text-base text-white"></i>
                  </div>
                  <div>
                    <h3 class="text-sm font-bold text-gray-900 leading-snug">Production Center</h3>
                    <div class="mt-1">
                      <span class="inline-block bg-red-50 text-brand-red text-[11px] font-bold px-2.5 py-0.5 rounded-full border border-red-100/80">
                        Yogyakarta &mdash; Main Facility
                      </span>
                    </div>
                  </div>
                </div>
                <p class="text-xs text-gray-500 mt-3 font-normal leading-relaxed">
                  Bantul, Daerah Istimewa Yogyakarta
                </p>
              </div>

              <!-- Peta Lokasi Card 2 dengan Tombol Maps di Kiri Atas -->
              <div class="relative h-40 bg-slate-100 border-t border-gray-100 overflow-hidden">
                <a href="https://maps.google.com/?q=Bantul,+Daerah+Istimewa+Yogyakarta" target="_blank" rel="noopener noreferrer" class="absolute top-2.5 left-2.5 z-10 inline-flex items-center gap-1.5 bg-white/95 backdrop-blur-xs text-[11px] font-semibold text-gray-700 hover:text-brand-red px-2 py-0.5 rounded border border-gray-200 shadow-xs transition-colors">
                  <span>Maps</span>
                  <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                </a>

                <iframe
                  src="https://maps.google.com/maps?q=Jl.%20Menayu%20Lor%20No.112%2C%20Tirtonirmolo%2C%20Kasihan%2C%20Bantul%2C%20Yogyakarta&amp;z=14&amp;output=embed"
                  title="Peta lokasi Production Center Zipzap Garment"
                  class="w-full h-full"
                  style="border:0;"
                  loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
              </div>
            </div>

          </div>
        </div>
    </div>
  </section>

  <!-- ==================== 5. LAYANAN & KATALOG PRODUK INTERAKTIF ==================== -->
  <section id="katalog" class="py-16 lg:py-24 bg-gray-50 mesh-accent border-y border-gray-200/70">
    <div id="layanan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Section Header -->
      <div class="text-center max-w-2xl mx-auto">
        <span class="inline-flex items-center gap-2 text-[11px] sm:text-xs font-extrabold uppercase tracking-[0.16em] text-brand-red bg-red-100/80 border border-red-200/70 px-4 py-1.5 rounded-full shadow-xs">
          <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span> Layanan &amp; Katalog Produk
        </span>
        <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-brand-dark leading-tight">
          Solusi Garmen Lengkap untuk <span class="text-brand-red">Kebutuhan Instansi Anda</span>
        </h2>
        <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-3.5"></div>
      </div>

      <!-- Filter Tabs Interaktif sesuai Spesifikasi -->
      <div class="mt-8 flex flex-wrap items-center justify-center gap-2.5" id="catalog-filters">
        <button type="button" data-filter="all" class="filter-btn active px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-brand-red text-white shadow-red-soft transition-all cursor-pointer">
          Semua Produk
        </button>
        <button type="button" data-filter="polo" class="filter-btn px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-white text-gray-700 hover:text-brand-red border border-gray-200 transition-all cursor-pointer">
          Seragam Perusahaan / Polo
        </button>
        <button type="button" data-filter="gathering" class="filter-btn px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-white text-gray-700 hover:text-brand-red border border-gray-200 transition-all cursor-pointer">
          Kaos Event & Gathering
        </button>
        <button type="button" data-filter="merchandise" class="filter-btn px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-white text-gray-700 hover:text-brand-red border border-gray-200 transition-all cursor-pointer">
          Merchandise & Sablon
        </button>
      </div>

      <!-- Grid Kartu Produk -->
      <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="catalog-grid">
        
        <!-- Produk 1: Polo Shirt Korporat (Lacoste CVC/Pique) -->
        <div class="catalog-card bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col group" data-category="polo">
          <div class="h-1 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>
          <div class="relative h-64 bg-gradient-to-b from-slate-100 to-slate-200/70 overflow-hidden">
            <img 
              src="{{ asset('storage/site-assets/' . rawurlencode('poloshirt seragam perusahaan lintec.webp')) }}" 
              onerror="this.onerror=null;this.src='https://placehold.co/500x400/111827/FFFFFF?text=Polo+Shirt+Korporat';"
              alt="Seragam Polo Shirt Lacoste CVC/Pique" 
              class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
              loading="lazy"
            />
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-black/20 to-transparent"></div>
            <span class="absolute top-3 left-3 bg-brand-red text-white text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shadow-md">
              Best Seller
            </span>
          </div>
          <div class="p-5 flex-1 flex flex-col justify-between">
            <div>
              <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-brand-red uppercase tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Seragam Perusahaan / Polo
              </span>
              <h3 class="mt-1.5 text-lg font-extrabold text-brand-dark group-hover:text-brand-red transition-colors">Polo Shirt Lacoste Pique</h3>
              <p class="mt-2 text-xs text-gray-600 leading-relaxed">
                Bahan <strong>Lacoste CVC / Cotton Pique</strong> berpori sejuk, kerah rib kokoh, kombinasi list kerah &amp; manset, serta bordir komputer presisi.
              </p>
              <div class="mt-3.5 flex flex-wrap gap-1.5">
                <span class="text-[10px] font-semibold bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg border border-gray-200/70">Lacoste CVC/Pique</span>
                <span class="text-[10px] font-semibold bg-brand-lightRed text-brand-red px-2.5 py-1 rounded-lg border border-red-100">Bordir Komputer</span>
              </div>
            </div>
            <div class="mt-5 pt-4 border-t border-gray-100">
              <button type="button" onclick="openOrderModal('Polo Shirt Lacoste Pique')" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white text-xs font-bold shadow-red-soft hover:shadow-red-glow transition-all cursor-pointer">
                <span>Pesan Cepat</span>
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
              </button>
            </div>
          </div>
        </div>

        <!-- Produk 2: Polo Shirt Kombinasi Raglan / Sporty -->
        <div class="catalog-card bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col group" data-category="polo">
          <div class="h-1 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>
          <div class="relative h-64 bg-gradient-to-b from-slate-100 to-slate-200/70 overflow-hidden">
            <img 
              src="{{ asset('storage/site-assets/produk-polo2.jpeg') }}" 
              onerror="this.onerror=null;this.src='https://placehold.co/9B0A21/FFFFFF?text=Polo+Custom+Two-Tone';"
              alt="Seragam Polo Kombinasi Warna Perusahaan" 
              class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
              loading="lazy"
            />
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-black/20 to-transparent"></div>
            <span class="absolute top-3 left-3 bg-neutral-900/85 backdrop-blur-xs text-white text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shadow-md">
              Custom Warna
            </span>
          </div>
          <div class="p-5 flex-1 flex flex-col justify-between">
            <div>
              <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-brand-red uppercase tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Seragam Perusahaan / Polo
              </span>
              <h3 class="mt-1.5 text-lg font-extrabold text-brand-dark group-hover:text-brand-red transition-colors">Polo Custom Two-Tone</h3>
              <p class="mt-2 text-xs text-gray-600 leading-relaxed">
                Desain kombinasi 2–3 warna identitas perusahaan berbahan <strong>Lacoste Cotton Pique</strong> lembut, tidak mudah melar atau pudar.
              </p>
              <div class="mt-3.5 flex flex-wrap gap-1.5">
                <span class="text-[10px] font-semibold bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg border border-gray-200/70">Cotton Pique</span>
                <span class="text-[10px] font-semibold bg-brand-lightRed text-brand-red px-2.5 py-1 rounded-lg border border-red-100">Custom Warna</span>
              </div>
            </div>
            <div class="mt-5 pt-4 border-t border-gray-100">
              <button type="button" onclick="openOrderModal('Polo Custom Two-Tone')" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white text-xs font-bold shadow-red-soft hover:shadow-red-glow transition-all cursor-pointer">
                <span>Pesan Cepat</span>
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
              </button>
            </div>
          </div>
        </div>

        <!-- Produk 3: Kaos Event & Gathering (Cotton Combed 24s / 30s) -->
        <div class="catalog-card bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col group" data-category="gathering">
          <div class="h-1 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>
          <div class="relative h-64 bg-gradient-to-b from-slate-100 to-slate-200/70 overflow-hidden">
            <img 
              src="{{ asset('storage/site-assets/' . rawurlencode('kaos gathering labiru tour.webp')) }}" 
              onerror="this.onerror=null;this.src='https://placehold.co/C8102E/FFFFFF?text=Kaos+Gathering+Combed';"
              alt="Kaos Event dan Gathering Cotton Combed 24s/30s" 
              class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
              loading="lazy"
            />
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-black/20 to-transparent"></div>
            <span class="absolute top-3 left-3 bg-brand-dark text-white text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shadow-md">
              Favorit Gathering
            </span>
          </div>
          <div class="p-5 flex-1 flex flex-col justify-between">
            <div>
              <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-brand-red uppercase tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Kaos Event &amp; Gathering
              </span>
              <h3 class="mt-1.5 text-lg font-extrabold text-brand-dark group-hover:text-brand-red transition-colors">Kaos Gathering Combed 24s/30s</h3>
              <p class="mt-2 text-xs text-gray-600 leading-relaxed">
                100% <strong>Cotton Combed 24s / 30s</strong> super adem untuk aktivitas outdoor maupun family gathering. Sablon Plastisol / DTF tajam.
              </p>
              <div class="mt-3.5 flex flex-wrap gap-1.5">
                <span class="text-[10px] font-semibold bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg border border-gray-200/70">Combed 24s/30s</span>
                <span class="text-[10px] font-semibold bg-brand-lightRed text-brand-red px-2.5 py-1 rounded-lg border border-red-100">Plastisol / DTF</span>
              </div>
            </div>
            <div class="mt-5 pt-4 border-t border-gray-100">
              <button type="button" onclick="openOrderModal('Kaos Gathering Combed 24s/30s')" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white text-xs font-bold shadow-red-soft hover:shadow-red-glow transition-all cursor-pointer">
                <span>Pesan Cepat</span>
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
              </button>
            </div>
          </div>
        </div>

        <!-- Produk 4: Merchandise & Sablon Perusahaan -->
        <div class="catalog-card bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col group" data-category="merchandise">
          <div class="h-1 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>
          <div class="relative h-64 bg-gradient-to-b from-slate-100 to-slate-200/70 overflow-hidden">
            <img 
              src="{{ asset('storage/site-assets/' . rawurlencode('kaos merchandise rapid tyres.webp')) }}" 
              onerror="this.onerror=null;this.src='https://placehold.co/1F2937/FFFFFF?text=Merchandise+dan+Sablon';"
              alt="Kaos Merchandise Promosi dan Sablon Custom" 
              class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
              loading="lazy"
            />
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-black/20 to-transparent"></div>
            <span class="absolute top-3 left-3 bg-neutral-900/85 backdrop-blur-xs text-white text-[10px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shadow-md">
              Sablon Presisi
            </span>
          </div>
          <div class="p-5 flex-1 flex flex-col justify-between">
            <div>
              <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-brand-red uppercase tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> Merchandise &amp; Sablon
              </span>
              <h3 class="mt-1.5 text-lg font-extrabold text-brand-dark group-hover:text-brand-red transition-colors">Kaos Merchandise &amp; Promosi</h3>
              <p class="mt-2 text-xs text-gray-600 leading-relaxed">
                Pilihan <strong>Cotton Combed 30s</strong> atau CVC dengan kemasan polybag individual, hangtag custom, dan sablon full-color presisi tinggi.
              </p>
              <div class="mt-3.5 flex flex-wrap gap-1.5">
                <span class="text-[10px] font-semibold bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg border border-gray-200/70">Custom Packaging</span>
                <span class="text-[10px] font-semibold bg-brand-lightRed text-brand-red px-2.5 py-1 rounded-lg border border-red-100">Discharge / DTF</span>
              </div>
            </div>
            <div class="mt-5 pt-4 border-t border-gray-100">
              <button type="button" onclick="openOrderModal('Kaos Merchandise & Promosi')" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white text-xs font-bold shadow-red-soft hover:shadow-red-glow transition-all cursor-pointer">
                <span>Pesan Cepat</span>
                <i class="fa-solid fa-arrow-right text-[11px]"></i>
              </button>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

  <!-- ==================== 7. ALUR PEMESANAN MUDAH (4 LANGKAH) ==================== -->
  <section class="py-16 lg:py-24 section-dark-hero">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto">
        <span class="inline-block text-xs font-extrabold tracking-[0.18em] text-brand-red uppercase mb-2">
          PROSES KERJA TRANSPARAN
        </span>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-white">
          4 Langkah Mudah <span class="text-brand-red">Pesan di ZIPZAP</span>
        </h2>
      </div>

      <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 relative">
        <!-- Step 1 -->
        <div class="relative bg-white rounded-3xl p-6 border border-gray-200 shadow-card hover:border-brand-red transition-all">
          <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-brand-lightRed text-brand-red flex items-center justify-center text-xl">
              <i class="fa-solid fa-comments text-brand-red"></i>
            </div>
            <span class="text-3xl font-black text-gray-200 select-none">01</span>
          </div>
          <h3 class="text-lg font-extrabold text-brand-dark">Konsultasi & Desain</h3>
          <p class="mt-2 text-xs sm:text-sm text-gray-600 leading-relaxed">
            Diskusikan kebutuhan model, jumlah, dan logo. Tim desainer kami siap membantu membuatkan mockup 3D gratis.
          </p>
        </div>

        <!-- Step 2 -->
        <div class="relative bg-white rounded-3xl p-6 border border-gray-200 shadow-card hover:border-brand-red transition-all">
          <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-brand-lightRed text-brand-red flex items-center justify-center text-xl">
              <i class="fa-solid fa-file-invoice-dollar text-brand-red"></i>
            </div>
            <span class="text-3xl font-black text-gray-200 select-none">02</span>
          </div>
          <h3 class="text-lg font-extrabold text-brand-dark">Pilih Bahan & Penawaran</h3>
          <p class="mt-2 text-xs sm:text-sm text-gray-600 leading-relaxed">
            Tentukan katalog kain & warna terbaik. Kami terbitkan surat penawaran resmi (quotation) beserta sampel fisik bila perlu.
          </p>
        </div>

        <!-- Step 3 -->
        <div class="relative bg-white rounded-3xl p-6 border border-gray-200 shadow-card hover:border-brand-red transition-all">
          <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-brand-lightRed text-brand-red flex items-center justify-center text-xl">
              <i class="fa-solid fa-gears text-brand-red"></i>
            </div>
            <span class="text-3xl font-black text-gray-200 select-none">03</span>
          </div>
          <h3 class="text-lg font-extrabold text-brand-dark">Proses Produksi & QC</h3>
          <p class="mt-2 text-xs sm:text-sm text-gray-600 leading-relaxed">
            Produksi dikerjakan tenaga ahli dengan update progres berkala serta inspeksi Quality Control berlapis di setiap unit.
          </p>
        </div>

        <!-- Step 4 -->
        <div class="relative bg-white rounded-3xl p-6 border border-gray-200 shadow-card hover:border-brand-red transition-all">
          <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-brand-red text-white flex items-center justify-center text-xl shadow-md">
              <i class="fa-solid fa-truck-fast text-white"></i>
            </div>
            <span class="text-3xl font-black text-gray-200 select-none">04</span>
          </div>
          <h3 class="text-lg font-extrabold text-brand-dark">Pengiriman Tepat Waktu</h3>
          <p class="mt-2 text-xs sm:text-sm text-gray-600 leading-relaxed">
            Seragam dikemas rapi per ukuran dan dikirim aman ke seluruh wilayah Indonesia sesuai jadwal yang disepakati.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================== 8. TESTIMONI KLIEN & CTA BANNER ==================== -->
  <section class="py-16 lg:py-20 bg-gray-50 border-t border-gray-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Testimoni Klien -->
      <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="inline-block text-xs font-extrabold tracking-[0.18em] text-brand-red uppercase mb-2">
          KATA MEREKA TENTANG KAMI
        </span>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark">
          Kepercayaan dari <span class="text-brand-red">Mitra Korporat</span>
        </h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
        <!-- Testimoni 1 -->
        <div class="bg-white rounded-3xl p-6 border border-gray-200/80 shadow-card">
          <div class="flex items-center gap-1 text-amber-400 text-xs mb-3">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p class="text-sm text-gray-600 italic leading-relaxed">
            "Sudah 4 tahun berturut-turut percayakan pengadaan 1.200 pcs kaos polo seragam kantor ke PT Zipzap Garment. Bahan adem, bordir sangat rapat, dan tidak pernah telat deadline."
          </p>
          <div class="mt-5 pt-4 border-t border-gray-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-brand-red text-white font-bold flex items-center justify-center text-sm">AR</div>
            <div>
              <h4 class="text-sm font-extrabold text-brand-dark">Andi Rahmadhani</h4>
              <p class="text-xs text-gray-500">Head of General Affairs â€” Perusahaan Logistik</p>
            </div>
          </div>
        </div>

        <!-- Testimoni 2 -->
        <div class="bg-white rounded-3xl p-6 border border-gray-200/80 shadow-card">
          <div class="flex items-center gap-1 text-amber-400 text-xs mb-3">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p class="text-sm text-gray-600 italic leading-relaxed">
            "Untuk acara family gathering nasional kami pesan 850 kaos cotton combed. Tim Zipzap sangat responsif bantu revisi mockup dan packing-nya sudah dipisah per divisi."
          </p>
          <div class="mt-5 pt-4 border-t border-gray-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-brand-dark text-white font-bold flex items-center justify-center text-sm">NS</div>
            <div>
              <h4 class="text-sm font-extrabold text-brand-dark">Nadia Salsabila</h4>
              <p class="text-xs text-gray-500">HR & Internal Event Committee</p>
            </div>
          </div>
        </div>

        <!-- Testimoni 3 -->
        <div class="bg-white rounded-3xl p-6 border border-gray-200/80 shadow-card">
          <div class="flex items-center gap-1 text-amber-400 text-xs mb-3">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p class="text-sm text-gray-600 italic leading-relaxed">
            "Kualitas jahitan kemeja PDH dan jaket operasional tim lapangan sangat kokoh. Administrasi penawaran dan faktur pajak juga lengkap untuk kebutuhan korporasi."
          </p>
          <div class="mt-5 pt-4 border-t border-gray-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-brand-red text-white font-bold flex items-center justify-center text-sm">BP</div>
            <div>
              <h4 class="text-sm font-extrabold text-brand-dark">Budi Prasetyo</h4>
              <p class="text-xs text-gray-500">Procurement Manager â€” Sektor Energi & Konstruksi</p>
            </div>
          </div>
        </div>
      </div>

      <!-- CTA Banner & Form Konsultasi & Mockup Desain Gratis -->
      <div id="konsultasi" class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-brand-red via-brand-darkRed to-neutral-950 text-white p-5 sm:p-7 lg:p-8 shadow-red-glow border border-white/10">
        <!-- Aksen Dekoratif Halus -->
        <div class="pointer-events-none absolute inset-0 opacity-15" style="background-image: radial-gradient(rgba(255,255,255,0.45) 1px, transparent 1px); background-size: 20px 20px;"></div>
        <div class="pointer-events-none absolute -top-24 -right-24 w-72 h-72 rounded-full bg-red-400/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-black/40 blur-3xl"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
          
          <!-- Kolom Kiri: Informasi & Keunggulan Konsultasi -->
          <div class="lg:col-span-5 text-center lg:text-left">
            <span class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm border border-white/20 text-white text-[11px] font-extrabold uppercase tracking-wider px-3.5 py-1 rounded-full mb-3">
              <span class="w-1.5 h-1.5 rounded-full bg-red-300 animate-pulse"></span>
              Konsultasi &amp; Mockup Desain Gratis
            </span>
            <h2 class="text-xl sm:text-2xl lg:text-[28px] font-extrabold leading-tight tracking-tight">
              Siap Mewujudkan Seragam Terbaik untuk Perusahaan Anda?
            </h2>
            <p class="mt-2.5 text-xs sm:text-sm text-red-100/95 leading-relaxed">
              Konsultasikan spesifikasi bahan, estimasi harga grosir, dan jadwal produksi bersama tim konsultan PT Zipzap Garment sekarang juga.
            </p>

            <div class="mt-4 space-y-2 text-left max-w-md mx-auto lg:mx-0">
              <div class="flex items-center gap-3 rounded-xl bg-white/10 backdrop-blur-xs border border-white/15 px-3.5 py-2 text-xs sm:text-sm text-red-50">
                <span class="w-6 h-6 rounded-lg bg-white text-brand-red flex items-center justify-center shrink-0 shadow-xs">
                  <i class="fa-solid fa-pen-ruler text-[11px]"></i>
                </span>
                <span><strong class="text-white">Gratis Mockup Desain</strong> sebelum masuk produksi</span>
              </div>
              <div class="flex items-center gap-3 rounded-xl bg-white/10 backdrop-blur-xs border border-white/15 px-3.5 py-2 text-xs sm:text-sm text-red-50">
                <span class="w-6 h-6 rounded-lg bg-white text-brand-red flex items-center justify-center shrink-0 shadow-xs">
                  <i class="fa-solid fa-swatchbook text-[11px]"></i>
                </span>
                <span><strong class="text-white">Penawaran Resmi &amp; Sampel Bahan</strong> korporat</span>
              </div>
              <div class="flex items-center gap-3 rounded-xl bg-white/10 backdrop-blur-xs border border-white/15 px-3.5 py-2 text-xs sm:text-sm text-red-50">
                <span class="w-6 h-6 rounded-lg bg-white text-brand-red flex items-center justify-center shrink-0 shadow-xs">
                  <i class="fa-brands fa-whatsapp text-xs"></i>
                </span>
                <span><strong class="text-white">Respon Cepat Konsultan</strong> langsung via WhatsApp</span>
              </div>
            </div>
          </div>

          <!-- Kolom Kanan: Form Pengisian Konsultasi & Mockup Desain Gratis -->
          <div class="lg:col-span-7">
            <div class="bg-white text-brand-dark rounded-2xl overflow-hidden shadow-2xl border border-white/30">
              <div class="h-1.5 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>
              <div class="p-4 sm:p-5 lg:p-6">
                <div class="flex items-start justify-between gap-3 mb-3.5">
                  <div>
                    <h3 class="text-lg sm:text-xl font-extrabold text-brand-dark">Form Konsultasi &amp; Mockup Gratis</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Isi data kebutuhan Anda untuk mendapatkan mockup dan estimasi terbaik.</p>
                  </div>
                  <span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-brand-lightRed text-brand-red text-[10px] font-extrabold uppercase tracking-wider shrink-0">
                    <i class="fa-solid fa-bolt text-[9px]"></i> Fast Respon
                  </span>
                </div>

                <form id="consultation-form" class="space-y-2.5" novalidate>
                  @csrf
                  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-2.5">
                    <div>
                      <label for="consult-name" class="block text-[11px] font-bold text-gray-700 mb-1">Nama Lengkap / PIC <span class="text-brand-red">*</span></label>
                      <input type="text" id="consult-name" name="name" required placeholder="Contoh: Budi Santoso" class="w-full rounded-xl border border-gray-200 bg-slate-50 px-3 py-2 text-xs sm:text-sm text-brand-dark placeholder:text-gray-400 focus:bg-white focus:border-brand-red focus:ring-2 focus:ring-brand-red/15 focus:outline-none transition-all" />
                    </div>
                    <div>
                      <label for="consult-whatsapp" class="block text-[11px] font-bold text-gray-700 mb-1">Nomor WhatsApp <span class="text-brand-red">*</span></label>
                      <input type="tel" id="consult-whatsapp" name="whatsapp" required inputmode="numeric" maxlength="15" placeholder="081234567890" class="w-full rounded-xl border border-gray-200 bg-slate-50 px-3 py-2 text-xs sm:text-sm text-brand-dark placeholder:text-gray-400 focus:bg-white focus:border-brand-red focus:ring-2 focus:ring-brand-red/15 focus:outline-none transition-all" />
                    </div>
                    <div>
                      <label for="consult-institution" class="block text-[11px] font-bold text-gray-700 mb-1">Perusahaan / Instansi</label>
                      <input type="text" id="consult-institution" name="institution" placeholder="PT Maju Bersama" class="w-full rounded-xl border border-gray-200 bg-slate-50 px-3 py-2 text-xs sm:text-sm text-brand-dark placeholder:text-gray-400 focus:bg-white focus:border-brand-red focus:ring-2 focus:ring-brand-red/15 focus:outline-none transition-all" />
                    </div>
                    <div>
                      <label for="consult-city" class="block text-[11px] font-bold text-gray-700 mb-1">Wilayah / Kota</label>
                      <input type="text" id="consult-city" name="city" placeholder="Jakarta Selatan" class="w-full rounded-xl border border-gray-200 bg-slate-50 px-3 py-2 text-xs sm:text-sm text-brand-dark placeholder:text-gray-400 focus:bg-white focus:border-brand-red focus:ring-2 focus:ring-brand-red/15 focus:outline-none transition-all" />
                    </div>
                    <div>
                      <label for="consult-product" class="block text-[11px] font-bold text-gray-700 mb-1">Jenis Produk <span class="text-brand-red">*</span></label>
                      <div class="relative">
                        <select id="consult-product" name="product" required class="w-full appearance-none rounded-xl border border-gray-200 bg-slate-50 pl-3 pr-8 py-2 text-xs sm:text-sm text-brand-dark focus:bg-white focus:border-brand-red focus:ring-2 focus:ring-brand-red/15 focus:outline-none transition-all">
                          <option value="" selected disabled>Pilih Produk</option>
                          <option value="Polo Shirt (Lacoste CVC / Pique)">Polo Shirt (Lacoste CVC / Pique)</option>
                          <option value="Kaos Custom / Event & Gathering">Kaos Custom / Event &amp; Gathering</option>
                          <option value="Seragam Kerja / Kemeja PDH">Seragam Kerja / Kemeja PDH</option>
                          <option value="Kaos Merchandise & Promosi">Kaos Merchandise &amp; Promosi</option>
                          <option value="Konsultasi & Mockup Desain Lainnya">Konsultasi &amp; Mockup Lainnya</option>
                        </select>
                        <i class="fa-solid fa-chevron-down pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[10px] text-gray-400"></i>
                      </div>
                    </div>
                    <div>
                      <label for="consult-qty" class="block text-[11px] font-bold text-gray-700 mb-1">Estimasi Jumlah <span class="text-brand-red">*</span></label>
                      <div class="relative">
                        <select id="consult-qty" name="qty" required class="w-full appearance-none rounded-xl border border-gray-200 bg-slate-50 pl-3 pr-8 py-2 text-xs sm:text-sm text-brand-dark focus:bg-white focus:border-brand-red focus:ring-2 focus:ring-brand-red/15 focus:outline-none transition-all">
                          <option value="" selected disabled>Pilih Jumlah</option>
                          <option value="20 - 50 pcs">20 - 50 pcs</option>
                          <option value="51 - 150 pcs">51 - 150 pcs</option>
                          <option value="151 - 500 pcs">151 - 500 pcs</option>
                          <option value="501 - 1.000 pcs">501 - 1.000 pcs</option>
                          <option value="Lebih dari 1.000 pcs">Lebih dari 1.000 pcs</option>
                        </select>
                        <i class="fa-solid fa-chevron-down pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[10px] text-gray-400"></i>
                      </div>
                    </div>
                  </div>

                  <div>
                    <label for="consult-notes" class="block text-[11px] font-bold text-gray-700 mb-1">Detail Kebutuhan &amp; Referensi Desain</label>
                    <input type="text" id="consult-notes" name="notes" placeholder="Contoh: Polo navy bordir logo dada kiri, target selesai bulan depan..." class="w-full rounded-xl border border-gray-200 bg-slate-50 px-3 py-2 text-xs sm:text-sm text-brand-dark placeholder:text-gray-400 focus:bg-white focus:border-brand-red focus:ring-2 focus:ring-brand-red/15 focus:outline-none transition-all" />
                  </div>

                  <!-- Alert Error Inline -->
                  <div id="consult-error" class="hidden p-2.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold"></div>

                  <button type="submit" id="consult-submit-btn" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white font-extrabold text-xs sm:text-sm py-3 px-5 rounded-xl shadow-red-glow hover:shadow-lg transition-all cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                    <i class="fa-brands fa-whatsapp text-base"></i>
                    <span id="consult-submit-text">Ajukan Konsultasi &amp; Mockup Gratis</span>
                  </button>
                </form>

                <!-- Alert Sukses Inline -->
                <div id="consult-success" class="hidden mt-3 p-3.5 rounded-xl bg-green-50 border border-green-200 text-green-800 text-xs">
                  <div class="flex items-center gap-2 font-extrabold text-green-700 mb-1">
                    <i class="fa-solid fa-circle-check text-sm"></i>
                    <span>Permintaan Konsultasi Berhasil Dikirim!</span>
                  </div>
                  <p id="consult-success-text" class="leading-relaxed"></p>
                  <a id="consult-wa-fallback" href="#" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex items-center gap-1.5 font-bold text-green-700 underline hover:text-green-900">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>Klik di sini jika WhatsApp belum terbuka otomatis</span>
                  </a>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </section>

  <!-- ==================== 9. FOOTER ==================== -->
  <x-footer :settings="$settings ?? []" />

  <!-- ==================== MODAL FORM PEMESANAN / KONSULTASI ==================== -->
  <div id="order-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-gray-100 relative animate-[fadeIn_0.2s_ease-out]">
      <button type="button" onclick="closeOrderModal()" aria-label="Tutup Modal" class="absolute top-5 right-5 w-9 h-9 rounded-full bg-gray-100 hover:bg-brand-lightRed text-gray-600 hover:text-brand-red flex items-center justify-center transition-colors cursor-pointer">
        <i class="fa-solid fa-xmark"></i>
      </button>

      <div class="flex items-center gap-2.5 mb-2">
        <span class="w-2.5 h-2.5 rounded-full bg-brand-red"></span>
        <span class="text-xs font-extrabold uppercase tracking-wider text-brand-red">PT ZIPZAP GARMENT</span>
      </div>
      <h3 class="text-2xl font-extrabold text-brand-dark">Form Konsultasi & Pemesanan</h3>
      <p class="text-xs sm:text-sm text-gray-600 mt-1">Isi detail kebutuhan seragam Anda. Tim kami akan segera menghubungi Anda dengan penawaran terbaik.</p>

      <form id="order-form" class="mt-5 space-y-4">
        @csrf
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
            <label class="block text-xs font-bold text-gray-700 mb-1">Produk yang Diminati</label>
            <input type="text" id="form-product" value="Kaos Polo Lacoste Pique" class="w-full rounded-xl border border-gray-300 bg-gray-50 px-3.5 py-2.5 text-sm font-semibold text-gray-800 focus:border-brand-red focus:outline-none" />
          </div>
          <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Estimasi Jumlah (Pcs)</label>
            <input type="number" id="form-qty" min="20" value="50" class="w-full rounded-xl border border-gray-300 px-3.5 py-2.5 text-sm focus:border-brand-red focus:outline-none" />
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Tambahan (Warna, Bordir/Sablon, Deadline)</label>
          <textarea id="form-notes" rows="2" placeholder="Contoh: Warna hitam & putih dengan bordir logo perusahaan di dada kiri..." class="w-full rounded-xl border border-gray-300 px-3.5 py-2 text-sm focus:border-brand-red focus:outline-none"></textarea>
        </div>

        <button type="submit" class="w-full flex items-center justify-center gap-2 bg-brand-red hover:bg-brand-darkRed text-white font-extrabold text-sm py-3.5 rounded-xl shadow-red-glow transition-all cursor-pointer">
          <i class="fa-brands fa-whatsapp text-lg"></i>
          <span>Kirim Permintaan Penawaran via WhatsApp</span>
        </button>
      </form>

      <!-- Notifikasi Sukses Pengganti alert() -->
      <div id="form-success" class="hidden mt-4 p-4 rounded-2xl bg-green-50 border border-green-200 text-green-800 text-xs sm:text-sm">
        <div class="flex items-center gap-2 font-extrabold text-green-700 mb-1">
          <i class="fa-solid fa-circle-check text-base"></i>
          <span>Permintaan Berhasil Dicatat!</span>
        </div>
        <p id="form-success-text"></p>
      </div>
    </div>
  </div>

  <!-- ==================== JAVASCRIPT INTERAKTIVITAS LENGKAP ==================== -->
  <script>
    const WA_TARGET_NUMBER = "{{ $waNumber }}";

    // 2. Filter Katalog Produk
    const filterButtons = document.querySelectorAll('.filter-btn');
    const catalogCards = document.querySelectorAll('.catalog-card');

    filterButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        const selected = btn.getAttribute('data-filter');

        // Update state tombol aktif
        filterButtons.forEach(b => {
          b.classList.remove('bg-brand-red', 'text-white', 'shadow-red-soft');
          b.classList.add('bg-white', 'text-gray-700', 'border', 'border-gray-200');
        });
        btn.classList.remove('bg-white', 'text-gray-700', 'border', 'border-gray-200');
        btn.classList.add('bg-brand-red', 'text-white', 'shadow-red-soft');

        // Filter kartu produk
        catalogCards.forEach(card => {
          const category = card.getAttribute('data-category');
          if (selected === 'all' || category === selected) {
            card.classList.remove('hidden');
          } else {
            card.classList.add('hidden');
          }
        });
      });
    });

    // 4. Modal Pemesanan & Konsultasi
    const orderModal = document.getElementById('order-modal');
    const formProductInput = document.getElementById('form-product');
    const formQtyInput = document.getElementById('form-qty');
    const orderForm = document.getElementById('order-form');
    const formSuccess = document.getElementById('form-success');
    const formSuccessText = document.getElementById('form-success-text');

    function openOrderModal(productName, customQty = null) {
      if (formProductInput) formProductInput.value = productName;
      if (formQtyInput && customQty) formQtyInput.value = customQty;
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

    // Tutup modal saat klik area luar
    if (orderModal) {
      orderModal.addEventListener('click', (e) => {
        if (e.target === orderModal) closeOrderModal();
      });
    }

    // Submit form pemesanan
    if (orderForm) {
      orderForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('form-name').value.trim();
        const company = document.getElementById('form-company').value.trim() || 'Personal / Instansi';
        const phone = document.getElementById('form-phone').value.trim();
        const product = formProductInput ? formProductInput.value : '-';
        const qty = formQtyInput ? formQtyInput.value : '-';
        const notes = document.getElementById('form-notes').value.trim() || '-';

        // Tampilkan feedback sukses
        if (formSuccessText && formSuccess) {
          formSuccessText.textContent = `Terima kasih, ${name} (${company}). Permintaan Anda sedang diarahkan ke WhatsApp CS PT ZIPZAP GARMENT...`;
          formSuccess.classList.remove('hidden');
        }

        // Susun teks pesan WhatsApp rapi
        const waMessage = 
`Halo PT ZIPZAP GARMENT, saya ingin meminta penawaran dan konsultasi produksi:
â€¢ Nama PIC: ${name}
â€¢ Perusahaan / Instansi: ${company}
â€¢ No. WhatsApp: ${phone}
â€¢ Produk: ${product}
â€¢ Estimasi Jumlah: ${qty} pcs
â€¢ Catatan: ${notes}

Mohon info harga resmi dan ketersediaan slot produksinya. Terima kasih!`;

        const waUrl = `https://wa.me/${WA_TARGET_NUMBER}?text=${encodeURIComponent(waMessage)}`;

        // Kirim asynchronous ke backend leads jika ada endpoint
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
              source: 'contact_form',
              metadata: {
                product: product,
                qty: qty,
                notes: notes
              }
            })
          }).catch(() => {});
        } catch (err) {}

        // Buka WhatsApp setelah delay singkat
        setTimeout(() => {
          window.open(waUrl, '_blank');
        }, 800);
      });
    }

    // 4B. Form Konsultasi & Mockup Desain Gratis (Section #konsultasi)
    const consultForm = document.getElementById('consultation-form');
    const consultPhoneInput = document.getElementById('consult-whatsapp');
    const consultError = document.getElementById('consult-error');
    const consultSuccess = document.getElementById('consult-success');
    const consultSuccessText = document.getElementById('consult-success-text');
    const consultWaFallback = document.getElementById('consult-wa-fallback');
    const consultSubmitBtn = document.getElementById('consult-submit-btn');
    const consultSubmitText = document.getElementById('consult-submit-text');

    if (consultPhoneInput) {
      consultPhoneInput.addEventListener('input', () => {
        consultPhoneInput.value = consultPhoneInput.value.replace(/[^0-9]/g, '');
      });
    }

    if (consultForm) {
      consultForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const name = document.getElementById('consult-name').value.trim();
        const phone = (consultPhoneInput ? consultPhoneInput.value : '').replace(/[^0-9]/g, '');
        const institution = document.getElementById('consult-institution').value.trim();
        const city = document.getElementById('consult-city').value.trim() || '-';
        const product = document.getElementById('consult-product').value;
        const qty = document.getElementById('consult-qty').value;
        const notes = document.getElementById('consult-notes').value.trim() || '-';

        if (consultError) {
          consultError.classList.add('hidden');
          consultError.textContent = '';
        }
        if (consultSuccess) {
          consultSuccess.classList.add('hidden');
        }

        if (!name) {
          if (consultError) {
            consultError.textContent = 'Mohon isi Nama Lengkap / PIC terlebih dahulu.';
            consultError.classList.remove('hidden');
          }
          document.getElementById('consult-name').focus();
          return;
        }

        if (!phone || phone.length < 8 || phone.length > 15) {
          if (consultError) {
            consultError.textContent = 'Mohon masukkan nomor WhatsApp yang valid (8–15 digit angka).';
            consultError.classList.remove('hidden');
          }
          if (consultPhoneInput) consultPhoneInput.focus();
          return;
        }

        if (!product || !qty) {
          if (consultError) {
            consultError.textContent = 'Silakan pilih Jenis Produk dan Estimasi Jumlah (Pcs) terlebih dahulu.';
            consultError.classList.remove('hidden');
          }
          return;
        }

        const waMessage =
`Halo PT ZIPZAP GARMENT, saya ingin konsultasi & request mockup desain gratis:
• Nama PIC: ${name}
• Perusahaan / Instansi: ${institution || 'Personal / Instansi'}
• No. WhatsApp: ${phone}
• Wilayah / Kota: ${city}
• Jenis Produk: ${product}
• Estimasi Jumlah: ${qty}
• Detail Kebutuhan: ${notes}

Mohon dibantu untuk konsultasi desain dan estimasi penawaran harganya. Terima kasih!`;

        const waUrl = `https://wa.me/${WA_TARGET_NUMBER}?text=${encodeURIComponent(waMessage)}`;

        if (consultSubmitBtn) consultSubmitBtn.disabled = true;
        if (consultSubmitText) consultSubmitText.textContent = 'Mengirim...';

        try {
          const response = await fetch('/leads', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
              name: name,
              institution: institution || null,
              whatsapp: phone,
              source: 'contact_form',
              metadata: {
                wilayah: city,
                jenis_order: product,
                jumlah_pcs: qty,
                kebutuhan_produksi: notes,
                form_section: 'konsultasi_mockup_gratis'
              }
            })
          });

          if (!response.ok) {
            let errorMessage = 'Terjadi kendala saat menyimpan data. Anda tetap dapat melanjutkan konsultasi langsung via WhatsApp.';
            if (response.status === 422) {
              const errData = await response.json().catch(() => null);
              if (errData && errData.message) {
                errorMessage = errData.message;
              }
              if (consultError) {
                consultError.textContent = errorMessage;
                consultError.classList.remove('hidden');
              }
              return;
            }
            if (consultWaFallback) consultWaFallback.href = waUrl;
            if (consultSuccessText && consultSuccess) {
              consultSuccessText.textContent = `Terima kasih, ${name}. Silakan lanjutkan konsultasi Anda ke WhatsApp CS PT ZIPZAP GARMENT.`;
              consultSuccess.classList.remove('hidden');
            }
            window.open(waUrl, '_blank', 'noopener,noreferrer');
            return;
          }

          if (consultWaFallback) consultWaFallback.href = waUrl;
          if (consultSuccessText && consultSuccess) {
            consultSuccessText.textContent = `Terima kasih, ${name}${institution ? ' (' + institution + ')' : ''}. Data konsultasi Anda sudah tercatat dan sedang diarahkan ke WhatsApp CS PT ZIPZAP GARMENT.`;
            consultSuccess.classList.remove('hidden');
          }

          consultForm.reset();

          setTimeout(() => {
            window.open(waUrl, '_blank', 'noopener,noreferrer');
          }, 500);
        } catch (err) {
          if (consultWaFallback) consultWaFallback.href = waUrl;
          if (consultSuccessText && consultSuccess) {
            consultSuccessText.textContent = `Terima kasih, ${name}. Silakan lanjutkan konsultasi Anda ke WhatsApp CS PT ZIPZAP GARMENT.`;
            consultSuccess.classList.remove('hidden');
          }
          window.open(waUrl, '_blank', 'noopener,noreferrer');
        } finally {
          if (consultSubmitBtn) consultSubmitBtn.disabled = false;
          if (consultSubmitText) consultSubmitText.textContent = 'Ajukan Konsultasi & Mockup Gratis';
        }
      });
    }

    // 5. Animasi Counter Angka Bergerak (Count-Up) dengan Intersection Observer
    function initStatCounters() {
      const counters = document.querySelectorAll('.stat-counter');
      if (!counters.length) return;

      const formatID = (num) => Math.floor(num).toLocaleString('id-ID');

      function animateCounter(counter) {
        const target = parseInt(counter.getAttribute('data-target'), 10) || 0;
        const suffix = counter.getAttribute('data-suffix') || '';
        const duration = 2000; // Durasi 2 detik berjalan halus
        const startTime = performance.now();

        function update(currentTime) {
          const elapsed = currentTime - startTime;
          const progress = Math.min(elapsed / duration, 1);
          // Easing function easeOutExpo agar pergerakan counter halus dan natural
          const easeOut = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
          const currentVal = Math.floor(easeOut * target);

          counter.textContent = formatID(currentVal) + suffix;

          if (progress < 1) {
            requestAnimationFrame(update);
          } else {
            counter.textContent = formatID(target) + suffix;
          }
        }

        requestAnimationFrame(update);
      }

      // Gunakan Intersection Observer agar mulai saat kartu statistik masuk ke viewport
      if ('IntersectionObserver' in window) {
        let hasAnimated = false;
        const observer = new IntersectionObserver((entries, obs) => {
          entries.forEach(entry => {
            if (entry.isIntersecting && !hasAnimated) {
              hasAnimated = true;
              counters.forEach(animateCounter);
              obs.disconnect();
            }
          });
        }, { threshold: 0.15 });

        const statsSection = document.getElementById('hero-stats') || counters[0];
        observer.observe(statsSection);
      } else {
        // Fallback untuk browser lawas
        counters.forEach(animateCounter);
      }
    }

    // 6. Custom Video Cover Player (Auto-Play Video YouTube saat diklik)
    function playTestimonialVideo(container, videoSrc) {
      if (!container) return;
      container.onclick = null;
      container.classList.remove('cursor-pointer');
      container.innerHTML = `
        <iframe 
          class="w-full h-full" 
          width="560" 
          height="315" 
          src="${videoSrc}" 
          title="YouTube video player" 
          frameborder="0" 
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
          referrerpolicy="strict-origin-when-cross-origin" 
          allowfullscreen>
        </iframe>
      `;
    }

    // 7. Carousel Gambar Tentang Kami (Slider Geser Mulus)
    let currentAboutIndex = 0;
    const totalAboutSlides = 3;
    function slideAboutCarousel(direction) {
      currentAboutIndex = (currentAboutIndex + direction + totalAboutSlides) % totalAboutSlides;
      const track = document.getElementById('about-carousel-track');
      if (track) {
        track.style.transform = `translateX(-${currentAboutIndex * 87}%)`;
      }
    }

    // 8. Filter Wilayah Lokasi Office Representative (Jakarta, Bogor, Depok)
    function switchOfficeRegion(region, btn) {
      document.querySelectorAll('.office-region-btn').forEach(b => {
        b.className = 'office-region-btn px-4 py-1 rounded-full text-xs font-medium border border-gray-200 bg-white text-gray-600 hover:border-brand-red hover:text-brand-red transition-all cursor-pointer';
      });
      btn.className = 'office-region-btn px-4 py-1 rounded-full text-xs font-semibold bg-brand-darkRed text-white shadow-xs transition-all cursor-pointer';

      const addressText = document.getElementById('office-address-text');
      const mapIframe = document.getElementById('office-map-iframe');
      const mapLink = document.getElementById('office-map-link');

      if (region === 'jakarta') {
        if (addressText) addressText.textContent = 'Jl. Bintaro Tengah, Jakarta Selatan';
        if (mapIframe) mapIframe.src = 'https://maps.google.com/maps?q=Jl.%20Bintaro%20Tengah%2C%20Pesanggrahan%2C%20Jakarta%20Selatan&z=14&output=embed';
        if (mapLink) mapLink.href = 'https://maps.google.com/?q=Jl.+Bintaro+Tengah,+Pesanggrahan,+Jakarta+Selatan';
      } else if (region === 'bogor') {
        if (addressText) addressText.textContent = 'Kec. Bogor Tengah, Kota Bogor, Jawa Barat';
        if (mapIframe) mapIframe.src = 'https://maps.google.com/maps?q=Bogor%20Tengah%2C%20Kota%20Bogor&z=13&output=embed';
        if (mapLink) mapLink.href = 'https://maps.google.com/?q=Bogor+Tengah,+Kota+Bogor';
      } else if (region === 'depok') {
        if (addressText) addressText.textContent = 'Cinere & Margonda, Kota Depok, Jawa Barat';
        if (mapIframe) mapIframe.src = 'https://maps.google.com/maps?q=Depok%2C%20Jawa%20Barat&z=13&output=embed';
        if (mapLink) mapLink.href = 'https://maps.google.com/?q=Depok,+Jawa+Barat';
      }
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initStatCounters);
    } else {
      initStatCounters();
    }
  </script>
</body>
</html>
