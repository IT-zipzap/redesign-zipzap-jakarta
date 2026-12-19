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
        
        <!-- Produk 3: Kaos Event & Gathering (Cotton Combed 24s / 30s) -->
        <div class="catalog-card bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col group" data-category="gathering">
          <div class="h-1 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>
          <div class="relative h-80 bg-gradient-to-b from-slate-100 to-slate-200/70 overflow-hidden">
            <img width="2800" height="3800" 
              src="{{ asset('assets/images/katalog/konveksi-jersey-custom-zipzap.webp') }}" 
              onerror="this.onerror=null;this.src='https://placehold.co/C8102E/FFFFFF?text=Kaos+Gathering+Combed';"
              alt="Kaos Event dan Gathering Cotton Combed 24s/30s" 
              class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
              loading="lazy" fetchpriority="low"
            />
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-black/20 to-transparent"></div>
          </div>
          <div class="p-5 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-lg font-extrabold text-brand-dark group-hover:text-brand-red transition-colors">Kaos Gathering Combed 24s/30s</h3>
              <p class="mt-2 text-xs text-gray-600 leading-relaxed">
                100% Cotton Combed adem untuk aktivitas outdoor dan gathering, dengan sablon tajam.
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
          <div class="relative h-80 bg-gradient-to-b from-slate-100 to-slate-200/70 overflow-hidden">
            <img width="1080" height="1350" 
              src="{{ asset('assets/images/katalog/poloshirt-seragam-kantor-ormat.webp') }}" 
              onerror="this.onerror=null;this.src='https://placehold.co/1F2937/FFFFFF?text=Merchandise+dan+Sablon';"
              alt="Kaos Merchandise Promosi dan Sablon Custom" 
              class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
              loading="lazy" fetchpriority="low"
            />
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-black/20 to-transparent"></div>
          </div>
          <div class="p-5 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-lg font-extrabold text-brand-dark group-hover:text-brand-red transition-colors">Kaos Merchandise &amp; Promosi</h3>
              <p class="mt-2 text-xs text-gray-600 leading-relaxed">
                Cotton Combed 30s atau CVC dengan sablon full-color presisi dan kemasan rapi.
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

        <!-- Produk 5: Kemeja Seragam Kantor -->
        <div class="catalog-card bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col group" data-category="polo">
          <div class="h-1 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>
          <div class="relative h-80 bg-gradient-to-b from-slate-100 to-slate-200/70 overflow-hidden">
            <img width="2800" height="3800"
              src="{{ asset('assets/images/katalog/konveksi-kemeja-seragam-kantor-zipzap.webp') }}"
              alt="Kemeja Seragam Kantor Custom ZIPZAP"
              class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
              loading="lazy" fetchpriority="low"
            />
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-black/20 to-transparent"></div>
          </div>
          <div class="p-5 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-lg font-extrabold text-brand-dark group-hover:text-brand-red transition-colors">Polo Shirt Kombinasi Batik</h3>
              <p class="mt-2 text-xs text-gray-600 leading-relaxed">
                Polo shirt seragam kantor dengan aksen batik elegan, bahan Lacoste CVC adem dan bordir logo presisi.
              </p>
              <div class="mt-3.5 flex flex-wrap gap-1.5">
                <span class="text-[10px] font-semibold bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg border border-gray-200/70">Lacoste + Batik</span>
                <span class="text-[10px] font-semibold bg-brand-lightRed text-brand-red px-2.5 py-1 rounded-lg border border-red-100">Bordir Komputer</span>
              </div>
            </div>
            <div class="mt-5 pt-4 border-t border-gray-100">
              <a href="https://wa.me/{{ $waNumber ?? '6281111111031' }}?text={{ urlencode('Halo Zipzap, saya ingin pesan cepat Polo Shirt Kombinasi Batik.') }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white text-xs font-bold shadow-red-soft hover:shadow-red-glow transition-all cursor-pointer">
                <span>Pesan Cepat</span>
              </a>
            </div>
          </div>
        </div>

        <!-- Produk 6: Polo Shirt Custom Seragam -->
        <div class="catalog-card bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col group" data-category="polo">
          <div class="h-1 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>
          <div class="relative h-80 bg-gradient-to-b from-slate-100 to-slate-200/70 overflow-hidden">
            <img width="2800" height="3800"
              src="{{ asset('assets/images/katalog/polo-shirt-custom-seragam-zipzap.webp') }}"
              alt="Polo Shirt Custom Seragam ZIPZAP"
              class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
              loading="lazy" fetchpriority="low"
            />
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-black/20 to-transparent"></div>
          </div>
          <div class="p-5 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-lg font-extrabold text-brand-dark group-hover:text-brand-red transition-colors">Polo Shirt Custom Seragam</h3>
              <p class="mt-2 text-xs text-gray-600 leading-relaxed">
                Polo shirt seragam perusahaan berbahan Lacoste CVC/Pique adem dengan kerah kokoh.
              </p>
              <div class="mt-3.5 flex flex-wrap gap-1.5">
                <span class="text-[10px] font-semibold bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg border border-gray-200/70">Lacoste CVC/Pique</span>
                <span class="text-[10px] font-semibold bg-brand-lightRed text-brand-red px-2.5 py-1 rounded-lg border border-red-100">Custom Warna</span>
              </div>
            </div>
            <div class="mt-5 pt-4 border-t border-gray-100">
              <a href="https://wa.me/{{ $waNumber ?? '6281111111031' }}?text={{ urlencode('Halo Zipzap, saya ingin pesan cepat Polo Shirt Custom Seragam.') }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white text-xs font-bold shadow-red-soft hover:shadow-red-glow transition-all cursor-pointer">
                <span>Pesan Cepat</span>
              </a>
            </div>
          </div>
        </div>

        <!-- Produk 7: Polo Shirt Seragam Bank BCA -->
        <div class="catalog-card bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col group" data-category="polo">
          <div class="h-1 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>
          <div class="relative h-80 bg-gradient-to-b from-slate-100 to-slate-200/70 overflow-hidden">
            <img width="1080" height="1350"
              src="{{ asset('assets/images/katalog/poloshirt-seragam-bank-bca.webp') }}"
              alt="Polo Shirt Seragam Korporat Bank BCA"
              class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
              loading="lazy" fetchpriority="low"
            />
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-black/20 to-transparent"></div>
          </div>
          <div class="p-5 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-lg font-extrabold text-brand-dark group-hover:text-brand-red transition-colors">Polo Shirt Korporat &amp; Bank</h3>
              <p class="mt-2 text-xs text-gray-600 leading-relaxed">
                Seragam polo standar perbankan &amp; BUMN dengan bordir presisi dan warna konsisten.
              </p>
              <div class="mt-3.5 flex flex-wrap gap-1.5">
                <span class="text-[10px] font-semibold bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg border border-gray-200/70">Standar Korporat</span>
                <span class="text-[10px] font-semibold bg-brand-lightRed text-brand-red px-2.5 py-1 rounded-lg border border-red-100">Bordir Presisi</span>
              </div>
            </div>
            <div class="mt-5 pt-4 border-t border-gray-100">
              <a href="https://wa.me/{{ $waNumber ?? '6281111111031' }}?text={{ urlencode('Halo Zipzap, saya ingin pesan cepat Polo Shirt Korporat & Bank.') }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white text-xs font-bold shadow-red-soft hover:shadow-red-glow transition-all cursor-pointer">
                <span>Pesan Cepat</span>
              </a>
            </div>
          </div>
        </div>

        <!-- Produk 8: Polo Shirt Seragam Perusahaan Lintec -->
        <div class="catalog-card bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col group" data-category="polo">
          <div class="h-1 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>
          <div class="relative h-80 bg-gradient-to-b from-slate-100 to-slate-200/70 overflow-hidden">
            <img width="1080" height="1350"
              src="{{ asset('assets/images/katalog/poloshirt-seragam-perusahaan-lintec.webp') }}"
              alt="Polo Shirt Seragam Perusahaan Lintec"
              class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
              loading="lazy" fetchpriority="low"
            />
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-black/20 to-transparent"></div>
          </div>
          <div class="p-5 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-lg font-extrabold text-brand-dark group-hover:text-brand-red transition-colors">Polo Seragam Perusahaan</h3>
              <p class="mt-2 text-xs text-gray-600 leading-relaxed">
                Seragam operasional staf &amp; pabrik yang nyaman dipakai seharian dengan bahan berkualitas.
              </p>
              <div class="mt-3.5 flex flex-wrap gap-1.5">
                <span class="text-[10px] font-semibold bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg border border-gray-200/70">Cotton Pique</span>
                <span class="text-[10px] font-semibold bg-brand-lightRed text-brand-red px-2.5 py-1 rounded-lg border border-red-100">QC Ketat</span>
              </div>
            </div>
            <div class="mt-5 pt-4 border-t border-gray-100">
              <a href="https://wa.me/{{ $waNumber ?? '6281111111031' }}?text={{ urlencode('Halo Zipzap, saya ingin pesan cepat Polo Seragam Perusahaan.') }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white text-xs font-bold shadow-red-soft hover:shadow-red-glow transition-all cursor-pointer">
                <span>Pesan Cepat</span>
              </a>
            </div>
          </div>
        </div>

        <!-- Produk 9: Polo Shirt Seragam Kantor Sicer -->
        <div class="catalog-card bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col group" data-category="polo">
          <div class="h-1 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>
          <div class="relative h-80 bg-gradient-to-b from-slate-100 to-slate-200/70 overflow-hidden">
            <img width="1080" height="1350"
              src="{{ asset('assets/images/katalog/poloshirt-seragam-kantor-sicer.webp') }}"
              alt="Polo Shirt Seragam Kantor Sicer"
              class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500"
              loading="lazy" fetchpriority="low"
            />
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-black/20 to-transparent"></div>
          </div>
          <div class="p-5 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-lg font-extrabold text-brand-dark group-hover:text-brand-red transition-colors">Polo Seragam Kantor</h3>
              <p class="mt-2 text-xs text-gray-600 leading-relaxed">
                Desain polo kantor modern dan profesional untuk mendukung tampilan tim perusahaan Anda.
              </p>
              <div class="mt-3.5 flex flex-wrap gap-1.5">
                <span class="text-[10px] font-semibold bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg border border-gray-200/70">Lacoste CVC</span>
                <span class="text-[10px] font-semibold bg-brand-lightRed text-brand-red px-2.5 py-1 rounded-lg border border-red-100">Finishing Rapi</span>
              </div>
            </div>
            <div class="mt-5 pt-4 border-t border-gray-100">
              <a href="https://wa.me/{{ $waNumber ?? '6281111111031' }}?text={{ urlencode('Halo Zipzap, saya ingin pesan cepat Polo Seragam Kantor.') }}" target="_blank" rel="noopener noreferrer" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-brand-red to-brand-darkRed hover:from-brand-darkRed hover:to-brand-red text-white text-xs font-bold shadow-red-soft hover:shadow-red-glow transition-all cursor-pointer">
                <span>Pesan Cepat</span>
              </a>
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>
