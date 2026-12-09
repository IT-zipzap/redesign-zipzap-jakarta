  <!-- ==================== 5. JARINGAN OPERASIONAL & LOKASI KAMI (INTERACTIVE MAPS) ==================== -->
  <section id="lokasi-kami" class="py-16 lg:py-24 bg-white">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Header Section -->
      <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-lightRed border border-red-200/80 text-brand-red text-xs font-extrabold tracking-[0.16em] uppercase mb-3.5 shadow-xs">
          <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span> JARINGAN OPERASIONAL &amp; LOKASI KAMI
        </span>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark tracking-tight leading-tight">
          Kantor Perwakilan &amp; <span class="text-brand-red">Pusat Produksi ZIPZAP</span>
        </h2>
        <div class="w-24 h-1.5 bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mx-auto mt-4"></div>
        <p class="mt-3 text-sm sm:text-base text-gray-600">
          Didukung kantor perwakilan dan fasilitas produksi yang terintegrasi, ZIPZAP siap memenuhi kebutuhan produksi kaos custom dan garment dengan proses yang terkoordinasi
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
                  <p id="office-branch-address" class="text-xs text-gray-600 mt-0.5 leading-relaxed text-justify hyphens-auto">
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
                  <p class="text-xs text-gray-600 mt-0.5 leading-relaxed text-justify hyphens-auto">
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
