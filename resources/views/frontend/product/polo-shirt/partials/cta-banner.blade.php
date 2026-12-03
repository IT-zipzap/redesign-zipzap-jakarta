    <!-- ========================================================
         SECTION 9: BANNER CTA MERAH KORPORAT
         Sesuai visual referensi: Background Merah Gradien + Foto Stack Polo Rapi
         ======================================================== -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
        <div class="bg-gradient-to-br from-[#9E0D13] via-[#610509] to-[#2E0204] rounded-3xl shadow-2xl border border-white/15 p-8 sm:p-12 lg:p-14 text-white relative overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-8">
            <!-- Ambient Pattern Glow -->
            <div class="absolute -right-20 -top-20 w-80 h-80 bg-brand-red/30 rounded-full blur-2xl pointer-events-none"></div>
            <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-[#5C0609]/60 rounded-full blur-2xl pointer-events-none"></div>

            <div class="max-w-2xl text-left relative z-10">
                <span class="inline-block px-3 py-1 rounded-full bg-white/20 text-white text-xs font-extrabold uppercase tracking-wider mb-3">
                    KONSULTASI PRODUKSI KAOS POLO CUSTOM
                </span>
                <h3 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight mb-4">
                    Siap Produksi Kaos Polo Custom Bersama ZIPZAP?
                </h3>
                <p class="text-sm sm:text-base text-white/90 leading-relaxed mb-6 font-normal text-justify hyphens-auto">
                    Wujudkan kaos polo custom untuk kebutuhan perusahaan dan bisnis Anda. Konsultasikan pilihan model, bahan, desain, serta estimasi biaya bersama tim ZIPZAP.
                </p>
                <div class="flex flex-wrap items-center gap-3.5">
                    <a href="{{ $waUrl }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="inline-flex items-center gap-2.5 px-7 py-4 rounded-full bg-white text-brand-red hover:bg-gray-100 font-extrabold text-sm shadow-xl transition-all transform hover:-translate-y-0.5">
                        <i class="fa-brands fa-whatsapp text-green-600 text-lg"></i>
                        <span>Hubungi Kami via WhatsApp</span>
                    </a>
                    <a href="{{ $waUrl }}&text={{ urlencode('Halo PT ZIPZAP GARMENT, saya ingin meminta sampel polo shirt gratis.') }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="inline-flex items-center gap-2 px-6 py-4 rounded-full bg-white/10 hover:bg-white/20 text-white font-bold text-sm border border-white/25 transition-all">
                        <span>Dapatkan Sampel Gratis</span>
                    </a>
                </div>
            </div>

            <!-- Foto Tumpukan Polo Shirt Rapi Sesuai Gambar Referensi -->
            <div class="relative z-10 w-full lg:w-2/5 flex justify-center lg:justify-end">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl border-4 border-white/20 max-w-sm">
                    <img src="/storage/site-assets/folded-polo-stack.jpg" 
                         onerror="this.onerror=null;this.src='{{ asset('storage/site-assets/folded-polo-stack.jpg') }}';"
                         alt="Tumpukan Polo Shirt Berkualitas PT ZIPZAP GARMENT" 
                         class="w-full h-auto object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-3 left-3 right-3 text-center">
                        <span class="text-xs font-bold text-white drop-shadow-md">Kapasitas Produksi Besar &amp; Tepat Waktu</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
