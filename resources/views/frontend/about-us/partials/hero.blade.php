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

  <section id="profil-hero" class="relative w-full bg-white pt-20 sm:pt-28 pb-8 sm:pb-12 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

      <!-- Breadcrumb -->
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs sm:text-sm font-medium text-gray-500 mb-5 sm:mb-9">
        <a href="/" class="hover:text-brand-dark transition-colors">Beranda</a>
        <span class="text-gray-400">/</span>
        <span class="text-brand-red font-semibold">Tentang Kami</span>
      </nav>

      <!-- Main Grid (Kiri Teks & Statistik, Kanan Split Photo Workshop & Tim) -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-10 items-center">

        <!-- Kolom Kiri -->
        <div class="lg:col-span-6 text-left">
          <span class="inline-block rounded-full bg-brand-red px-4 py-1 text-[11px] font-extrabold uppercase tracking-[0.14em] text-white mb-4 shadow-xs">
            TENTANG KAMI
          </span>

          <h1 class="text-3xl sm:text-4xl lg:text-[2.7rem] xl:text-[3rem] font-extrabold leading-[1.15] tracking-tight text-[#111827]">
            Mengenal Lebih Dekat<br>
            <span class="text-brand-red">Zipzap Clothing Manufacture</span>
          </h1>

          <p class="mt-4 text-sm sm:text-[15px] text-gray-600 leading-relaxed max-w-xl text-justify hyphens-auto">
            Sejak didirikan, kami berkomitmen menjadi mitra terpercaya dalam memproduksi pakaian dan seragam berkualitas tinggi. Dengan memadukan tenaga ahli, teknologi modern, dan standar kualitas ketat, kami siap mewujudkan setiap kebutuhan identitas brand dan instansi Anda di seluruh Indonesia.
          </p>

          <!-- 2 Kartu Statistik Aksentuasi Merah -->
          <div id="about-stats-bar" class="mt-6 sm:mt-7 grid grid-cols-2 gap-3 sm:gap-5 max-w-full sm:max-w-[430px]">
            <!-- Card 1: 18+ Tahun Pengalaman -->
            <div class="relative pt-1 pr-1.5 pb-1.5 group">
              <div class="absolute inset-0 top-2 left-1.5 rounded-2xl bg-brand-red transition-transform duration-300 group-hover:translate-x-0.5 group-hover:translate-y-0.5"></div>
              <div class="relative bg-white rounded-2xl border-[1.5px] border-[#111827] px-4 py-4 text-center shadow-xs">
                <span class="pointer-events-none absolute -top-1.5 right-3 h-2.5 w-11 rounded-full bg-[#111827]"></span>
                <div class="text-2xl sm:text-[1.75rem] font-extrabold text-brand-red leading-none tracking-tight">
                  <span class="about-counter" data-target="18" data-suffix="+">0</span>
                </div>
                <div class="text-xs font-semibold text-gray-700 mt-1.5">Tahun Pengalaman</div>
              </div>
            </div>

            <!-- Card 2: 2.9M+ Garment Diproduksi -->
            <div class="relative pt-1 pr-1.5 pb-1.5 group">
              <div class="absolute inset-0 top-2 left-1.5 rounded-2xl bg-brand-red transition-transform duration-300 group-hover:translate-x-0.5 group-hover:translate-y-0.5"></div>
              <div class="relative bg-white rounded-2xl border-[1.5px] border-[#111827] px-4 py-4 text-center shadow-xs">
                <span class="pointer-events-none absolute -top-1.5 right-3 h-2.5 w-11 rounded-full bg-[#111827]"></span>
                <div class="text-2xl sm:text-[1.75rem] font-extrabold text-brand-red leading-none tracking-tight">
                  <span class="about-counter" data-target="2.9" data-decimals="1" data-suffix="M+">0</span>
                </div>
                <div class="text-xs font-semibold text-gray-700 mt-1.5">Garment Diproduksi</div>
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
                  src="{{ asset('storage/site-assets/about-hero-workshop.jpg') }}"
                  alt="Workshop Jahit & Produksi PT ZIPZAP GARMENT"
                  class="w-full h-full object-cover object-center"
                  fetchpriority="high"
                  decoding="async"
                />
              </div>
              <div class="relative h-full overflow-hidden">
                <img
                  src="{{ asset('storage/site-assets/about-hero-team.jpg') }}"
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
                      : asset('storage/' . $client->logo);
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
                      : asset('storage/' . $client->logo);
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
