<!-- ==================== STANDAR FOOTER RESMI PT ZIPZAP GARMENT ==================== -->
<footer id="hubungi-kami" class="bg-[#121212] text-gray-300 pt-10 pb-6 md:pt-14 md:pb-8 border-t border-neutral-900 relative z-20">
  <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-10 pb-8 md:pb-12 border-b border-neutral-800">

      <!-- Kolom 1: Brand Info -->
      <div class="md:col-span-4">
        <a href="/" class="inline-flex items-center group">
          <img width="1674" height="428" src="{{ asset('assets/images/logos/logo-navbar-440.webp') }}"
               alt="ZIPZAP Clothing Manufacture"
               class="h-10 sm:h-11 w-auto object-contain brightness-0 invert group-hover:opacity-90 transition-opacity"
               loading="lazy">
        </a>
        <p class="mt-4 text-sm text-gray-400 leading-relaxed max-w-sm">
          Vendor produksi seragam polo shirt skala besar untuk perusahaan dan instansi. Kualitas konsisten, tepat waktu, dan proses yang transparan.
        </p>
      </div>

      <!-- Kolom 2: Menu -->
      <div class="md:col-span-2">
        <h4 class="text-sm font-bold text-white mb-4">Menu</h4>
        <ul class="space-y-2 text-sm text-gray-400">
          <li><a href="{{ url('/') }}" class="hover:text-white transition-colors">Beranda</a></li>
          <li><a href="{{ url('/tentang-kami') }}" class="hover:text-white transition-colors">Tentang Kami</a></li>
          <li><a href="{{ url('/produksi-kaos-custom') }}" class="hover:text-white transition-colors">Produk Kaos</a></li>
          <li><a href="{{ url('/produksi-kaos-polo') }}" class="hover:text-white transition-colors">Produk Polo</a></li>
          <li><a href="{{ route('katalog.index') }}" class="hover:text-white transition-colors">Katalog</a></li>
          <li><a href="{{ route('pages.cara-pemesanan') }}" class="hover:text-white transition-colors">Cara Pemesanan</a></li>
          <li><a href="{{ route('pages.panduan-ukuran') }}" class="hover:text-white transition-colors">Panduan Ukuran</a></li>
          <li><a href="{{ route('pages.faq') }}" class="hover:text-white transition-colors">FAQ</a></li>
          <li><a href="{{ route('blog.index') }}" class="hover:text-white transition-colors">Blog</a></li>
          <li><a href="{{ route('career.index') }}" class="hover:text-white transition-colors">Karir</a></li>
          <li><a href="{{ route('pages.kontak') }}" class="hover:text-white transition-colors">Kontak</a></li>
        </ul>
      </div>

      <!-- Kolom 3: Hubungi Kami -->
      <div class="md:col-span-3">
        <h4 class="text-sm font-bold text-white mb-4">Hubungi Kami</h4>
        <ul class="space-y-2.5 text-sm text-gray-400">
          @if(request()->routeIs('career.*'))
            <li>
              Email: <a href="mailto:hrdzipzapcorporation@gmail.com" class="hover:text-white transition-colors">hrdzipzapcorporation@gmail.com</a>
            </li>
            <li>
              WA: <a href="https://wa.me/6289510530979" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">+62 895-1053-0979</a>
            </li>
          @else
            <li>
              Email: <a href="mailto:business@zipzap.co.id" class="hover:text-white transition-colors">business@zipzap.co.id</a>
            </li>
            <li>
              Phone: <a href="tel:+628562785299" class="hover:text-white transition-colors">+62 856-2785-299</a>
            </li>
          @endif
          <li>Jam Kerja: Sen-Jum, 08:30 - 16:30</li>
          <li>Jam Kerja: Sabtu, 08:30 - 14:00</li>
        </ul>
      </div>

      <!-- Kolom 4: Lokasi Kantor -->
      <div class="md:col-span-3">
        <h4 class="text-sm font-bold text-white mb-4">Lokasi Kantor</h4>
        <div class="space-y-4 text-sm text-gray-400">
          <div>
            <p class="text-xs font-bold text-white uppercase tracking-wide mb-1">ZIPZAP REPRESENTATIVE OFFICE</p>
            <p class="leading-relaxed">
              Jl. Bintaro Tengah, RT.3/RW.8, Bintaro, Kec. Pesanggrahan, Jakarta Selatan, DKI Jakarta, 12330
            </p>
          </div>
          <div>
            <p class="text-xs font-bold text-white uppercase tracking-wide mb-1">ZIPZAP PRODUCTION CENTER</p>
            <p class="leading-relaxed">
              Jl. Menayu Lor No.112, Plurugan, Tirtonirmolo, Kec. Kasihan, Bantul, Daerah Istimewa Yogyakarta 55181
            </p>
          </div>
        </div>
      </div>

    </div>

    <!-- Bottom Copyright -->
    <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-400">
      <p>&copy; {{ date('Y') }} Zipzap Garment. All rights reserved.</p>
      <div class="flex items-center gap-3">
        <a href="/privacy-policy" class="hover:text-white transition-colors">Kebijakan Privasi</a>
        <span class="text-gray-600">|</span>
        <a href="/terms-of-service" class="hover:text-white transition-colors">Syarat &amp; Ketentuan</a>
      </div>
    </div>
  </div>
</footer>

<!-- ==================== FLOATING WHATSAPP (DESKTOP & MOBILE) ==================== -->
@php
  $waNumberFloat = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
  if (str_starts_with($waNumberFloat, '0')) {
      $waNumberFloat = '62' . substr($waNumberFloat, 1);
  }
  if (empty($waNumberFloat)) {
      $waNumberFloat = '6281911377827';
  }
  $waFloatUrl = 'https://wa.me/' . $waNumberFloat . '?text=' . urlencode('Halo ZIPZAP, saya ingin konsultasi dan mendapatkan penawaran.');
@endphp
<a href="{{ $waFloatUrl }}"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat WhatsApp ZIPZAP"
   class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 inline-flex items-center gap-2.5 sm:gap-3 group">
  <span class="rounded-xl sm:rounded-2xl bg-white px-3.5 py-2 sm:px-4 sm:py-2.5 text-xs sm:text-sm text-gray-700 shadow-lg border border-gray-200/80 group-hover:shadow-xl transition-all">
    Chat sekarang! <strong class="font-extrabold text-gray-900">Dapatkan Diskon 10%</strong>
  </span>
  <span style="background-color: #25D366;" class="w-12 h-12 sm:w-14 sm:h-14 rounded-full text-white flex items-center justify-center shadow-lg group-hover:scale-105 transition-all shrink-0">
    <svg class="w-7 h-7 sm:w-8 sm:h-8 fill-current" viewBox="0 0 32 32" aria-hidden="true">
      <path d="M16 3C8.82 3 3 8.82 3 16c0 2.41.66 4.66 1.81 6.59L3 29l6.58-1.73A12.93 12.93 0 0 0 16 29c7.18 0 13-5.82 13-13S23.18 3 16 3zm0 23.6c-2.06 0-3.98-.59-5.6-1.6l-.4-.24-3.9 1.02 1.04-3.8-.26-.41A10.56 10.56 0 0 1 5.4 16C5.4 10.15 10.15 5.4 16 5.4S26.6 10.15 26.6 16 21.85 26.6 16 26.6zm5.82-7.92c-.32-.16-1.88-.93-2.17-1.03-.29-.11-.5-.16-.71.16-.21.32-.82 1.03-1.01 1.24-.19.21-.37.24-.69.08-.32-.16-1.34-.49-2.56-1.58-.95-.84-1.58-1.88-1.77-2.2-.18-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.19.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.71-1.72-.98-2.36-.26-.62-.52-.54-.71-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.09-1.12 2.66s1.15 3.09 1.31 3.3c.16.21 2.26 3.45 5.47 4.84.76.33 1.36.53 1.82.67.77.24 1.46.21 2.01.13.61-.09 1.88-.77 2.14-1.51.27-.74.27-1.38.19-1.51-.08-.13-.29-.21-.61-.37z"/>
    </svg>
  </span>
</a>
