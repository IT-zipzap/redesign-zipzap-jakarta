  <!-- ==================== 5. LAYANAN & KATALOG PRODUK INTERAKTIF ==================== -->
  <section id="katalog" class="py-12 sm:py-16 lg:py-24 bg-gradient-to-b from-white via-[#FFF5F5]/65 to-white mesh-accent border-y border-gray-200/70">
    <div id="layanan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Section Header -->
      <div class="text-center max-w-2xl mx-auto">
        <span class="inline-flex items-center gap-2 text-[11px] sm:text-xs font-extrabold uppercase tracking-[0.16em] text-brand-red bg-red-100/80 border border-red-200/70 px-4 py-1.5 rounded-full shadow-xs">
          <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span> Layanan &amp; Katalog Produk
        </span>
        <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-brand-dark leading-tight">
          Solusi Konveksi Lengkap untuk <span class="text-brand-red">Berbagai Kebutuhan Apparel Anda</span>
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

      <!-- Grid Kartu Produk (Horizontal Swipe on Mobile) -->
      <div class="mt-10 flex overflow-x-auto snap-x snap-mandatory gap-4 pb-4 -mx-4 px-4 sm:mx-0 sm:px-0 sm:pb-0 sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:gap-6 sm:overflow-visible [&>*]:w-[80vw] [&>*]:max-w-[300px] [&>*]:shrink-0 [&>*]:snap-center sm:[&>*]:w-auto sm:[&>*]:max-w-none" id="catalog-grid">
        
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
              <p class="mt-2 text-xs text-gray-600 leading-relaxed text-justify hyphens-auto">
                Bahan <strong>Lacoste CVC / Cotton Pique</strong> berpori sejuk, kerah rib kokoh, kombinasi list kerah &amp; manset, serta bordir komputer presisi.
              </p>
              <div class="mt-3.5 flex flex-wrap gap-1.5">
                <span class="text-[10px] font-semibold bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg border border-gray-200/70">Lacoste CVC/Pique</span>
                <span class="text-[10px] font-semibold bg-brand-lightRed text-brand-red px-2.5 py-1 rounded-lg border border-red-100">Bordir Komputer</span>
              </div>
            </div>
            <div class="mt-5 pt-4 border-t border-gray-100">
              <a href="https://wa.me/{{ $waNumber ?? '6281111111031' }}?text={{ urlencode('Halo Zipzap, saya ingin pesan cepat Polo Shirt Lacoste Pique.') }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white text-xs font-bold shadow-red-soft hover:shadow-red-glow transition-all cursor-pointer">
                <span>Pesan Cepat</span>
                
              </a>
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
              <p class="mt-2 text-xs text-gray-600 leading-relaxed text-justify hyphens-auto">
                Desain kombinasi 2–3 warna identitas perusahaan berbahan <strong>Lacoste Cotton Pique</strong> lembut, tidak mudah melar atau pudar.
              </p>
              <div class="mt-3.5 flex flex-wrap gap-1.5">
                <span class="text-[10px] font-semibold bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg border border-gray-200/70">Cotton Pique</span>
                <span class="text-[10px] font-semibold bg-brand-lightRed text-brand-red px-2.5 py-1 rounded-lg border border-red-100">Custom Warna</span>
              </div>
            </div>
            <div class="mt-5 pt-4 border-t border-gray-100">
              <a href="https://wa.me/{{ $waNumber ?? '6281111111031' }}?text={{ urlencode('Halo Zipzap, saya ingin pesan cepat Polo Custom Two-Tone.') }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white text-xs font-bold shadow-red-soft hover:shadow-red-glow transition-all cursor-pointer">
                <span>Pesan Cepat</span>
                
              </a>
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
              <p class="mt-2 text-xs text-gray-600 leading-relaxed text-justify hyphens-auto">
                100% <strong>Cotton Combed 24s / 30s</strong> super adem untuk aktivitas outdoor maupun family gathering. Sablon Plastisol / DTF tajam.
              </p>
              <div class="mt-3.5 flex flex-wrap gap-1.5">
                <span class="text-[10px] font-semibold bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg border border-gray-200/70">Combed 24s/30s</span>
                <span class="text-[10px] font-semibold bg-brand-lightRed text-brand-red px-2.5 py-1 rounded-lg border border-red-100">Plastisol / DTF</span>
              </div>
            </div>
            <div class="mt-5 pt-4 border-t border-gray-100">
              <a href="https://wa.me/{{ $waNumber ?? '6281111111031' }}?text={{ urlencode('Halo Zipzap, saya ingin pesan cepat Kaos Gathering Combed 24s/30s.') }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white text-xs font-bold shadow-red-soft hover:shadow-red-glow transition-all cursor-pointer">
                <span>Pesan Cepat</span>
                
              </a>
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
              <p class="mt-2 text-xs text-gray-600 leading-relaxed text-justify hyphens-auto">
                Pilihan <strong>Cotton Combed 30s</strong> atau CVC dengan kemasan polybag individual, hangtag custom, dan sablon full-color presisi tinggi.
              </p>
              <div class="mt-3.5 flex flex-wrap gap-1.5">
                <span class="text-[10px] font-semibold bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg border border-gray-200/70">Custom Packaging</span>
                <span class="text-[10px] font-semibold bg-brand-lightRed text-brand-red px-2.5 py-1 rounded-lg border border-red-100">Discharge / DTF</span>
              </div>
            </div>
            <div class="mt-5 pt-4 border-t border-gray-100">
              <a href="https://wa.me/{{ $waNumber ?? '6281111111031' }}?text={{ urlencode('Halo Zipzap, saya ingin pesan cepat Kaos Merchandise & Promosi.') }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white text-xs font-bold shadow-red-soft hover:shadow-red-glow transition-all cursor-pointer">
                <span>Pesan Cepat</span>
                
              </a>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>
