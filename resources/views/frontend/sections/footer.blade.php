@php
    $settings = $settings ?? [];
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    if (empty($waNumber)) {
        $waNumber = '6281911377827';
    }
@endphp

<!-- ==================== STANDAR FOOTER RESMI PT ZIPZAP GARMENT ==================== -->
<footer id="hubungi-kami" class="bg-neutral-950 text-gray-300 pt-12 sm:pt-16 pb-8 border-t border-gray-900 relative z-20">
  <div class="w-full max-w-[1536px] mx-auto px-4 sm:px-8 lg:px-12 xl:px-14">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 sm:gap-10 pb-10 sm:pb-12 border-b border-gray-800">
      
      <!-- Kolom 1: Brand Info -->
      <div class="sm:col-span-2 lg:col-span-4">
        <a href="/" class="inline-flex items-center gap-3 group">
          <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center shrink-0 shadow-red-soft group-hover:scale-105 transition-transform">
            <svg class="w-6 h-6 text-white" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="20" cy="20" r="16" stroke="white" stroke-width="3" stroke-dasharray="82 14" stroke-linecap="round"/>
              <path d="M13 13.5H27L14.5 26.5H27.5" stroke="white" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div class="leading-none">
            <span class="block text-xl font-extrabold tracking-tight text-white italic">ZIPZAP</span>
            <span class="block text-[9px] font-bold tracking-[0.28em] text-brand-red uppercase mt-0.5">GARMENT</span>
          </div>
        </a>
        <p class="mt-4 text-sm text-gray-400 leading-relaxed">
          <strong class="text-gray-200">PT ZIPZAP GARMENT</strong> adalah perusahaan manufaktur dan konveksi spesialis kaos, kaos polo, seragam kerja, serta merchandise perusahaan terpercaya selama lebih dari 18 tahun.
        </p>
        <div class="mt-5 flex items-center gap-3">
          <a href="https://www.instagram.com/zipzap.cloth/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-11 h-11 rounded-xl bg-gray-900 hover:bg-brand-red text-white flex items-center justify-center transition-colors">
            <i class="fa-brands fa-instagram"></i>
          </a>
          <a href="https://www.tiktok.com/@zipzapcloth" target="_blank" rel="noopener noreferrer" aria-label="TikTok" class="w-11 h-11 rounded-xl bg-gray-900 hover:bg-brand-red text-white flex items-center justify-center transition-colors">
            <i class="fa-brands fa-tiktok"></i>
          </a>
          <a href="https://www.youtube.com/@zipzapcloth" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="w-11 h-11 rounded-xl bg-gray-900 hover:bg-brand-red text-white flex items-center justify-center transition-colors">
            <i class="fa-brands fa-youtube"></i>
          </a>
        </div>
      </div>

      <!-- Kolom 2: Tautan Cepat / Navigasi -->
      <div class="lg:col-span-2">
        <h4 class="text-sm font-extrabold text-white uppercase tracking-wider mb-4">Navigasi</h4>
        <ul class="space-y-2.5 text-sm">
          <li><a href="/" class="hover:text-brand-red transition-colors">Beranda</a></li>
          <li><a href="/about" class="hover:text-brand-red transition-colors">Tentang Kami</a></li>
          <li><a href="/kaos" class="hover:text-brand-red transition-colors">Katalog Kaos</a></li>
          <li><a href="/polo-shirt" class="hover:text-brand-red transition-colors">Katalog Polo</a></li>
          <li><a href="/kemeja" class="hover:text-brand-red transition-colors">Katalog Kemeja</a></li>
          <li><a href="/blog" class="hover:text-brand-red transition-colors">Blog</a></li>
          <li><a href="/career" class="hover:text-brand-red transition-colors">Karir</a></li>
        </ul>
      </div>

      <!-- Kolom 3: Produk Unggulan -->
      <div class="lg:col-span-3">
        <h4 class="text-sm font-extrabold text-white uppercase tracking-wider mb-4">Produk Konveksi</h4>
        <ul class="space-y-2.5 text-sm">
          <li><a href="/polo-shirt" class="hover:text-brand-red transition-colors">Polo Shirt Lacoste CVC/Pique</a></li>
          <li><a href="/kaos" class="hover:text-brand-red transition-colors">Kaos Cotton Combed 24s &amp; 30s</a></li>
          <li><a href="/kaos" class="hover:text-brand-red transition-colors">Seragam Gathering &amp; Outing</a></li>
          <li><a href="/kaos" class="hover:text-brand-red transition-colors">Kaos Merchandise &amp; Sablon</a></li>
          <li><a href="/kemeja" class="hover:text-brand-red transition-colors">Kemeja Seragam PDH / PDL</a></li>
        </ul>
      </div>

      <!-- Kolom 4: Informasi Kontak & Workshop -->
      <div class="lg:col-span-3">
        <h4 class="text-sm font-extrabold text-white uppercase tracking-wider mb-4">Kontak &amp; Workshop</h4>
        <ul class="space-y-3 text-sm text-gray-400">
          <li class="flex items-start gap-3">
            <i class="fa-solid fa-location-dot text-brand-red mt-1 shrink-0"></i>
            <span>Kawasan Industri &amp; Garment Blok C No. 18, Jakarta Timur, Indonesia</span>
          </li>
          <li class="flex items-center gap-3">
            <i class="fa-brands fa-whatsapp text-brand-red text-base shrink-0"></i>
            <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">+{{ $waNumber }} (CS Korporat)</a>
          </li>
          <li class="flex items-center gap-3">
            <i class="fa-solid fa-envelope text-brand-red shrink-0"></i>
            <a href="mailto:{{ $settings['email'] ?? 'marketing@zipzapgarment.id' }}" class="hover:text-white transition-colors">{{ $settings['email'] ?? 'marketing@zipzapgarment.id' }}</a>
          </li>
          <li class="flex items-start gap-3">
            <i class="fa-solid fa-clock text-brand-red mt-1 shrink-0"></i>
            <span>Senin &ndash; Sabtu: 08.00 &ndash; 17.00 WIB</span>
          </li>
        </ul>
      </div>

    </div>

    <!-- Bottom Copyright -->
    <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
      <p>&copy; {{ date('Y') }} <strong class="text-gray-300">PT ZIPZAP GARMENT</strong>. Hak Cipta Dilindungi Undang-Undang.</p>
      <p>Konveksi Kaos &amp; Polo Terpercaya untuk Korporasi Indonesia.</p>
    </div>
  </div>
</footer>
