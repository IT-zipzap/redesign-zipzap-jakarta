  <!-- ==================== 2. HERO SECTION TENTANG KAMI (WHITE CLEAN + SPLIT WORKSHOP & TEAM CARD) ==================== -->
  @php
      $aboutHeroClients = (isset($clients) && count($clients) > 0) ? collect($clients) : collect([
          (object)['name' => 'Wijaya Karya', 'logo' => 'clients/pYfl021FliFZ9GVT1xFQ9kIsl0xZgFOCwiIRkQFC.webp'],
          (object)['name' => 'Adaro', 'logo' => 'clients/Zl6nRhF00o4rsDtREFp8NjWBWCeDwQCcCj3vMnFm.webp'],
          (object)['name' => 'Waskita', 'logo' => 'clients/vEyum4dvRtxD9vjVG64L51nRMzVdnlpylAGGQmh2.webp'],
          (object)['name' => 'Garuda Indonesia', 'logo' => 'clients/GrmCtZgaTGdhmIG5SCS70uJS2VNJIaFXt8g7JuVg.webp'],
          (object)['name' => 'BCA', 'logo' => 'clients/kia1fzKWskcKaWCOIaB7vwxQ05fIgoIgpVtvrb58.webp'],
          (object)['name' => 'BRI', 'logo' => 'clients/ZxPhhzjRDWJP60GCaWud1M4s25DGPVX2Dx8x3SX8.webp'],
          (object)['name' => 'Dompet Dhuafa', 'logo' => 'clients/1jL6tWKdGTvZLbvypenUW3dlOatbiWIF0rzGzcN0.webp'],
          (object)['name' => 'Shopee', 'logo' => 'clients/ZC79MBWCgghkSpJo1pShnyvFt5OgogMBCxssl4ab.webp'],
      ]);
  @endphp

  <section id="profil-hero" class="hero-standard relative w-full bg-white pt-24 pb-10 sm:pt-28 sm:pb-14 lg:min-h-[88vh] lg:flex lg:items-center overflow-hidden">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <!-- Main Grid (Kiri Teks & Statistik, Kanan Split Photo Workshop & Tim) -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-10 items-center">

        <!-- Kolom Kiri -->
        <div class="lg:col-span-6 text-left pt-4">
          <span class="inline-flex items-center gap-2 rounded-full border border-red-200/80 bg-brand-lightRed px-4 py-1.5 text-xs font-extrabold uppercase tracking-[0.16em] text-brand-red shadow-xs mb-4">
            <span class="h-1.5 w-1.5 rounded-full bg-brand-red"></span>
            TENTANG KAMI
          </span>

          <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-[1.12] tracking-tight text-[#111827]">
            Produsen Kaos Custom Profesional <span class="text-brand-red">untuk Kebutuhan Bisnis Anda</span>
          </h1>

          <p class="mt-4 text-sm sm:text-[15px] text-gray-600 leading-relaxed max-w-xl text-justify hyphens-auto">
            ZIPZAP merupakan produsen kaos custom dan polo shirt custom yang menghadirkan produk berkualitas untuk kebutuhan perusahaan, komunitas, dan brand dengan dukungan pengalaman serta fasilitas produksi profesional.
          </p>

          <!-- 3 Kartu Statistik (Sama seperti Hero Beranda) -->
          <div id="about-stats-bar" class="mt-6 sm:mt-7 grid grid-cols-3 gap-2 sm:gap-3 w-full max-w-2xl">
            <!-- Stat 1: 3.000+ Mitra Perusahaan -->
            <div class="bg-white/95 backdrop-blur-md rounded-xl px-2 py-2.5 sm:px-3.5 sm:py-2.5 shadow-lg border border-gray-200/80 border-b-[3px] border-b-brand-red flex flex-col sm:flex-row items-center text-center sm:text-left gap-1.5 sm:gap-2.5 transition-transform hover:-translate-y-0.5 min-h-[60px]">
              <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-brand-lightRed text-brand-red flex items-center justify-center shrink-0">
                <i class="fa-solid fa-building text-xs text-brand-red"></i>
              </div>
              <div class="min-w-0 flex-1">
                <div class="text-xs sm:text-base lg:text-lg font-extrabold text-brand-dark leading-none tracking-tight whitespace-nowrap">
                  <span class="about-counter" data-target="3000" data-suffix="+">0</span>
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
                  <span class="about-counter" data-target="300000" data-suffix="+">0</span>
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
                  <span class="about-counter" data-target="10" data-suffix="+">0</span>
                </div>
                <div class="text-[10px] sm:text-[11px] font-bold text-gray-500 mt-1 leading-tight">Tahun Pengalaman</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Kolom Kanan: Frame Split Foto Workshop & Tim + Floating Badges -->
        <div class="lg:col-span-6 relative px-2 sm:px-5 lg:px-3">
          <div class="relative mx-auto max-w-[580px]">
            <!-- Layer Aksen Merah Miring di Belakang Frame -->
            <div class="pointer-events-none absolute -inset-2 sm:-inset-2.5 -rotate-2 rounded-[26px] bg-brand-red shadow-red-soft"></div>

            <!-- Frame Foto Utama Split 2 Kolom -->
            <div class="relative z-10 grid grid-cols-2 rounded-[22px] border-2 border-[#111827] bg-white overflow-hidden shadow-xl h-[270px] sm:h-[330px] lg:h-[350px]">
              <div class="relative h-full overflow-hidden border-r border-white/20">
                <img
                  src="{{ asset('assets/images/tentang-kami/about-hero-workshop.webp') }}"
                  alt="Workshop Jahit & Produksi PT ZIPZAP GARMENT"
                  class="w-full h-full object-cover object-center"
                  fetchpriority="high"
                  decoding="async"
                />
              </div>
              <div class="relative h-full overflow-hidden">
                <img
                  src="{{ asset('assets/images/tentang-kami/about-hero-team.webp') }}"
                  alt="Tim Profesional PT ZIPZAP GARMENT"
                  class="w-full h-full object-cover object-center"
                  fetchpriority="high"
                  decoding="async"
                />
              </div>
            </div>

            <!-- Floating Card Kiri Bawah: Ikon Swatch Bahan -->
            <div class="absolute -bottom-3 -left-2 sm:-left-5 z-20 flex h-12 w-12 items-center justify-center rounded-xl border border-gray-200 bg-white shadow-[0_10px_25px_rgba(17,24,39,0.14)]">
              <svg class="h-6 w-6 text-brand-red" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M5 4L7 2.5L9 4L11 2.5L13 4L15 2.5L17 4L19 2.5V19.5L17 21L15 19.5L13 21L11 19.5L9 21L7 19.5L5 21V4Z" fill="#EB1B21" fill-opacity="0.16" stroke="#EB1B21" stroke-width="1.6" stroke-linejoin="round"/>
              </svg>
            </div>

            <!-- Floating Badge Kanan Atas: Kualitas Terbaik -->
            <div class="hidden sm:flex absolute top-14 -right-3 lg:-right-5 z-20 items-center gap-2 rounded-xl border border-gray-100 bg-white px-3.5 py-2 shadow-[0_12px_28px_rgba(17,24,39,0.14)]">
              <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#111827] text-white shrink-0">
                <i class="fa-solid fa-check text-[10px]"></i>
              </span>
              <span class="text-[11px] font-extrabold text-[#111827] leading-tight">
                Kualitas<br>Terbaik
              </span>
            </div>

            <!-- Floating Badge Kanan Bawah: Standar Presisi -->
            <div class="hidden sm:flex absolute -bottom-4 right-4 sm:-right-2 z-20 items-center gap-2 rounded-xl border border-gray-100 bg-white px-3.5 py-2 shadow-[0_12px_28px_rgba(17,24,39,0.14)]">
              <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#111827] text-white shrink-0">
                <i class="fa-solid fa-check text-[10px]"></i>
              </span>
              <span class="text-[11px] font-extrabold text-[#111827] leading-tight">
                Standar<br>Presisi
              </span>
            </div>

            <!-- Mobile Badges Strip (< sm) agar Info Keunggulan Tetap Tampil Rapi di HP -->
            <div class="mt-5 flex sm:hidden flex-wrap items-center justify-center gap-2">
              <span class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-3 py-1.5 text-[11px] font-bold text-[#111827] shadow-xs">
                <span class="flex h-4 w-4 items-center justify-center rounded-full bg-[#111827] text-white"><i class="fa-solid fa-check text-[8px]"></i></span>
                Kualitas Terbaik
              </span>
              <span class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-3 py-1.5 text-[11px] font-bold text-[#111827] shadow-xs">
                <span class="flex h-4 w-4 items-center justify-center rounded-full bg-brand-red text-white"><i class="fa-solid fa-check text-[8px]"></i></span>
                Standar Presisi
              </span>
            </div>
          </div>
        </div>

      </div>

      <!-- Barisan Logo Klien Grayscale di Bawah Hero -->
      <div class="mt-10 sm:mt-12 pt-6 border-t border-gray-100">
        <div class="marquee-wrapper marquee-mask relative overflow-hidden">
          <div class="animate-marquee-left flex items-center gap-12 sm:gap-16 select-none">
            <div class="flex items-center gap-12 sm:gap-16 shrink-0">
              @foreach($aboutHeroClients as $client)
                @php
                  $logoUrl = Str::startsWith($client->logo, ['http://', 'https://'])
                      ? $client->logo
                      : asset('assets/images/' . $client->logo);
                @endphp
                <img
                  src="{{ $logoUrl }}"
                  alt="{{ $client->name ?? 'Klien Zipzap Garment' }}"
                  class="h-6 sm:h-7 w-auto max-w-[120px] object-contain shrink-0 grayscale opacity-75 hover:grayscale-0 hover:opacity-100 transition-all duration-300"
                  loading="lazy"
                />
              @endforeach
            </div>
            <div class="flex items-center gap-12 sm:gap-16 shrink-0" aria-hidden="true">
              @foreach($aboutHeroClients as $client)
                @php
                  $logoUrl = Str::startsWith($client->logo, ['http://', 'https://'])
                      ? $client->logo
                      : asset('assets/images/' . $client->logo);
                @endphp
                <img
                  src="{{ $logoUrl }}"
                  alt="{{ $client->name ?? 'Klien Zipzap Garment' }}"
                  class="h-6 sm:h-7 w-auto max-w-[120px] object-contain shrink-0 grayscale opacity-75 hover:grayscale-0 hover:opacity-100 transition-all duration-300"
                  loading="lazy"
                />
              @endforeach
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
