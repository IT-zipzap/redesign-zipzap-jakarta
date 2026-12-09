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
            ['step' => '01', 'icon' => 'fa-scissors', 'title' => 'Cutting', 'desc' => 'Pemotongan pola presisi sesuai size chart dan spesifikasi pesanan menggunakan mesin potong terstandar.'],
            ['step' => '02', 'icon' => 'fa-shirt', 'title' => 'Sewing', 'desc' => 'Penjahitan rapi dengan mesin jahit, obras, dan overdeck oleh penjahit berpengalaman.'],
            ['step' => '03', 'icon' => 'fa-palette', 'title' => 'Sablon & Bordir', 'desc' => 'Aplikasi sablon Plastisol, DTF, maupun bordir komputer dengan warna tajam dan tahan lama.'],
            ['step' => '04', 'icon' => 'fa-clipboard-check', 'title' => 'Quality Control', 'desc' => 'Pemeriksaan menyeluruh pada jahitan, ukuran, dan hasil sablon sebelum pengemasan dan pengiriman.'],
        ] as $fac)
          <div class="group rounded-2xl border border-gray-200 bg-white p-6 shadow-sm hover:border-red-200 hover:shadow-lg transition-all">
            <div class="flex items-center justify-between mb-4">
              <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-lightRed text-brand-red text-lg group-hover:bg-brand-red group-hover:text-white transition-colors">
                <i class="fa-solid {{ $fac['icon'] }}"></i>
              </div>
              <span class="text-xs font-extrabold tracking-widest text-gray-300">{{ $fac['step'] }}</span>
            </div>
            <h3 class="text-lg font-extrabold text-brand-dark">{{ $fac['title'] }}</h3>
            <p class="mt-2 text-xs sm:text-sm text-gray-600 leading-relaxed">{{ $fac['desc'] }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </section>
