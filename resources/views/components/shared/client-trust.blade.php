@php
    $variant = $variant ?? 'home';
    $clientList = (isset($clients) && count($clients) > 0) ? $clients : [
        (object)['name' => 'Wijaya Karya', 'logo' => 'clients/pYfl021FliFZ9GVT1xFQ9kIsl0xZgFOCwiIRkQFC.webp'],
        (object)['name' => 'Waskita', 'logo' => 'clients/vEyum4dvRtxD9vjVG64L51nRMzVdnlpylAGGQmh2.webp'],
        (object)['name' => 'Adaro', 'logo' => 'clients/Zl6nRhF00o4rsDtREFp8NjWBWCeDwQCcCj3vMnFm.webp'],
        (object)['name' => 'Garuda Indonesia', 'logo' => 'clients/GrmCtZgaTGdhmIG5SCS70uJS2VNJIaFXt8g7JuVg.webp'],
        (object)['name' => 'BCA', 'logo' => 'clients/kia1fzKWskcKaWCOIaB7vwxQ05fIgoIgpVtvrb58.webp'],
        (object)['name' => 'BRI', 'logo' => 'clients/ZxPhhzjRDWJP60GCaWud1M4s25DGPVX2Dx8x3SX8.webp'],
        (object)['name' => 'Dompet Dhuafa', 'logo' => 'clients/1jL6tWKdGTvZLbvypenUW3dlOatbiWIF0rzGzcN0.webp'],
        (object)['name' => 'Shopee', 'logo' => 'clients/ZC79MBWCgghkSpJo1pShnyvFt5OgogMBCxssl4ab.webp'],
    ];
@endphp

@if ($variant === 'about')
  <!-- ==================== CLIENT TRUST INFINITE MARQUEE ==================== -->
  <section class="bg-[#FFF5F5]/60 py-10 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Judul dengan Garis Horizontal Tipis -->
      <div class="flex items-center justify-center gap-4 mb-6">
        <span class="h-px w-12 sm:w-24 bg-gray-200"></span>
        <p class="text-[11px] sm:text-xs font-extrabold tracking-[0.2em] text-gray-800 uppercase text-center">
          Dipercaya oleh Berbagai Perusahaan dan Brand
        </p>
        <span class="h-px w-12 sm:w-24 bg-gray-200"></span>
      </div>

      <!-- Container Bar Membulat -->
      <div class="bg-white border border-gray-200/80 rounded-2xl px-4 sm:px-6 py-4 flex items-center shadow-xs">
        
        <!-- Area Marquee Logo Klien dari Storage (Bergerak Geser ke Kiri Seamless, Full Color) -->
        <div class="marquee-wrapper marquee-mask relative flex-1 overflow-hidden">
          <div class="animate-marquee-left items-center gap-12 sm:gap-14">

            <!-- Set 1 Logo Klien (Full Color) -->
            <div class="flex items-center gap-12 sm:gap-14 shrink-0">
              @foreach($clientList as $client)
                <img alt="" loading="lazy" 
                  src="{{ Str::startsWith($client->logo, ['http://', 'https://']) ? $client->logo : asset('assets/images/' . $client->logo) }}" 
                  alt="{{ $client->name }}" 
                  class="h-8 sm:h-9 w-auto max-w-[140px] object-contain shrink-0 hover:scale-105 transition-transform duration-300 cursor-pointer" 
                  loading="lazy"
                >
              @endforeach
            </div>

            <!-- Set 2 Duplikat Logo Klien untuk Infinite Loop (Full Color) -->
            <div class="flex items-center gap-12 sm:gap-14 shrink-0" aria-hidden="true">
              @foreach($clientList as $client)
                <img alt="" loading="lazy" 
                  src="{{ Str::startsWith($client->logo, ['http://', 'https://']) ? $client->logo : asset('assets/images/' . $client->logo) }}" 
                  alt="{{ $client->name }}" 
                  class="h-8 sm:h-9 w-auto max-w-[140px] object-contain shrink-0 hover:scale-105 transition-transform duration-300 cursor-pointer" 
                  loading="lazy"
                >
              @endforeach
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>
@else
  <!-- ==================== CLIENT TRUST & SOCIAL BAR (INFINITE MARQUEE) ==================== -->
  <section class="bg-white py-8 border-b border-gray-200/80 shadow-xs relative z-20">
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-center gap-4 mb-5">
        <span class="h-px w-12 sm:w-24 bg-gray-300"></span>
        <p class="text-[11px] sm:text-xs font-extrabold tracking-[0.16em] text-gray-800 uppercase text-center">
          SEBAGIAN KLIEN YANG TELAH KAMI LAYANI
        </p>
        <span class="h-px w-12 sm:w-24 bg-gray-300"></span>
      </div>

      <div class="flex items-center justify-between gap-5 bg-gray-50/90 border border-gray-100 rounded-2xl px-4 sm:px-6 py-3.5 overflow-hidden">
        
        <!-- Area Infinite Marquee Logo Klien dengan Efek Fade Gradient Kiri-Kanan -->
        <div class="relative flex-1 w-full overflow-hidden">
          <!-- Gradient Fade Kiri -->
          <div class="pointer-events-none absolute inset-y-0 left-0 w-12 sm:w-20 bg-gradient-to-r from-gray-50/95 via-gray-50/70 to-transparent z-10"></div>
          <!-- Gradient Fade Kanan -->
          <div class="pointer-events-none absolute inset-y-0 right-0 w-12 sm:w-20 bg-gradient-to-l from-gray-50/95 via-gray-50/70 to-transparent z-10"></div>

          <!-- Track Animasi Marquee (Bergerak Mulus ke Kiri + Pause saat Hover) -->
          <div class="animate-marquee-infinite flex items-center py-1 select-none">

            {{-- Set 1: Logo Klien Asli dari Storage Folder Clients --}}
            <div class="flex items-center gap-10 sm:gap-14 shrink-0 pr-10 sm:pr-14">
              @foreach($clientList as $client)
                <img alt="" loading="lazy" 
                  src="{{ Str::startsWith($client->logo, ['http://', 'https://']) ? $client->logo : asset('assets/images/' . $client->logo) }}" 
                  alt="{{ $client->name }}" 
                  class="h-7 sm:h-8 w-auto max-w-[130px] object-contain shrink-0 hover:scale-105 transition-all duration-300 cursor-pointer" 
                  loading="lazy"
                >
              @endforeach
            </div>

            {{-- Set 2: Duplikasi Persis untuk Seamless Infinite Loop --}}
            <div class="flex items-center gap-10 sm:gap-14 shrink-0 pr-10 sm:pr-14" aria-hidden="true">
              @foreach($clientList as $client)
                <img alt="" loading="lazy" 
                  src="{{ Str::startsWith($client->logo, ['http://', 'https://']) ? $client->logo : asset('assets/images/' . $client->logo) }}" 
                  alt="{{ $client->name }}" 
                  class="h-7 sm:h-8 w-auto max-w-[130px] object-contain shrink-0 hover:scale-105 transition-all duration-300 cursor-pointer" 
                  loading="lazy"
                >
              @endforeach
            </div>
          </div>
        </div>
    </div>
  </section>
@endif
