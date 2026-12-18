  <!-- ==================== 3B. TARGET MARKET (SIAPA YANG KAMI LAYANI) - MERAH LOGO & MAROON BLEND ==================== -->
  <section id="target-market" class="relative py-12 lg:py-16 bg-[#3B0508] overflow-hidden border-t border-[#8F0D11]/40">
    <!-- Aksen Garis Merah Atas -->
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-red via-[#FF5C61] to-transparent z-10"></div>

    <!-- Background Gradien Merah Logo (#EB1B21) di-mix Merah Maroon Mewah -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#9E0D13] via-[#610509] to-[#2E0204] pointer-events-none"></div>
    <div class="absolute -top-28 left-10 w-[520px] h-[360px] bg-brand-red/35 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute -bottom-28 right-10 w-[580px] h-[380px] bg-brand-red/25 blur-[130px] rounded-full pointer-events-none"></div>
    <div class="absolute top-1/2 left-1/3 -translate-y-1/2 w-[420px] h-[300px] bg-[#B81217]/30 blur-[100px] rounded-full pointer-events-none"></div>

    <!-- Pola Titik Grid Halus Lembut -->
    <div class="absolute inset-0 pointer-events-none opacity-25" 
         style="background-image: radial-gradient(rgba(255, 255, 255, 0.4) 1px, transparent 1px); background-size: 24px 24px;"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
      
      <!-- Header Section Tema Merah Logo & Maroon -->
      <div class="max-w-2xl mb-6 sm:mb-8">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight leading-tight">
          Siapa yang <span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-red-100 to-rose-200">Kami Layani?</span>
        </h2>
        <p class="mt-3 text-xs sm:text-sm text-red-100/90 leading-relaxed max-w-xl">
          ZIPZAP melayani berbagai kebutuhan produksi kaos custom dan garment untuk perusahaan, instansi, komunitas, hingga penyelenggara acara.
        </p>
      </div>

      <!-- Container: Foto Produksi di Kiri (Vertical Overhang) & Slider Kartu Overlapping di Kanan -->
      <div class="relative flex flex-col lg:flex-row items-center gap-6 lg:gap-0">
        
        <!-- Wadah Foto Kiri Lebih Tinggi (Vertical Overhang: h-[430px] lg:h-[460px] dengan Bingkai Halus) -->
        <div class="w-full lg:w-[44%] max-w-[500px] h-[340px] sm:h-[360px] lg:h-[380px] rounded-2xl overflow-hidden relative shadow-xl shrink-0 group mx-auto lg:mx-0 z-0 border border-white/10">
          
          <!-- Layer 5 Foto Dinamis dengan Crossfade Smooth -->
          <!-- 0. Perusahaan & Corporate -->
          <img loading="lazy" 
            id="tm-img-0"
            src="/assets/images/tentang-kami/klien-perusahaan-korporat-zipzap.webp" 
            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=800&q=80';"
            alt="Perusahaan & Corporate ZIPZAP GARMENT" 
            class="tm-dynamic-img absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-in-out opacity-100 scale-100"
          />
          <!-- 1. Instansi Pemerintah & Swasta -->
          <img loading="lazy" 
            id="tm-img-1"
            src="/assets/images/tentang-kami/klien-instansi-pemerintah-swasta-zipzap.webp" 
            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1541872703-74c5e44368f9?auto=format&fit=crop&w=800&q=80';"
            alt="Instansi Pemerintah & Swasta ZIPZAP GARMENT" 
            class="tm-dynamic-img absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-in-out opacity-0 scale-105 pointer-events-none"
          />
          <!-- 2. Event Organizer -->
          <img loading="lazy" 
            id="tm-img-2"
            src="/assets/images/tentang-kami/klien-event-organizer-zipzap.webp" 
            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=800&q=80';"
            alt="Event Organizer ZIPZAP GARMENT" 
            class="tm-dynamic-img absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-in-out opacity-0 scale-105 pointer-events-none"
          />
          <!-- 3. Yayasan & Komunitas -->
          <img loading="lazy" 
            id="tm-img-3"
            src="/assets/images/tentang-kami/klien-yayasan-komunitas-zipzap.webp" 
            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?auto=format&fit=crop&w=800&q=80';"
            alt="Yayasan & Komunitas ZIPZAP GARMENT" 
            class="tm-dynamic-img absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-in-out opacity-0 scale-105 pointer-events-none"
          />
          <!-- 4. Agency & Vendor Pihak Ketiga -->
          <img loading="lazy" 
            id="tm-img-4"
            src="/assets/images/tentang-kami/klien-agency-vendor-zipzap.webp" 
            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=800&q=80';"
            alt="Agency & Vendor ZIPZAP GARMENT" 
            class="tm-dynamic-img absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-in-out opacity-0 scale-105 pointer-events-none"
          />

          <!-- Gradient Overlay Halus -->
          <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-black/30 pointer-events-none"></div>
        </div>

        <!-- Slider Kartu di Sisi Kanan (Overlapping Menumpuk Elegan ke Foto di Desktop) -->
        <div class="w-full lg:w-[62%] lg:-ml-8 z-10 relative flex flex-col justify-center py-1 overflow-hidden">
          
          <!-- Track Wrapper (Swipe Touch di Mobile/Tablet, Smooth Transform di Desktop) -->
          <div class="w-full overflow-x-auto lg:overflow-hidden no-scrollbar snap-x snap-mandatory lg:snap-none py-4 px-1">
            <div id="target-market-track" class="flex gap-5 sm:gap-6 items-center transition-transform duration-500 ease-out will-change-transform">
              
              <!-- 0. Perusahaan & Corporate (Default Aktif Merah) -->
              <div onclick="goToSlide(0)" data-tm-index="0" class="tm-card active cursor-pointer w-[255px] sm:w-[275px] h-[305px] lg:h-[325px] rounded-2xl p-5 sm:p-5.5 bg-brand-red text-white shadow-2xl shadow-black/40 border-2 border-white/40 ring-2 ring-brand-red/50 flex flex-col justify-between shrink-0 transition-all duration-300 hover:-translate-y-1">
                <div>
                  <h3 class="tm-card-title text-base sm:text-lg font-extrabold leading-tight text-white">
                  Perusahaan &amp; Corporate
                </h3>
                <p class="tm-card-desc text-xs sm:text-[13px] leading-relaxed text-red-50 font-normal text-left sm:text-justify sm:hyphens-auto">
                    Seragam kerja harian, polo kantor, hingga pakaian operasional staf dengan material nyaman dan standar garmen presisi.
                  </p>
                </div>
              </div>

              <!-- 1. Instansi Pemerintah & Swasta (Kartu Putih Kontras) -->
              <div onclick="goToSlide(1)" data-tm-index="1" class="tm-card cursor-pointer w-[255px] sm:w-[275px] h-[305px] lg:h-[325px] rounded-2xl p-5 sm:p-5.5 bg-white text-gray-900 border border-white/10 shadow-2xl shadow-black/40 hover:shadow-red-900/20 flex flex-col justify-between shrink-0 transition-all duration-300 hover:-translate-y-1 group">
                <div>
                  <h3 class="tm-card-title text-base sm:text-lg font-extrabold leading-tight text-gray-900 group-hover:text-brand-red transition-colors">
                  Instansi Pemerintah &amp; Swasta
                </h3>
                <p class="tm-card-desc text-xs sm:text-[13px] leading-relaxed text-gray-600 font-normal text-left sm:text-justify sm:hyphens-auto">
                    Pengadaan pakaian dinas, kementerian, dinas daerah, BUMN, maupun institusi pendidikan berskala besar.
                  </p>
                </div>
              </div>

              <!-- 2. Event Organizer (Kartu Putih Kontras) -->
              <div onclick="goToSlide(2)" data-tm-index="2" class="tm-card cursor-pointer w-[255px] sm:w-[275px] h-[305px] lg:h-[325px] rounded-2xl p-5 sm:p-5.5 bg-white text-gray-900 border border-white/10 shadow-2xl shadow-black/40 hover:shadow-red-900/20 flex flex-col justify-between shrink-0 transition-all duration-300 hover:-translate-y-1 group">
                <div>
                  <h3 class="tm-card-title text-base sm:text-lg font-extrabold leading-tight text-gray-900 group-hover:text-brand-red transition-colors">
                  Event Organizer
                </h3>
                <p class="tm-card-desc text-xs sm:text-[13px] leading-relaxed text-gray-600 font-normal text-left sm:text-justify sm:hyphens-auto">
                    Kaos panitia, crew lapangan, festival konser, gathering akbar, hingga official merchandise acara berkapasitas ribuan pcs.
                  </p>
                </div>
              </div>

              <!-- 3. Yayasan & Komunitas (Kartu Putih Kontras) -->
              <div onclick="goToSlide(3)" data-tm-index="3" class="tm-card cursor-pointer w-[255px] sm:w-[275px] h-[305px] lg:h-[325px] rounded-2xl p-5 sm:p-5.5 bg-white text-gray-900 border border-white/10 shadow-2xl shadow-black/40 hover:shadow-red-900/20 flex flex-col justify-between shrink-0 transition-all duration-300 hover:-translate-y-1 group">
                <div>
                  <h3 class="tm-card-title text-base sm:text-lg font-extrabold leading-tight text-gray-900 group-hover:text-brand-red transition-colors">
                  Yayasan &amp; Komunitas
                </h3>
                <p class="tm-card-desc text-xs sm:text-[13px] leading-relaxed text-gray-600 font-normal text-left sm:text-justify sm:hyphens-auto">
                    Dresscode family gathering, bakti sosial, paguyuban alumni, klub hobi, dan organisasi nirlaba nasional.
                  </p>
                </div>
              </div>

              <!-- 4. Agency & Vendor Pihak Ketiga (Kartu Putih Kontras) -->
              <div onclick="goToSlide(4)" data-tm-index="4" class="tm-card cursor-pointer w-[255px] sm:w-[275px] h-[305px] lg:h-[325px] rounded-2xl p-5 sm:p-5.5 bg-white text-gray-900 border border-white/10 shadow-2xl shadow-black/40 hover:shadow-red-900/20 flex flex-col justify-between shrink-0 transition-all duration-300 hover:-translate-y-1 group">
                <div>
                  <h3 class="tm-card-title text-base sm:text-lg font-extrabold leading-tight text-gray-900 group-hover:text-brand-red transition-colors">
                  Agency &amp; Vendor
                </h3>
                <p class="tm-card-desc text-xs sm:text-[13px] leading-relaxed text-gray-600 font-normal text-left sm:text-justify sm:hyphens-auto">
                    Mitra produksi white-label terpercaya dengan kapasitas masal, pengerjaan cepat, dan jaminan kerahasiaan klien agensi Anda.
                  </p>
                </div>
              </div>

            </div>
          </div>

          <!-- Tombol Navigasi Slider Panah Kiri & Kanan (Frosted Glass Dark Theme) -->
          <div class="relative z-30 pointer-events-auto flex items-center justify-end gap-2.5 mt-3 pr-2">
            <button id="tm-prev-btn" onclick="prevSlide()" type="button" aria-label="Sebelumnya" class="relative z-30 pointer-events-auto cursor-pointer w-10 h-10 rounded-xl border border-white/20 bg-white/10 backdrop-blur-md text-white hover:bg-brand-red hover:border-brand-red hover:shadow-lg hover:shadow-brand-red/30 active:scale-95 flex items-center justify-center transition-all shadow-md">
              <i class="fa-solid fa-arrow-left text-sm pointer-events-none"></i>
            </button>
            <button id="tm-next-btn" onclick="nextSlide()" type="button" aria-label="Selanjutnya" class="relative z-30 pointer-events-auto cursor-pointer w-10 h-10 rounded-xl border border-white/20 bg-white/10 backdrop-blur-md text-white hover:bg-brand-red hover:border-brand-red hover:shadow-lg hover:shadow-brand-red/30 active:scale-95 flex items-center justify-center transition-all shadow-md">
              <i class="fa-solid fa-arrow-right text-sm pointer-events-none"></i>
            </button>
          </div>

        </div>

      </div>

    </div>
  </section>
