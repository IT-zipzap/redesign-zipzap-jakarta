@php
    $waNumber = $waNumber ?? preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    if (empty($waNumber)) {
        $waNumber = '6281911377827';
    }
@endphp

  <!-- ==================== REUSABLE: SIAP BERKOLABORASI BERSAMA KAMI? ==================== -->
  <section class="bg-white pb-16 lg:pb-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-r from-brand-red via-brand-red to-brand-darkRed shadow-red-glow">
        <div class="grid items-center lg:grid-cols-2">
          <div class="relative z-10 p-6 sm:p-8 lg:p-8">
            <span class="eyebrow-std eyebrow-std--light">
              <span class="dot"></span> SIAP BERKOLABORASI
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold mt-3 tracking-tight text-white">
              Siap Berkolaborasi Bersama Kami?
            </h2>
            <div class="h2-underline h2-underline--light h2-underline-left"></div>
            <p class="mt-2.5 max-w-lg text-sm leading-relaxed text-red-50">
              Wujudkan kebutuhan seragam kaos dan polo shirt custom perusahaan Anda bersama Zipzap Garment.
            </p>
            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Zipzap, saya ingin konsultasi kebutuhan seragam kaos & polo shirt.') }}"
               target="_blank" rel="noopener noreferrer"
               class="mt-5 inline-flex items-center justify-center gap-2 rounded-full bg-white px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-brand-red shadow-sm transition-colors hover:bg-red-50">
              <i class="fa-brands fa-whatsapp text-base"></i>
              Konsultasi Sekarang
            </a>
          </div>

          <div class="relative flex h-full items-end justify-end overflow-hidden pt-4 lg:pt-0">
            <img src="{{ asset('storage/gambar_per_menu/panduan-ukuran/faqcta.png') }}"
                alt="Ilustrasi konsultasi seragam ZIPZAP"
                class="relative z-10 h-48 w-auto object-contain object-bottom sm:h-56 lg:h-64"
                loading="lazy" decoding="async">
          </div>
        </div>
      </div>
    </div>
  </section>
