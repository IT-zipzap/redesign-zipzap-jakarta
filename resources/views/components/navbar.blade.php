@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waDefaultMessage = urlencode('Halo PT ZIPZAP GARMENT, saya ingin konsultasi pemesanan konveksi seragam/kaos/polo.');
    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . $waDefaultMessage;
@endphp

<style>
    /* 1. Kondisi Di Atas Hero (Latar Belakang Transparan & Kontras Tinggi) */
    #main-navbar.is-transparent {
      background-color: transparent !important;
      border-color: transparent !important;
      box-shadow: none !important;
      backdrop-filter: none !important;
      -webkit-backdrop-filter: none !important;
    }
    #main-navbar.is-transparent .nav-link-item {
      color: #ffffff !important;
      text-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
    }
    #main-navbar.is-transparent .nav-link-item:hover {
      color: #fca5a5 !important;
    }
    #main-navbar.is-transparent .nav-link-item.active {
      color: #ffffff !important;
      font-weight: 700 !important;
    }
    #main-navbar.is-transparent #nav-logo-zipzap {
      color: #ffffff !important;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5) !important;
    }
    #main-navbar.is-transparent #nav-logo-garment {
      color: rgba(255, 255, 255, 0.8) !important;
      text-shadow: 0 1px 3px rgba(0, 0, 0, 0.5) !important;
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

      <!-- Navigasi Desktop (Digeser Rapi ke Kanan Dekat Tombol Pesan Sesuai Halaman Tentang Kami) -->
      <nav class="hidden lg:flex items-center gap-7 xl:gap-9 ml-auto mr-8 xl:mr-10 whitespace-nowrap">
        <a href="/" class="nav-link-item {{ request()->is('/') ? 'active font-bold' : 'font-semibold' }} text-sm transition-colors whitespace-nowrap">Beranda</a>
        <a href="/about" class="nav-link-item {{ request()->is('about*') ? 'active font-bold' : 'font-semibold' }} text-sm transition-colors whitespace-nowrap">Tentang Kami</a>
        
        <!-- Dropdown Layanan (Sederhana & Simpel) -->
        <div class="relative group py-2">
          <button type="button" class="nav-link-item {{ (request()->is('kaos*') || request()->is('polo-shirt*') || request()->is('layanan*')) ? 'active font-bold' : 'font-semibold' }} flex items-center gap-1.5 text-sm transition-colors focus:outline-none cursor-pointer whitespace-nowrap">
            <span>Layanan</span>
            <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200 group-hover:rotate-180 opacity-70"></i>
          </button>
          <!-- Dropdown Menu Bersih & Simpel -->
          <div class="absolute top-full left-0 w-44 pt-1 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 z-50 pointer-events-none group-hover:pointer-events-auto">
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 py-1.5 overflow-hidden">
              <a href="/kaos" class="block px-4 py-2 text-sm font-medium {{ request()->is('kaos*') ? 'text-brand-red bg-red-50/70 font-semibold' : 'text-gray-700 hover:text-brand-red hover:bg-red-50/70' }} transition-colors">
                Produk Kaos
              </a>
              <a href="/polo-shirt" class="block px-4 py-2 text-sm font-medium {{ request()->is('polo-shirt*') ? 'text-brand-red bg-red-50/70 font-semibold' : 'text-gray-700 hover:text-brand-red hover:bg-red-50/70' }} transition-colors">
                Produk Polo
              </a>
            </div>
          </div>
        </div>

        <a href="/#katalog" class="nav-link-item {{ (request()->is('kaos*') || request()->is('polo-shirt*')) ? 'active font-bold' : 'font-semibold' }} text-sm transition-colors whitespace-nowrap">Katalog Produk</a>
        <a href="/blog" class="nav-link-item {{ request()->is('blog*') ? 'active font-bold' : 'font-semibold' }} text-sm transition-colors whitespace-nowrap">Blog</a>
        <a href="/career" class="nav-link-item {{ request()->is('career*') ? 'active font-bold' : 'font-semibold' }} text-sm transition-colors whitespace-nowrap">Karir</a>
      </nav>

      <!-- Tombol CTA Merah & Mobile Menu Toggle -->
      <div class="flex items-center gap-3 shrink-0">
        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="hidden sm:inline-flex items-center gap-2 bg-gradient-to-r from-brand-red to-red-600 hover:from-red-600 hover:to-brand-red text-white text-sm font-bold px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl shadow-red-glow hover:shadow-lg transition-all transform hover:-translate-y-0.5 cursor-pointer whitespace-nowrap">
          <span>Pesan Sekarang &rarr;</span>
        </a>

        <!-- Hamburger Button Mobile -->
        <button id="mobile-menu-btn" type="button" aria-label="Buka Menu" onclick="document.getElementById('mobile-menu').classList.toggle('hidden');" class="lg:hidden p-2.5 rounded-xl transition-colors">
          <i class="fa-solid fa-bars text-xl"></i>
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile Dropdown Menu -->
  <div id="mobile-menu" class="hidden lg:hidden bg-white/98 backdrop-blur-md border-t border-gray-100 px-4 pt-3 pb-6 space-y-2 shadow-2xl">
    <a href="/" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('/') ? 'text-brand-red bg-brand-lightRed font-bold' : 'text-gray-700 hover:bg-gray-50' }}">Beranda</a>
    <a href="/about" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('about*') ? 'text-brand-red bg-brand-lightRed font-bold' : 'text-gray-700 hover:bg-gray-50' }}">Tentang Kami</a>
    
    <!-- Mobile Layanan Submenu (Simpel) -->
    <div class="space-y-1">
      <button type="button" onclick="document.getElementById('mobile-layanan-menu').classList.toggle('hidden'); document.getElementById('mobile-layanan-arrow').classList.toggle('rotate-180');" class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-semibold {{ (request()->is('kaos*') || request()->is('polo-shirt*')) ? 'text-brand-red bg-brand-lightRed font-bold' : 'text-gray-700 hover:bg-gray-50' }}">
        <span>Layanan</span>
        <i id="mobile-layanan-arrow" class="fa-solid fa-chevron-down text-xs transition-transform duration-200 opacity-70 {{ (request()->is('kaos*') || request()->is('polo-shirt*')) ? 'rotate-180' : '' }}"></i>
      </button>
      <div id="mobile-layanan-menu" class="{{ (request()->is('kaos*') || request()->is('polo-shirt*')) ? '' : 'hidden' }} pl-6 pr-2 space-y-1">
        <a href="/kaos" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->is('kaos*') ? 'text-brand-red bg-red-50/70 font-semibold' : 'text-gray-600 hover:text-brand-red hover:bg-red-50' }} transition-colors">
          Produk Kaos
        </a>
        <a href="/polo-shirt" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->is('polo-shirt*') ? 'text-brand-red bg-red-50/70 font-semibold' : 'text-gray-600 hover:text-brand-red hover:bg-red-50' }} transition-colors">
          Produk Polo
        </a>
      </div>
    </div>

    <a href="/#katalog" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-semibold {{ (request()->is('kaos*') || request()->is('polo-shirt*')) ? 'text-brand-red bg-brand-lightRed font-bold' : 'text-gray-700 hover:bg-gray-50' }}">Katalog Produk</a>
    <a href="/blog" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('blog*') ? 'text-brand-red bg-brand-lightRed font-bold' : 'text-gray-700 hover:bg-gray-50' }}">Blog</a>
    <a href="/career" class="mobile-nav-link block px-4 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('career*') ? 'text-brand-red bg-brand-lightRed font-bold' : 'text-gray-700 hover:bg-gray-50' }}">Karir</a>
    <div class="pt-2">
      <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="w-full flex items-center justify-center gap-2 bg-brand-red text-white text-sm font-bold px-5 py-3 rounded-xl shadow-md">
        <span>Pesan Sekarang &rarr;</span>
      </a>
    </div>
  </div>
</header>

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
