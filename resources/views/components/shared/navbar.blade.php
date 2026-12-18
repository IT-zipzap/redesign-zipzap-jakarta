@php
    $settings = $settings ?? [];
    $useOrderModal = $useOrderModal ?? false;
    $lightHero = $lightHero ?? false;
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waDefaultMessage = urlencode('Halo PT ZIPZAP GARMENT, saya ingin konsultasi pemesanan konveksi seragam/kaos/polo.');
    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . $waDefaultMessage;
@endphp

<style>
    .nav-link-item {
      position: relative;
      display: inline-flex;
      align-items: center;
      padding-top: 0.375rem;
      padding-bottom: 0.375rem;
    }

    /* Indikator Garis Bawah Merah Menu Aktif */
    .nav-link-item.active::after {
      content: '';
      position: absolute;
      bottom: -4px;
      left: 0;
      right: 0;
      height: 2.5px;
      background-color: #EB1B21;
      border-radius: 9999px;
    }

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
    #main-navbar.is-transparent .nav-link-item.active::after {
      background-color: #ffffff !important;
    }
    #main-navbar.is-transparent #nav-logo-img {
      filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.45));
    }
    #main-navbar.is-transparent #mobile-menu-btn {
      color: #ffffff !important;
    }
    #main-navbar.is-transparent #mobile-menu-btn:hover {
      background-color: rgba(255, 255, 255, 0.15) !important;
    }

    /* 1B. Kondisi Di Atas Hero Putih (Transparan dengan Teks Gelap Kontras Tinggi) */
    #main-navbar.is-light-top {
      background-color: transparent !important;
      border-color: transparent !important;
      box-shadow: none !important;
      backdrop-filter: none !important;
      -webkit-backdrop-filter: none !important;
    }
    #main-navbar.is-light-top .nav-link-item {
      color: #111827 !important;
    }
    #main-navbar.is-light-top .nav-link-item:hover,
    #main-navbar.is-light-top .nav-link-item.active {
      color: #EB1B21 !important;
    }
    #main-navbar.is-light-top .nav-link-item.active::after {
      background-color: #EB1B21 !important;
    }
    #main-navbar.is-light-top #nav-logo-img {
      filter: none;
    }
    #main-navbar.is-light-top #mobile-menu-btn {
      color: #111827 !important;
    }
    #main-navbar.is-light-top #mobile-menu-btn:hover {
      background-color: #FFF1F2 !important;
      color: #EB1B21 !important;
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
    #main-navbar.is-solid .nav-link-item.active::after {
      background-color: #EB1B21 !important;
    }
    #main-navbar.is-solid #nav-logo-img {
      filter: none;
    }
    #main-navbar.is-solid #mobile-menu-btn {
      color: #374151 !important;
    }
    #main-navbar.is-solid #mobile-menu-btn:hover {
      background-color: #FFF1F2 !important;
      color: #EB1B21 !important;
    }
</style>

<header id="main-navbar" data-light-hero="{{ $lightHero ? '1' : '0' }}" class="fixed top-0 left-0 right-0 z-50 {{ $lightHero ? 'is-light-top' : 'is-transparent' }} transition-all duration-300">
  <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16 sm:h-20 transition-all duration-300">
      
      <!-- Logo PT ZIPZAP GARMENT -->
      <a href="/" class="flex items-center group focus:outline-none shrink-0 min-h-[44px]">
        <img width="1674" height="428" loading="lazy" id="nav-logo-img"
             src="{{ asset('assets/images/logos/logo-navbar.webp') }}"
             alt="PT ZIPZAP GARMENT"
             class="h-8 sm:h-10 w-auto object-contain transition-all duration-300 group-hover:scale-105"
             decoding="async"
             fetchpriority="high">
      </a>

      @php
        $isHome = request()->is('/');
        $isAbout = request()->is('tentang-kami*');
        $isProductDetail = request()->is('produk/*') || request()->routeIs('produk.*') || request()->routeIs('product.show');
        $isKatalog = request()->is('katalog*') || $isProductDetail;
        $isLayanan = !$isProductDetail && (request()->is('layanan*') || request()->is('produksi-kaos-custom*') || request()->is('produksi-kaos-polo*') || request()->is('kaos-*'));
        $isBlog = request()->is('blog*');
        $isCareer = request()->is('karir*');
        $isPanduan = request()->is('cara-pemesanan*') || request()->is('panduan-ukuran*') || request()->is('faq*') || request()->is('kontak*');
      @endphp

      <!-- Navigasi Desktop -->
      <nav class="hidden xl:flex items-center gap-5 2xl:gap-7 ml-auto mr-6 2xl:mr-8 whitespace-nowrap">
        <a href="/" class="nav-link-item {{ $isHome ? 'active font-bold' : 'font-semibold' }} text-sm transition-colors whitespace-nowrap">Beranda</a>
        <a href="/tentang-kami" class="nav-link-item {{ $isAbout ? 'active font-bold' : 'font-semibold' }} text-sm transition-colors whitespace-nowrap">Tentang Kami</a>
        
        <!-- Dropdown Layanan (Sederhana & Simpel) -->
        <div class="relative group py-2">
          <button type="button" class="nav-link-item {{ $isLayanan ? 'active font-bold' : 'font-semibold' }} flex items-center gap-1.5 text-sm transition-colors focus:outline-none cursor-pointer whitespace-nowrap">
            <span>Layanan</span>
            <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200 group-hover:rotate-180 opacity-70"></i>
          </button>
          <!-- Dropdown Menu Bersih & Simpel -->
          <div class="absolute top-full left-0 w-56 pt-1 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 z-50 pointer-events-none group-hover:pointer-events-auto">
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 py-1.5 overflow-hidden">
              <a href="/produksi-kaos-custom" class="block px-4 py-2 text-sm font-medium {{ (request()->is('produksi-kaos-custom*') && !$isProductDetail) ? 'text-brand-red bg-red-50/70 font-semibold' : 'text-gray-700 hover:text-brand-red hover:bg-red-50/70' }} transition-colors">
                Produksi Kaos Custom
              </a>
              <a href="/produksi-kaos-polo" class="block px-4 py-2 text-sm font-medium {{ (request()->is('produksi-kaos-polo*') && !$isProductDetail) ? 'text-brand-red bg-red-50/70 font-semibold' : 'text-gray-700 hover:text-brand-red hover:bg-red-50/70' }} transition-colors">
                Produksi Poloshirt Custom
              </a>
            </div>
          </div>
        </div>

        <a href="/katalog" class="nav-link-item {{ $isKatalog ? 'active font-bold' : 'font-semibold' }} text-sm transition-colors whitespace-nowrap">Katalog Produk</a>

        <a href="/blog" class="nav-link-item {{ $isBlog ? 'active font-bold' : 'font-semibold' }} text-sm transition-colors whitespace-nowrap">Blog</a>
        <a href="/karir" class="nav-link-item {{ $isCareer ? 'active font-bold' : 'font-semibold' }} text-sm transition-colors whitespace-nowrap">Karir</a>

        <!-- Dropdown Panduan (paling kanan) -->
        <div class="relative group py-2">
          <button type="button" class="nav-link-item {{ $isPanduan ? 'active font-bold' : 'font-semibold' }} flex items-center gap-1.5 text-sm transition-colors focus:outline-none cursor-pointer whitespace-nowrap">
            <span>Panduan</span>
            <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200 group-hover:rotate-180 opacity-70"></i>
          </button>
          <div class="absolute top-full right-0 w-52 pt-1 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 z-50 pointer-events-none group-hover:pointer-events-auto">
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 py-1.5 overflow-hidden">
              <a href="{{ route('pages.cara-pemesanan') }}" class="block px-4 py-2 text-sm font-medium {{ request()->routeIs('pages.cara-pemesanan') ? 'text-brand-red bg-red-50/70 font-semibold' : 'text-gray-700 hover:text-brand-red hover:bg-red-50/70' }} transition-colors">
                Cara Pemesanan
              </a>
              <a href="{{ route('pages.panduan-ukuran') }}" class="block px-4 py-2 text-sm font-medium {{ request()->routeIs('pages.panduan-ukuran') ? 'text-brand-red bg-red-50/70 font-semibold' : 'text-gray-700 hover:text-brand-red hover:bg-red-50/70' }} transition-colors">
                Panduan Ukuran
              </a>
              <a href="{{ route('pages.faq') }}" class="block px-4 py-2 text-sm font-medium {{ request()->routeIs('pages.faq') ? 'text-brand-red bg-red-50/70 font-semibold' : 'text-gray-700 hover:text-brand-red hover:bg-red-50/70' }} transition-colors">
                FAQ
              </a>
              <a href="{{ route('pages.kontak') }}" class="block px-4 py-2 text-sm font-medium {{ request()->routeIs('pages.kontak') ? 'text-brand-red bg-red-50/70 font-semibold' : 'text-gray-700 hover:text-brand-red hover:bg-red-50/70' }} transition-colors">
                Kontak
              </a>
            </div>
          </div>
        </div>
      </nav>

      <!-- Tombol CTA Merah & Mobile Menu Toggle -->
      <div class="flex items-center gap-3 shrink-0">
        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="hidden sm:inline-flex items-center gap-2 bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white text-sm font-bold px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl shadow-red-glow hover:shadow-lg transition-all transform hover:-translate-y-0.5 cursor-pointer whitespace-nowrap">
          <span>Konsultasi</span>
        </a>

        <!-- Hamburger Button Mobile (44px+ Tap Target + Label) -->
        <button id="mobile-menu-btn" type="button" aria-label="Buka Menu" aria-expanded="false" aria-controls="mobile-menu" class="xl:hidden min-h-[44px] min-w-[44px] inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl border border-current/15 transition-colors cursor-pointer">
          <i id="mobile-menu-icon" class="fa-solid fa-bars text-lg"></i>
          <span class="text-xs font-bold tracking-wide uppercase">Menu</span>
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile Dropdown Menu (Scrollable & Tap-Friendly) -->
  <div id="mobile-menu" class="hidden xl:hidden bg-white/98 backdrop-blur-md border-t border-gray-100 px-4 pt-3 pb-6 space-y-1.5 shadow-2xl max-h-[calc(100dvh-4rem)] overflow-y-auto overscroll-contain">
    <a href="/" class="mobile-nav-link min-h-[44px] flex items-center px-4 py-2.5 rounded-xl text-sm font-semibold {{ $isHome ? 'text-brand-red bg-brand-lightRed font-bold border-l-4 border-brand-red' : 'text-gray-700 hover:bg-gray-50' }}">Beranda</a>
    <a href="/tentang-kami" class="mobile-nav-link min-h-[44px] flex items-center px-4 py-2.5 rounded-xl text-sm font-semibold {{ $isAbout ? 'text-brand-red bg-brand-lightRed font-bold border-l-4 border-brand-red' : 'text-gray-700 hover:bg-gray-50' }}">Tentang Kami</a>
    
    <!-- Mobile Layanan Submenu (Simpel) -->
    <div class="space-y-1">
      <button type="button" onclick="document.getElementById('mobile-layanan-menu').classList.toggle('hidden'); document.getElementById('mobile-layanan-arrow').classList.toggle('rotate-180');" class="w-full min-h-[44px] flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-semibold {{ $isLayanan ? 'text-brand-red bg-brand-lightRed font-bold' : 'text-gray-700 hover:bg-gray-50' }}">
        <span>Layanan</span>
        <i id="mobile-layanan-arrow" class="fa-solid fa-chevron-down text-xs transition-transform duration-200 opacity-70 {{ $isLayanan ? 'rotate-180' : '' }}"></i>
      </button>
      <div id="mobile-layanan-menu" class="{{ $isLayanan ? '' : 'hidden' }} pl-4 pr-1 space-y-1">
        <a href="/produksi-kaos-custom" class="mobile-nav-link min-h-[44px] flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm font-medium {{ (request()->is('produksi-kaos-custom*') && !$isProductDetail) ? 'text-brand-red bg-red-50/80 font-semibold' : 'text-gray-600 hover:text-brand-red hover:bg-red-50' }} transition-colors">
          <i class="fa-solid fa-shirt text-xs text-brand-red"></i>
          <span>Produksi Kaos Custom</span>
        </a>
        <a href="/produksi-kaos-polo" class="mobile-nav-link min-h-[44px] flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm font-medium {{ (request()->is('produksi-kaos-polo*') && !$isProductDetail) ? 'text-brand-red bg-red-50/80 font-semibold' : 'text-gray-600 hover:text-brand-red hover:bg-red-50' }} transition-colors">
          <i class="fa-solid fa-vest text-xs text-brand-red"></i>
          <span>Produksi Poloshirt Custom</span>
        </a>
      </div>
    </div>

    <a href="/katalog" class="mobile-nav-link min-h-[44px] flex items-center px-4 py-2.5 rounded-xl text-sm font-semibold {{ $isKatalog ? 'text-brand-red bg-brand-lightRed font-bold border-l-4 border-brand-red' : 'text-gray-700 hover:bg-gray-50' }}">Katalog Produk</a>

    <a href="/blog" class="mobile-nav-link min-h-[44px] flex items-center px-4 py-2.5 rounded-xl text-sm font-semibold {{ $isBlog ? 'text-brand-red bg-brand-lightRed font-bold border-l-4 border-brand-red' : 'text-gray-700 hover:bg-gray-50' }}">Blog</a>
    <a href="/karir" class="mobile-nav-link min-h-[44px] flex items-center px-4 py-2.5 rounded-xl text-sm font-semibold {{ $isCareer ? 'text-brand-red bg-brand-lightRed font-bold border-l-4 border-brand-red' : 'text-gray-700 hover:bg-gray-50' }}">Karir</a>

    <!-- Mobile Panduan Submenu (paling kanan) -->
    <div class="space-y-1">
      <button type="button" onclick="document.getElementById('mobile-panduan-menu').classList.toggle('hidden'); document.getElementById('mobile-panduan-arrow').classList.toggle('rotate-180');" class="w-full min-h-[44px] flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-semibold {{ $isPanduan ? 'text-brand-red bg-brand-lightRed font-bold' : 'text-gray-700 hover:bg-gray-50' }}">
        <span>Panduan</span>
        <i id="mobile-panduan-arrow" class="fa-solid fa-chevron-down text-xs transition-transform duration-200 opacity-70 {{ $isPanduan ? 'rotate-180' : '' }}"></i>
      </button>
      <div id="mobile-panduan-menu" class="{{ $isPanduan ? '' : 'hidden' }} pl-4 pr-1 space-y-1">
        <a href="{{ route('pages.cara-pemesanan') }}" class="mobile-nav-link min-h-[44px] flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('pages.cara-pemesanan') ? 'text-brand-red bg-red-50/80 font-semibold' : 'text-gray-600 hover:text-brand-red hover:bg-red-50' }} transition-colors">
          <i class="fa-solid fa-list-check text-xs text-brand-red"></i>
          <span>Cara Pemesanan</span>
        </a>
        <a href="{{ route('pages.panduan-ukuran') }}" class="mobile-nav-link min-h-[44px] flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('pages.panduan-ukuran') ? 'text-brand-red bg-red-50/80 font-semibold' : 'text-gray-600 hover:text-brand-red hover:bg-red-50' }} transition-colors">
          <i class="fa-solid fa-ruler-combined text-xs text-brand-red"></i>
          <span>Panduan Ukuran</span>
        </a>
        <a href="{{ route('pages.faq') }}" class="mobile-nav-link min-h-[44px] flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('pages.faq') ? 'text-brand-red bg-red-50/80 font-semibold' : 'text-gray-600 hover:text-brand-red hover:bg-red-50' }} transition-colors">
          <i class="fa-solid fa-circle-question text-xs text-brand-red"></i>
          <span>FAQ</span>
        </a>
        <a href="{{ route('pages.kontak') }}" class="mobile-nav-link min-h-[44px] flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('pages.kontak') ? 'text-brand-red bg-red-50/80 font-semibold' : 'text-gray-600 hover:text-brand-red hover:bg-red-50' }} transition-colors">
          <i class="fa-solid fa-address-book text-xs text-brand-red"></i>
          <span>Kontak</span>
        </a>
      </div>
    </div>

    <div class="pt-3 border-t border-gray-100">
      <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" onclick="document.getElementById('mobile-menu').classList.add('hidden');" class="w-full min-h-[46px] flex items-center justify-center gap-2 bg-gradient-to-r from-brand-red to-brand-darkRed text-white text-sm font-bold px-5 py-3 rounded-xl shadow-md">
        <span>Konsultasi</span>
      </a>
    </div>
  </div>
</header>

<script>
  (function () {
    const navbar = document.getElementById('main-navbar');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenuIcon = document.getElementById('mobile-menu-icon');

    function setMobileMenuOpen(isOpen) {
      if (!mobileMenu || !mobileMenuBtn) return;
      mobileMenu.classList.toggle('hidden', !isOpen);
      mobileMenuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      if (mobileMenuIcon) {
        mobileMenuIcon.classList.toggle('fa-bars', !isOpen);
        mobileMenuIcon.classList.toggle('fa-xmark', isOpen);
      }
    }

    if (mobileMenuBtn && mobileMenu) {
      mobileMenuBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        setMobileMenuOpen(mobileMenu.classList.contains('hidden'));
      });
      document.querySelectorAll('.mobile-nav-link').forEach(link => {
        link.addEventListener('click', () => setMobileMenuOpen(false));
      });
      document.addEventListener('click', (e) => {
        if (!mobileMenu.classList.contains('hidden') && !navbar.contains(e.target)) {
          setMobileMenuOpen(false);
        }
      });
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !mobileMenu.classList.contains('hidden')) {
          setMobileMenuOpen(false);
        }
      });
    }
    if (!navbar) return;

    const isLightHero = navbar.dataset.lightHero === '1';

    function updateNavbarOnScroll() {
      const topClass = isLightHero ? 'is-light-top' : 'is-transparent';
      if (window.scrollY > 40) {
        navbar.classList.remove('is-transparent', 'is-light-top');
        navbar.classList.add('is-solid');
      } else {
        navbar.classList.remove('is-solid', 'is-transparent', 'is-light-top');
        navbar.classList.add(topClass);
      }
    }

    window.addEventListener('scroll', updateNavbarOnScroll, { passive: true });
    updateNavbarOnScroll();
  })();
</script>
