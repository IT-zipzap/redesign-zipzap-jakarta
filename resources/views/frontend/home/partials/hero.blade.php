  <!-- ==================== 2. HERO SECTION (CENTERED EDITORIAL + DUAL MODEL CUTOUT) ==================== -->
  @php
      $heroClientLogos = (isset($clients) && count($clients) > 0) ? collect($clients) : collect([
          (object)['name' => 'Wijaya Karya', 'logo' => 'clients/pYfl021FliFZ9GVT1xFQ9kIsl0xZgFOCwiIRkQFC.webp'],
          (object)['name' => 'Waskita', 'logo' => 'clients/vEyum4dvRtxD9vjVG64L51nRMzVdnlpylAGGQmh2.webp'],
          (object)['name' => 'Adaro', 'logo' => 'clients/Zl6nRhF00o4rsDtREFp8NjWBWCeDwQCcCj3vMnFm.webp'],
          (object)['name' => 'Garuda Indonesia', 'logo' => 'clients/GrmCtZgaTGdhmIG5SCS70uJS2VNJIaFXt8g7JuVg.webp'],
          (object)['name' => 'BCA', 'logo' => 'clients/kia1fzKWskcKaWCOIaB7vwxQ05fIgoIgpVtvrb58.webp'],
          (object)['name' => 'BRI', 'logo' => 'clients/ZxPhhzjRDWJP60GCaWud1M4s25DGPVX2Dx8x3SX8.webp'],
          (object)['name' => 'Dompet Dhuafa', 'logo' => 'clients/1jL6tWKdGTvZLbvypenUW3dlOatbiWIF0rzGzcN0.webp'],
          (object)['name' => 'Shopee', 'logo' => 'clients/ZC79MBWCgghkSpJo1pShnyvFt5OgogMBCxssl4ab.webp'],
      ]);
  @endphp

  <section id="beranda" class="hero-standard relative w-full overflow-hidden bg-white pt-24 pb-10 sm:pt-28 sm:pb-14 lg:min-h-[88vh] lg:flex lg:items-center">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-4">

        <!-- Sisi Kiri: Foto Model Kaos Merah + Lingkaran Merah + Floating Badge -->
        <div class="relative hidden lg:col-span-3 lg:flex items-end justify-center min-h-[430px]">
          <div class="relative flex items-end justify-center w-full max-w-[300px] h-[410px]">
            <!-- Lingkaran Merah Lembut di Belakang Model -->
            <div class="absolute bottom-2 left-1/2 -translate-x-1/2 h-[265px] w-[265px] xl:h-[290px] xl:w-[290px] rounded-full bg-gradient-to-br from-[#f87171] via-[#ef4444]/80 to-[#b91c1c]/85 shadow-lg"></div>

            <!-- Floating Card Ikon Swatch Kain + Checkmark Hijau -->
            <div class="absolute top-6 right-1 xl:right-2 z-20 flex h-[76px] w-[76px] items-center justify-center rounded-2xl border border-gray-100 bg-white shadow-[0_14px_32px_rgba(17,24,39,0.12)]">
              <svg class="h-10 w-10 text-[#b91c1c]" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 12L15.5 9L19 12L22.5 9L26 12L29.5 9L33 12V33L29.5 36L26 33L22.5 36L19 33L15.5 36L12 33V12Z" fill="#b91c1c" fill-opacity="0.14" stroke="#b91c1c" stroke-width="2.2" stroke-linejoin="round"/>
                <path d="M17 17H28M17 22.5H28M17 28H24" stroke="#b91c1c" stroke-width="2.2" stroke-linecap="round"/>
              </svg>
              <span class="absolute -top-2 -right-2 flex h-7 w-7 items-center justify-center rounded-full bg-emerald-500 text-white shadow-md ring-2 ring-white">
                <i class="fa-solid fa-check text-xs"></i>
              </span>
            </div>

            <!-- Foto Cutout Model Kiri (Terpotong Rapi di Bawah Lingkaran) -->
            <div class="relative z-10 flex h-[395px] w-full items-end justify-center overflow-hidden rounded-b-full">
              <img
                src="{{ asset('storage/site-assets/hero-model-left.webp') }}"
                alt="Model Kaos Merah PT ZIPZAP GARMENT"
                class="h-[385px] w-auto object-contain object-bottom drop-shadow-[0_14px_24px_rgba(0,0,0,0.18)]"
                fetchpriority="high"
                decoding="async"
              />
            </div>
          </div>
        </div>

        <!-- Tengah: Label, Judul Utama, Deskripsi, 2 Tombol CTA, & Deretan Logo Klien -->
        <div class="lg:col-span-6 text-center px-1 sm:px-4">
          <span class="inline-flex items-center gap-2 rounded-full border border-red-200/80 bg-brand-lightRed px-4 py-1.5 text-xs font-extrabold uppercase tracking-[0.16em] text-brand-red shadow-xs mb-4">
            <span class="h-1.5 w-1.5 rounded-full bg-brand-red"></span>
            JASA KONVEKSI &amp; GARMENT
          </span>

          @php
              $heroTitle = $settings['hero_title'] ?? 'Konveksi Profesional untuk Kebutuhan <span class="text-brand-red" style="color: #b91c1c;">Apparel Perusahaan</span>';
              $heroTitle = trim(preg_replace('/\s{2,}/', ' ', preg_replace('/\s*\bjakarta\b/i', '', $heroTitle)));
              if (!str_contains($heroTitle, 'text-brand-red') && !str_contains($heroTitle, '<span')) {
                  $words = explode(' ', $heroTitle);
                  if (count($words) > 2) {
                      $heroTitle = implode(' ', array_slice($words, 0, -2)) . ' <span class="text-brand-red" style="color: #b91c1c;">' . implode(' ', array_slice($words, -2)) . '</span>';
                  } else {
                      $heroTitle = '<span class="text-brand-red" style="color: #b91c1c;">' . $heroTitle . '</span>';
                  }
              }
          @endphp

          <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#0a0a0a] leading-[1.12] tracking-tight">
            Konveksi Seragam <span class="text-brand-red" style="color: #b91c1c;">Kaos dan Polo Shirt</span> untuk Perusahaan
          </h1>
          <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>

          <p class="mt-4 sm:mt-5 text-sm sm:text-base text-gray-600 leading-relaxed max-w-xl mx-auto">
            Solusi kaos dan polo shirt custom untuk perusahaan, instansi, dan event dengan kapasitas produksi hingga 1.000 pcs per hari, kualitas terjamin, dan pengiriman tepat waktu.
          </p>

          <!-- Highlight Badges: Garansi Produksi & Garansi Tepat Waktu -->
          <div class="mt-5 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs sm:text-sm font-semibold text-[#0a0a0a]">
            <span class="inline-flex items-center gap-1.5">
              <i class="fa-solid fa-shield-halved text-brand-red" style="color: #b91c1c;"></i>
              Garansi Produksi
            </span>
            <span class="inline-flex items-center gap-1.5">
              <i class="fa-solid fa-clock text-brand-red" style="color: #b91c1c;"></i>
              Garansi Tepat Waktu
            </span>
          </div>

          <!-- 3 Kartu Statistik -->
          <div id="hero-stats" class="mt-5 grid grid-cols-3 gap-2 sm:gap-3 w-full max-w-2xl mx-auto">

            <!-- Stat 1: 3.000+ Mitra Perusahaan -->
            <div class="bg-white/95 backdrop-blur-md rounded-xl px-2 py-2.5 sm:px-3.5 sm:py-2.5 shadow-lg border border-gray-200/80 border-b-[3px] border-b-brand-red flex flex-col sm:flex-row items-center text-center sm:text-left gap-1.5 sm:gap-2.5 transition-transform hover:-translate-y-0.5 min-h-[60px]">
              <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-brand-lightRed text-brand-red flex items-center justify-center shrink-0">
                <i class="fa-solid fa-building text-xs text-brand-red"></i>
              </div>
              <div class="min-w-0 flex-1">
                <div class="text-xs sm:text-base lg:text-lg font-extrabold text-brand-dark leading-none tracking-tight whitespace-nowrap">
                  <span class="stat-counter" data-target="3000" data-suffix="+">0</span>
                </div>
                <div class="text-[10px] sm:text-[11px] font-bold text-gray-500 mt-1 leading-tight">Mitra Perusahaan</div>
              </div>
            </div>

            <!-- Stat 2: 300.000+ Seragam Diproduksi -->
            <div class="bg-white/95 backdrop-blur-md rounded-xl px-2 py-2.5 sm:px-3.5 sm:py-2.5 shadow-lg border border-gray-200/80 border-b-[3px] border-b-brand-red flex flex-col sm:flex-row items-center text-center sm:text-left gap-1.5 sm:gap-2.5 transition-transform hover:-translate-y-0.5 min-h-[60px]">
              <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-brand-lightRed text-brand-red flex items-center justify-center shrink-0">
                <i class="fa-solid fa-shirt text-xs text-brand-red"></i>
              </div>
              <div class="min-w-0 flex-1">
                <div class="text-xs sm:text-base lg:text-lg font-extrabold text-brand-dark leading-none tracking-tight whitespace-nowrap">
                  <span class="stat-counter" data-target="300000" data-suffix="+">0</span>
                </div>
                <div class="text-[10px] sm:text-[11px] font-bold text-gray-500 mt-1 leading-tight">Seragam Diproduksi</div>
              </div>
            </div>

            <!-- Stat 3: 10+ Tahun Pengalaman -->
            <div class="bg-white/95 backdrop-blur-md rounded-xl px-2 py-2.5 sm:px-3.5 sm:py-2.5 shadow-lg border border-gray-200/80 border-b-[3px] border-b-brand-red flex flex-col sm:flex-row items-center text-center sm:text-left gap-1.5 sm:gap-2.5 transition-transform hover:-translate-y-0.5 min-h-[60px]">
              <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-brand-lightRed text-brand-red flex items-center justify-center shrink-0">
                <i class="fa-solid fa-award text-xs text-brand-red"></i>
              </div>
              <div class="min-w-0 flex-1">
                <div class="text-xs sm:text-base lg:text-lg font-extrabold text-brand-dark leading-none tracking-tight whitespace-nowrap">
                  <span class="stat-counter" data-target="10" data-suffix="+">0</span>
                </div>
                <div class="text-[10px] sm:text-[11px] font-bold text-gray-500 mt-1 leading-tight">Tahun Pengalaman</div>
              </div>
            </div>

          </div>

          <!-- Preview Model Kiri & Kanan Khusus Mobile / Tablet (< lg) -->
          <div class="mt-7 grid grid-cols-2 gap-3 max-w-md mx-auto lg:hidden">
            <div class="relative h-44 sm:h-52 rounded-2xl bg-gradient-to-br from-red-50 to-white border border-gray-200/80 overflow-hidden flex items-end justify-center pt-3 shadow-sm">
              <div class="absolute bottom-2 h-24 w-24 sm:h-28 sm:w-28 rounded-full bg-gradient-to-br from-[#f87171] via-[#ef4444]/85 to-[#b91c1c]"></div>
              <img
                src="{{ asset('storage/site-assets/hero-model-left.webp') }}"
                alt="Model Kaos Merah PT ZIPZAP GARMENT"
                class="relative z-10 h-40 sm:h-48 w-auto object-contain object-bottom"
                loading="lazy"
              />
              <span class="absolute top-2 left-2 z-20 rounded-full bg-white/95 border border-gray-200 px-2 py-0.5 text-[10px] font-bold text-[#111827] shadow-xs">
                <i class="fa-solid fa-check text-emerald-500 mr-1"></i>Kaos Custom
              </span>
            </div>

            <div class="relative h-44 sm:h-52 rounded-2xl bg-gradient-to-br from-neutral-900 via-[#1c0709] to-[#b91c1c] overflow-hidden flex items-end justify-center pt-3 shadow-sm">
              <img
                src="{{ asset('storage/site-assets/hero-model-right.webp') }}"
                alt="Konsultan Polo Shirt Hitam PT ZIPZAP GARMENT"
                class="relative z-10 h-40 sm:h-48 w-auto object-contain object-bottom"
                loading="lazy"
              />
              <span class="absolute top-2 right-2 z-20 rounded-full bg-white/95 px-2 py-0.5 text-[10px] font-extrabold text-[#b91c1c] shadow-xs">
                Custom Pilihan Warna
              </span>
            </div>
          </div>

          <!-- Garis Putus-putus Pembatas + Marquee Logo Klien Kecil di Bawah Cards -->
          <div class="mt-7 pt-5 border-t border-dashed border-gray-300 w-full max-w-2xl mx-auto">
            <div class="relative w-full overflow-hidden">
              <!-- Gradient Fade Kiri & Kanan agar halus di latar putih -->
              <div class="pointer-events-none absolute inset-y-0 left-0 w-10 sm:w-14 bg-gradient-to-r from-white via-white/80 to-transparent z-10"></div>
              <div class="pointer-events-none absolute inset-y-0 right-0 w-10 sm:w-14 bg-gradient-to-l from-white via-white/80 to-transparent z-10"></div>

              <div class="animate-marquee-infinite flex items-center py-1 select-none">
                <!-- Set 1 Logo Klien -->
                <div class="flex items-center gap-8 sm:gap-10 shrink-0 pr-8 sm:pr-10">
                  @foreach($heroClientLogos as $client)
                    @php
                      $logoUrl = Str::startsWith($client->logo, ['http://', 'https://'])
                          ? $client->logo
                          : asset('storage/' . $client->logo);
                    @endphp
                    <img
                      src="{{ $logoUrl }}"
                      alt="{{ $client->name ?? 'Klien Zipzap Garment' }}"
                      class="h-5 sm:h-6 w-auto max-w-[105px] object-contain shrink-0 grayscale opacity-80 hover:grayscale-0 hover:opacity-100 transition-all duration-300"
                      loading="lazy"
                    />
                  @endforeach
                </div>

                <!-- Set 2 Duplikasi untuk Infinite Loop -->
                <div class="flex items-center gap-8 sm:gap-10 shrink-0 pr-8 sm:pr-10" aria-hidden="true">
                  @foreach($heroClientLogos as $client)
                    @php
                      $logoUrl = Str::startsWith($client->logo, ['http://', 'https://'])
                          ? $client->logo
                          : asset('storage/' . $client->logo);
                    @endphp
                    <img
                      src="{{ $logoUrl }}"
                      alt="{{ $client->name ?? 'Klien Zipzap Garment' }}"
                      class="h-5 sm:h-6 w-auto max-w-[105px] object-contain shrink-0 grayscale opacity-80 hover:grayscale-0 hover:opacity-100 transition-all duration-300"
                      loading="lazy"
                    />
                  @endforeach
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Sisi Kanan: Foto Model Polo Hitam + Card Miring Hitam-Merah + Floating Cards -->
        <div class="relative hidden lg:col-span-3 lg:flex items-end justify-center min-h-[430px]">
          <div class="relative flex items-end justify-center w-full max-w-[300px] h-[410px]">
            <!-- Card Miring Hitam-Merah di Belakang Model -->
            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 h-[250px] w-[250px] xl:h-[270px] xl:w-[270px] -rotate-6 rounded-[28px] bg-gradient-to-br from-[#262626] via-[#1c0709] to-[#b91c1c] shadow-2xl"></div>

            <!-- Floating Card Kiri: Ikon Gulungan Kain Merah -->
            <div class="absolute top-14 left-0 z-20 flex h-14 w-14 items-center justify-center rounded-2xl border border-gray-100 bg-white shadow-[0_12px_28px_rgba(17,24,39,0.12)]">
              <i class="fa-solid fa-scroll text-xl text-[#b91c1c]"></i>
            </div>

            <!-- Floating Card Kanan: Custom Pilihan Warna -->
            <div class="absolute bottom-16 -right-2 z-20 flex items-center gap-2.5 rounded-2xl border border-gray-100 bg-white px-3.5 py-2.5 shadow-[0_12px_28px_rgba(17,24,39,0.12)]">
              <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-red-50 text-[#b91c1c]">
                <i class="fa-solid fa-palette text-sm"></i>
              </span>
              <div class="text-left leading-tight">
                <span class="block text-sm font-extrabold text-[#0a0a0a]">Custom</span>
                <span class="block text-[10px] font-semibold text-gray-500">Pilihan Warna</span>
              </div>
            </div>

            <!-- Foto Cutout Model Kanan -->
            <img
              src="{{ asset('storage/site-assets/hero-model-right.webp') }}"
              alt="Konsultan Polo Shirt Hitam PT ZIPZAP GARMENT"
              class="relative z-10 h-[395px] w-auto object-contain object-bottom drop-shadow-[0_16px_26px_rgba(0,0,0,0.22)]"
              fetchpriority="high"
              decoding="async"
            />
          </div>
        </div>

      </div>
    </div>
  </section>
