@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    if (empty($waNumber)) {
        $waNumber = '6281911377827';
    }
    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode('Halo PT ZIPZAP GARMENT, saya ingin konsultasi gratis seputar kebutuhan konveksi.');
@endphp

  <!-- ==================== REUSABLE: KONSULTASI GRATIS ==================== -->
  <section class="bg-white pb-16 lg:pb-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-brand-red via-brand-red to-brand-darkRed shadow-red-glow">
        <div class="grid items-center lg:grid-cols-2">
          <div class="relative z-10 p-6 sm:p-10 lg:p-12">
            <span class="eyebrow-std eyebrow-std--light mb-4">
              <span class="dot"></span> Konsultasi Gratis
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold mt-4 tracking-tight text-white">
              Butuh Jawaban Lebih Detail?
            </h2>
            <div class="h2-underline h2-underline--light h2-underline-left"></div>
            <p class="mt-2.5 max-w-lg text-sm leading-relaxed text-red-50">
              Konsultasikan langsung kebutuhan seragam Anda dengan tim ZIPZAP. Gratis, cepat, dan tanpa komitmen.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
              <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center justify-center gap-2 rounded-full bg-white px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-brand-red shadow-sm transition-colors hover:bg-red-50">
                <i class="fa-brands fa-whatsapp text-base"></i>
                Konsultasi via WhatsApp
              </a>
              <a href="{{ route('pages.kontak') }}"
                class="inline-flex items-center justify-center gap-2 rounded-full border border-white/50 bg-white/10 px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-white transition-colors hover:bg-white/20">
                Hubungi Kami
              </a>
            </div>
          </div>

          <div class="relative flex h-full items-end justify-end overflow-hidden pt-4 lg:pt-0">
            <img width="1774" height="887" src="{{ asset('assets/images/panduan-ukuran/konsultasi-panduan-ukuran-zipzap.webp') }}"
              alt="Koleksi polo shirt custom ZIPZAP"
              class="relative z-10 h-56 w-auto object-contain object-bottom sm:h-64 lg:h-72"
              loading="lazy" decoding="async">
          </div>
        </div>
      </div>
    </div>
  </section>
