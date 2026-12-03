  <!-- ==================== 3B. TESTIMONI & STUDI KASUS KLIEN ==================== -->
  <section class="relative py-12 sm:py-16 lg:py-24 bg-slate-50 border-t border-b border-gray-200/70 overflow-hidden" style="background-color: #f8fafc;">

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
      
      <!-- Section Header -->
      <div class="text-center max-w-3xl mx-auto mb-14">
        <span class="inline-flex items-center gap-2 text-[11px] sm:text-xs font-extrabold uppercase tracking-[0.16em] text-brand-red bg-red-100/70 border border-red-200/60 px-4 py-1.5 rounded-full shadow-xs">
          <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span> Testimoni Klien
        </span>
        <h2 class="mt-4 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-brand-dark leading-tight">
          {!! $settings['video_section_title'] ?? 'Mengapa Banyak Perusahaan Memilih <span class="text-brand-red">ZIPZAP</span> sebagai Partner Konveksi?' !!}
        </h2>
        <!-- Garis Aksen Gradasi Merah di Bawah Judul -->
        <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
      </div>

      <!-- Video Grid (Horizontal Swipe on Mobile) -->
      <div class="flex overflow-x-auto snap-x snap-mandatory gap-5 pb-4 -mx-4 px-4 md:mx-0 md:px-0 md:pb-0 md:grid md:grid-cols-3 md:gap-7 md:overflow-visible [&>*]:w-[85vw] [&>*]:max-w-[340px] [&>*]:shrink-0 [&>*]:snap-center md:[&>*]:w-auto md:[&>*]:max-w-none">
        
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
              <p class="mt-2.5 text-sm text-gray-600 leading-relaxed text-justify hyphens-auto">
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
              <p class="mt-2.5 text-sm text-gray-600 leading-relaxed text-justify hyphens-auto">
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
              <p class="mt-2.5 text-sm text-gray-600 leading-relaxed text-justify hyphens-auto">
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
