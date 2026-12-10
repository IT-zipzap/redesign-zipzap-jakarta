  <!-- ==================== REUSABLE: KONSULTASI & MOCKUP DESAIN GRATIS ==================== -->
  <section class="py-14 lg:py-20 bg-slate-50 border-t border-gray-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div id="konsultasi" class="relative rounded-3xl overflow-hidden section-brand-blend text-white p-5 sm:p-7 lg:p-8 shadow-2xl border border-white/15" style="background: linear-gradient(135deg, #c8102e 0%, #b91c1c 55%, #7f1d1d 100%);">
        <div class="pointer-events-none absolute inset-0 opacity-15" style="background-image: radial-gradient(rgba(255,255,255,0.45) 1px, transparent 1px); background-size: 20px 20px;"></div>
        <div class="pointer-events-none absolute -top-24 -right-24 w-72 h-72 rounded-full bg-brand-red/35 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-[#5C0609]/60 blur-3xl"></div>
        <div class="pointer-events-none absolute top-1/2 left-1/3 -translate-y-1/2 w-64 h-64 rounded-full bg-brand-red/25 blur-3xl"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">

          <!-- Kolom Kiri: Informasi & Keunggulan Konsultasi -->
          <div class="lg:col-span-5 text-center lg:text-left">
            <span class="eyebrow-std eyebrow-std--light mb-3">
              <span class="dot"></span>
              Konsultasi &amp; Mockup Desain Gratis
            </span>
            <h2 class="text-xl sm:text-2xl lg:text-[28px] font-extrabold leading-tight tracking-tight">
              {{ $settings['consultation_title'] ?? 'Wujudkan Kebutuhan Konveksi Perusahaan Anda Bersama ZIPZAP' }}
            </h2>
            <div class="h2-underline h2-underline--light h2-underline-left"></div>
            <p class="mt-2.5 text-xs sm:text-sm text-red-100/95 leading-relaxed text-justify hyphens-auto">
              {{ $settings['consultation_desc'] ?? 'Konsultasikan kebutuhan seragam dan apparel perusahaan Anda bersama tim ZIPZAP. Dapatkan rekomendasi bahan, estimasi biaya, dan solusi produksi yang sesuai dengan kebutuhan bisnis Anda.' }}
            </p>

            <div class="hidden sm:block mt-4 space-y-2 text-left max-w-md mx-auto lg:mx-0">
              <div class="flex items-center gap-3 rounded-xl bg-white/10 backdrop-blur-xs border border-white/15 px-3.5 py-2 text-xs sm:text-sm text-red-50">
                <span class="w-6 h-6 rounded-lg bg-white text-brand-red flex items-center justify-center shrink-0 shadow-xs">
                  <i class="fa-solid fa-pen-ruler text-[11px]"></i>
                </span>
                <span><strong class="text-white">Gratis Mockup Desain</strong> sebelum masuk produksi</span>
              </div>
              <div class="flex items-center gap-3 rounded-xl bg-white/10 backdrop-blur-xs border border-white/15 px-3.5 py-2 text-xs sm:text-sm text-red-50">
                <span class="w-6 h-6 rounded-lg bg-white text-brand-red flex items-center justify-center shrink-0 shadow-xs">
                  <i class="fa-solid fa-swatchbook text-[11px]"></i>
                </span>
                <span><strong class="text-white">Penawaran Resmi &amp; Sampel Bahan</strong> korporat</span>
              </div>
              <div class="flex items-center gap-3 rounded-xl bg-white/10 backdrop-blur-xs border border-white/15 px-3.5 py-2 text-xs sm:text-sm text-red-50">
                <span class="w-6 h-6 rounded-lg bg-white text-brand-red flex items-center justify-center shrink-0 shadow-xs">
                  <i class="fa-brands fa-whatsapp text-xs"></i>
                </span>
                <span><strong class="text-white">Respon Cepat Konsultan</strong> langsung via WhatsApp</span>
              </div>
            </div>
          </div>

          <!-- Kolom Kanan: Form Pengisian Konsultasi & Mockup Desain Gratis -->
          <div class="lg:col-span-7">
            @include('frontend.sections.consultation-form')
          </div>

        </div>
      </div>
    </div>
  </section>
