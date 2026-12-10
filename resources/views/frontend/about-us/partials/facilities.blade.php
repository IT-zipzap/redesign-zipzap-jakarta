  <!-- ==================== FASILITAS & PROSES PRODUKSI ==================== -->
  <section class="py-12 sm:py-16 lg:py-20 bg-slate-50 border-y border-gray-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-lightRed border border-red-200/80 text-brand-red text-xs font-extrabold tracking-[0.16em] uppercase shadow-xs mb-3.5">
          <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
          <span>FASILITAS &amp; PROSES PRODUKSI</span>
        </span>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark tracking-tight leading-tight">
          Standar Produksi <span class="text-brand-red">Terintegrasi</span>
        </h2>
        <div class="w-24 h-1.5 bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mx-auto mt-4"></div>
        <p class="mt-4 text-sm sm:text-base text-gray-600 leading-relaxed">
          Setiap pesanan kaos dan polo shirt diproses melalui 4 tahapan utama yang terkontrol untuk menjaga kualitas dan ketepatan waktu.
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach([
            ['step' => '01', 'icon' => 'fa-scissors', 'title' => 'Cutting', 'img' => 'cutting.webp', 'desc' => 'Pemotongan pola presisi sesuai size chart dan spesifikasi pesanan menggunakan mesin potong terstandar.'],
            ['step' => '02', 'icon' => 'fa-shirt', 'title' => 'Sewing', 'img' => 'sewing.webp', 'desc' => 'Penjahitan rapi dengan mesin jahit, obras, dan overdeck oleh penjahit berpengalaman.'],
            ['step' => '03', 'icon' => 'fa-palette', 'title' => 'Sablon & Bordir', 'img' => 'sablonbordir.webp', 'desc' => 'Aplikasi sablon Plastisol, DTF, maupun bordir komputer dengan warna tajam dan tahan lama.'],
            ['step' => '04', 'icon' => 'fa-clipboard-check', 'title' => 'Quality Control', 'img' => 'qualitycontrol.webp', 'desc' => 'Pemeriksaan menyeluruh pada jahitan, ukuran, dan hasil sablon sebelum pengemasan dan pengiriman.'],
        ] as $fac)
          <div class="group rounded-2xl border border-gray-200 bg-white overflow-hidden shadow-sm hover:border-red-200 hover:shadow-lg transition-all flex flex-col">
            <div class="relative aspect-[16/10] w-full overflow-hidden bg-gray-100">
              <img src="{{ asset('storage/gambar_per_menu/about-us/' . $fac['img']) }}"
                   alt="{{ $fac['title'] }} - Standar Produksi ZIPZAP"
                   class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                   loading="lazy">
              <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-xs text-[11px] font-extrabold tracking-widest text-brand-dark shadow-xs">{{ $fac['step'] }}</span>
            </div>
            <div class="p-6 flex-1">
              <div class="flex items-center gap-3 mb-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-lightRed text-brand-red text-base group-hover:bg-brand-red group-hover:text-white transition-colors">
                  <i class="fa-solid {{ $fac['icon'] }}"></i>
                </div>
                <h3 class="text-lg font-extrabold text-brand-dark">{{ $fac['title'] }}</h3>
              </div>
              <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">{{ $fac['desc'] }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
