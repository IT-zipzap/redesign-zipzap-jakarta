  <!-- ==================== 4. TENTANG KAMI & LOKASI (CARD MEMBULAT DENGAN LATAR MERAH LOGO & MAROON) ==================== -->
  <section id="tentang-kami" class="py-10 sm:py-12 lg:py-20 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="relative overflow-hidden rounded-[24px] sm:rounded-[32px] lg:rounded-[38px] p-4 sm:p-8 lg:p-12 section-brand-blend shadow-2xl border border-white/15" style="background: linear-gradient(135deg, #c8102e 0%, #b91c1c 55%, #7f1d1d 100%);">
        <div class="pointer-events-none absolute -top-24 -left-24 w-80 h-80 rounded-full bg-white/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-[#5C0609]/60 blur-3xl"></div>
        <div class="pointer-events-none absolute top-1/2 left-1/3 -translate-y-1/2 w-72 h-72 rounded-full bg-brand-red/25 blur-3xl"></div>
        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-12 items-center">
        
        <!-- Kiri: Image Carousel dengan Partial Peek Slide Kanan & Badge 18+ Tahun -->
        <div class="hidden lg:block lg:col-span-5 relative">
          <!-- Frame Carousel dengan Sudut Membulat -->
          <div class="relative overflow-hidden rounded-[28px] bg-gray-50 border border-gray-100 shadow-sm">
            <!-- Track Slides (Geser Mulus dengan Gap) -->
            <div id="about-carousel-track" class="flex gap-3 transition-transform duration-500 ease-out select-none">
              
              <!-- Slide 1: Office Representative PT Nusa Garment Indonesia -->
              <div class="relative w-full sm:w-[84%] shrink-0 aspect-[4/3] sm:aspect-[4/5] rounded-[24px] overflow-hidden bg-white">
                <img loading="lazy" src="/assets/images/tentang-kami/office-representative.webp" alt="" aria-hidden="true" draggable="false" class="absolute inset-0 w-full h-full object-cover blur-xl scale-110 brightness-105 opacity-55">
                <img loading="lazy" 
                  src="/assets/images/tentang-kami/office-representative.webp" 
                  alt="Office Representative PT Nusa Garment Indonesia - ZIPZAP" 
                  draggable="false"
                  class="relative z-10 w-full h-full object-contain"
                >
              </div>

              <!-- Slide 2: Production Center Nusa Garment Indonesia -->
              <div class="relative w-full sm:w-[84%] shrink-0 aspect-[4/3] sm:aspect-[4/5] rounded-[24px] overflow-hidden bg-white">
                <img loading="lazy" src="/assets/images/tentang-kami/production-center.webp" alt="" aria-hidden="true" draggable="false" class="absolute inset-0 w-full h-full object-cover blur-xl scale-110 brightness-105 opacity-55">
                <img loading="lazy" 
                  src="/assets/images/tentang-kami/production-center.webp" 
                  alt="Production Center Nusa Garment Indonesia Yogyakarta" 
                  draggable="false"
                  class="relative z-10 w-full h-full object-contain"
                >
              </div>

            </div>

            <!-- Red Experience Badge Overlapping Bottom Right (Responsif Mobile) -->
            <div class="absolute bottom-2.5 right-2.5 sm:bottom-5 sm:right-5 bg-brand-red text-white rounded-2xl p-3 sm:p-5 shadow-2xl max-w-[185px] sm:max-w-[260px] z-20">
              <div class="flex items-center gap-2 sm:gap-3">
                <span class="text-2xl sm:text-4xl font-extrabold leading-none">10+</span>
                <span class="text-[9px] sm:text-[11px] font-extrabold uppercase tracking-wider leading-tight text-red-100">
                  TAHUN DEDIKASI<br>INDUSTRI GARMEN
                </span>
              </div>
              <p class="mt-1.5 sm:mt-2.5 text-[10px] sm:text-xs text-white/90 leading-relaxed font-normal text-left sm:text-justify sm:hyphens-auto">
                Melayani skala korporasi BUMN, swasta nasional, instansi, hingga event berskala besar.
              </p>
            </div>
          </div>

          <!-- Tombol Navigasi Carousel (< dan >) di Bawah Gambar -->
          <div class="relative z-30 mt-4 flex items-center justify-center sm:justify-start gap-2.5">
            <button 
              type="button" 
              onclick="slideAboutCarousel(-1)" 
              class="w-11 h-11 rounded-xl border border-gray-200 bg-white text-gray-700 hover:text-brand-red hover:border-brand-red hover:shadow-xs flex items-center justify-center transition-all cursor-pointer"
              aria-label="Slide sebelumnya"
            >
              <i class="fa-solid fa-chevron-left text-xs"></i>
            </button>
            <button 
              type="button" 
              onclick="slideAboutCarousel(1)" 
              class="w-11 h-11 rounded-xl border border-gray-200 bg-white text-gray-700 hover:text-brand-red hover:border-brand-red hover:shadow-xs flex items-center justify-center transition-all cursor-pointer"
              aria-label="Slide berikutnya"
            >
              <i class="fa-solid fa-chevron-right text-xs"></i>
            </button>
          </div>
        </div>

        <!-- Kanan: Narasi & 2 Kartu Lokasi (Office Representative & Production Center) -->
        <div class="lg:col-span-7 pt-2 lg:pt-0">
          <h2 class="text-3xl sm:text-4xl font-extrabold text-white leading-tight tracking-tight">
            Partner Konveksi Kaos dan Polo untuk Kebutuhan Korporat
          </h2>
          <p class="mt-3.5 text-white/90 text-sm sm:text-base leading-relaxed text-left sm:text-justify sm:hyphens-auto">
            Dengan pengalaman lebih dari 18 tahun di industri garment, ZIPZAP menghadirkan solusi konveksi kaos dan polo yang mengutamakan standar kualitas, konsistensi produksi, dan kebutuhan perusahaan.
          </p>

          <!-- 2 Kartu Lokasi Berdampingan Sesuai Mockup Gambar -->
          <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3.5 sm:gap-5">
            
            <!-- Kartu 1: Office Representative -->
            <div class="rounded-2xl border border-gray-200 bg-white shadow-xs overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
              <div class="p-4 sm:p-5">
                <div class="flex items-start gap-3">
                  <div class="w-10 h-10 rounded-xl bg-brand-red text-white flex items-center justify-center shadow-xs shrink-0">
                    <i class="fa-solid fa-hotel text-base text-white"></i>
                  </div>
                  <div>
                    <h3 class="text-sm font-bold text-gray-900 leading-snug">Office Representative</h3>
                    <p id="office-address-text" class="text-xs text-gray-500 mt-0.5 font-normal leading-relaxed text-left sm:text-justify sm:hyphens-auto">
                      Jl. Bintaro Tengah, Jakarta Selatan
                    </p>
                  </div>
                </div>

                <!-- Filter Wilayah Jakarta, Bogor, Depok (Pills) -->
                <div class="mt-4 flex flex-wrap items-center gap-2">
                  <button type="button" onclick="switchOfficeRegion('jakarta', this)" class="office-region-btn min-h-[38px] px-4 py-1.5 rounded-full text-xs font-semibold bg-brand-darkRed text-white shadow-xs transition-all cursor-pointer">
                    Jakarta
                  </button>
                  <button type="button" onclick="switchOfficeRegion('bogor', this)" class="office-region-btn min-h-[38px] px-4 py-1.5 rounded-full text-xs font-medium border border-gray-200 bg-white text-gray-600 hover:border-brand-red hover:text-brand-red transition-all cursor-pointer">
                    Bogor
                  </button>
                  <button type="button" onclick="switchOfficeRegion('depok', this)" class="office-region-btn min-h-[38px] px-4 py-1.5 rounded-full text-xs font-medium border border-gray-200 bg-white text-gray-600 hover:border-brand-red hover:text-brand-red transition-all cursor-pointer">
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
                <p class="text-xs text-gray-500 mt-3 font-normal leading-relaxed text-left sm:text-justify sm:hyphens-auto">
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

          <div class="mt-5">
            <a href="{{ route('pages.kontak') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-xs font-extrabold uppercase tracking-wider text-brand-red shadow-sm hover:bg-red-50 transition-colors">
              <i class="fa-solid fa-location-dot"></i>
              Lokasi &amp; Kontak Lengkap
              <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
          </div>
        </div>

        </div>
      </div>
    </div>
  </section>

  <script>
    (function () {
      let idx = 0;
      const track = document.getElementById('about-carousel-track');
      if (!track) return;
      const total = track.children.length || 3;

      window.slideAboutCarousel = function (direction) {
        idx = (idx + direction + total) % total;
        track.style.transform = 'translateX(-' + (idx === 0 ? 0 : 71) + '%)';
      };

      let startX = 0;
      let isDragging = false;
      track.addEventListener('mousedown', (e) => { startX = e.clientX; isDragging = true; });
      window.addEventListener('mouseup', (e) => {
        if (!isDragging) return;
        isDragging = false;
        const diff = e.clientX - startX;
        if (Math.abs(diff) > 40) window.slideAboutCarousel(diff < 0 ? 1 : -1);
      });
      track.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; isDragging = true; }, { passive: true });
      track.addEventListener('touchend', (e) => {
        if (!isDragging) return;
        isDragging = false;
        const diff = e.changedTouches[0].clientX - startX;
        if (Math.abs(diff) > 40) window.slideAboutCarousel(diff < 0 ? 1 : -1);
      });
    })();
  </script>
