<!-- ==================== STANDAR FOOTER RESMI PT ZIPZAP GARMENT ==================== -->
<footer id="hubungi-kami" class="bg-[#121212] text-gray-300 pt-10 pb-6 md:pt-14 md:pb-8 border-t border-neutral-900 relative z-20">
  <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-10 pb-8 md:pb-12 border-b border-neutral-800">

      <!-- Kolom 1: Brand Info -->
      <div class="md:col-span-4">
        <a href="/" class="inline-flex items-center gap-3 group">
          <div class="w-10 h-10 rounded-full bg-brand-red flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
            <svg class="w-6 h-6 text-white" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="20" cy="20" r="16" stroke="white" stroke-width="3" stroke-dasharray="82 14" stroke-linecap="round"/>
              <path d="M13 13.5H27L14.5 26.5H27.5" stroke="white" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div class="leading-none">
            <span class="block text-2xl font-extrabold tracking-tight text-brand-red">ZIPZAP</span>
            <span class="block text-[11px] font-medium text-brand-red/90 tracking-wide mt-0.5">clothing manufacture</span>
          </div>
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
          <li>
            Email: <a href="mailto:business@zipzap.co.id" class="hover:text-white transition-colors">business@zipzap.co.id</a>
          </li>
          <li>
            Phone: <a href="tel:+628562785299" class="hover:text-white transition-colors">+62 856-2785-299</a>
          </li>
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
