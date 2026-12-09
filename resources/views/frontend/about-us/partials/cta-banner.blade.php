  <!-- ==================== 7. CORPORATE CTA BANNER & CLEAN FOOTER ==================== -->
  <section class="py-12 lg:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="relative rounded-3xl bg-gradient-to-br from-[#9E0D13] via-[#610509] to-[#2E0204] p-8 sm:p-12 lg:p-14 text-white shadow-2xl border border-white/15 overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-8">
        <!-- Dekorasi Geometris -->
        <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-brand-red/30 pointer-events-none"></div>
        <div class="absolute left-1/3 -bottom-20 w-56 h-56 rounded-full bg-[#5C0609]/60 pointer-events-none"></div>

        <div class="relative z-10 text-center lg:text-left max-w-2xl">
          <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/15 border border-white/20 text-white text-xs font-extrabold tracking-widest uppercase mb-3.5">
            <span class="w-1.5 h-1.5 rounded-full bg-white"></span> SIAP BERKOLABORASI
          </span>
          <h2 class="text-3xl sm:text-4xl font-extrabold leading-tight">
            Siap Produksi Bersama Kami?
          </h2>
          <div class="w-24 h-1.5 bg-gradient-to-r from-white/80 via-white/40 to-transparent rounded-full mx-auto lg:mx-0 mt-4"></div>
          <p class="mt-3 text-sm sm:text-base text-red-100 leading-relaxed text-justify hyphens-auto">
            Punya kebutuhan produksi kaos custom dan polo shirt untuk perusahaan, instansi, atau brand Anda? Konsultasikan kebutuhan Anda bersama tim ZIPZAP.
          </p>
        </div>

        <div class="relative z-10 shrink-0">
          <a href="https://wa.me/{{ $waNumber ?? '6281111111031' }}?text={{ urlencode('Halo Zipzap, saya ingin konsultasi kebutuhan seragam korporat.') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-3 bg-white text-brand-red hover:bg-gray-50 font-extrabold text-sm sm:text-base px-7 py-4 rounded-2xl shadow-xl transition-all transform hover:-translate-y-0.5 cursor-pointer">
            <i class="fa-brands fa-whatsapp text-xl"></i>
            <span>Konsultasikan Kebutuhan Seragam Anda</span>
          </a>
        </div>
      </div>
    </div>
  </section>
