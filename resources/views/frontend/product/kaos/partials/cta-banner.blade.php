    <!-- ========================================================
         SECTION 8: BANNER CTA MERAH KORPORAT (BG-RED-600)
         ======================================================== -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
        <div class="bg-gradient-to-br from-[#9E0D13] via-[#610509] to-[#2E0204] rounded-3xl shadow-2xl border border-white/15 p-8 sm:p-12 lg:p-14 text-white relative overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-8">
            <!-- Ambient Pattern Glow -->
            <div class="absolute -right-20 -top-20 w-80 h-80 bg-brand-red/30 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-[#5C0609]/60 rounded-full blur-2xl pointer-events-none"></div>

            <div class="max-w-2xl text-left relative z-10">
                <span class="inline-block px-3 py-1 rounded-full bg-white/20 text-white text-xs font-extrabold uppercase tracking-wider mb-3">
                    KONSULTASI GRATIS SEKARANG
                </span>
                <h3 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight mb-4">
                    Siap Produksi Kaos Custom untuk Kebutuhan Anda?
                </h3>
                <p class="text-sm sm:text-base text-white/90 leading-relaxed mb-6 font-normal text-justify hyphens-auto">
                    Bikin kaos custom berkualitas untuk perusahaan, event, dan brand dengan kapasitas produksi besar dan hasil presisi. Konsultasikan desain &amp; dapatkan penawaran harga terbaik hari ini.
                </p>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2.5 px-7 py-4 rounded-xl bg-white text-brand-red hover:bg-gray-100 font-extrabold text-sm shadow-xl transition-all transform hover:-translate-y-0.5">
                    <i class="fa-brands fa-whatsapp text-green-600 text-lg"></i>
                    <span>Hubungi WhatsApp Kami &rarr;</span>
                </a>
            </div>

            <!-- Foto Tumpukan Kaos Rapi di Kanan -->
            <div class="relative z-10 w-full lg:w-2/5 flex justify-center lg:justify-end">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl border-4 border-white/20 max-w-sm">
                    <img src="{{ asset('storage/site-assets/hero-garment-racks-bg.jpg') }}" alt="Tumpukan Kaos Berkualitas" class="w-full h-auto object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-3 left-3 right-3 text-center">
                        <span class="text-xs font-bold text-white drop-shadow-md">Kapasitas Produksi Besar &amp; Tepat Waktu</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
