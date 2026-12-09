    <!-- ========================================================
         SECTION 6: PAKET ESTIMASI HARGA (MERAH LOGO & MAROON BLEND)
         Sesuai section pada Produk Polo Shirt
         ======================================================== -->
    <section id="pricelist-kaos" class="py-12 lg:py-16 bg-gradient-to-br from-[#9E0D13] via-[#610509] to-[#2E0204] text-white relative overflow-hidden border-t border-[#8F0D11]/40">
        <!-- Ambient Red & Maroon Glow -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-brand-red/25 rounded-full blur-[130px] pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-[#5C0609]/60 blur-3xl pointer-events-none"></div>
        <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-brand-red/20 blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-8 lg:mb-10">
                <span class="inline-block px-3.5 py-1 rounded-full bg-white/10 border border-white/20 text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3">
                    PAKET ESTIMASI
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">
                    Harga Produksi <span class="text-brand-red">Kaos Custom</span>
                </h2>
                <div class="mt-4 h-1 w-20 bg-brand-red mx-auto rounded-full"></div>
                <p class="mt-4 text-sm sm:text-base text-gray-300 leading-relaxed max-w-2xl mx-auto">
                    Dapatkan solusi produksi kaos custom dengan pilihan paket yang dapat disesuaikan berdasarkan kebutuhan, spesifikasi bahan, desain, dan jumlah pesanan.
                </p>
            </div>

            <!-- 3 Kartu Paket Harga Berdampingan (Horizontal Swipe on Mobile) -->
            <div id="kaos-pricing-grid" class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-4 pb-4 -mx-4 px-4 lg:mx-0 lg:px-0 lg:pt-0 lg:pb-0 lg:grid lg:grid-cols-3 lg:gap-8 lg:overflow-visible items-stretch max-w-6xl lg:mx-auto [&>*]:snap-center">
                
                <!-- Paket 1: Paket Sersan -->
                <div class="bg-[#3B0508]/90 backdrop-blur-md rounded-3xl p-8 border border-white/15 shadow-xl flex flex-col justify-between hover:border-white/30 transition-all">
                    <div>
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Kaos Promosi</div>
                        <div class="flex items-baseline gap-1 mb-6">
                            <span class="text-3xl sm:text-4xl font-extrabold text-white">Rp 59.000</span>
                            <span class="text-xs text-gray-400">/ pcs</span>
                        </div>
                        <p class="text-xs text-gray-400 mb-6 text-justify hyphens-auto">Bahan PE Soft 30s, 24s. Ideal untuk kebutuhan promosi &amp; event massal.</p>
                        
                        <div class="space-y-3.5 text-xs text-gray-300 border-t border-white/10 pt-6">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Bahan Polyester</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Sablon DTF</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>1 Titik Sablon</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Gratis Desain</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Gratis Packing</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="mt-8 block w-full py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-center text-xs tracking-wider uppercase transition-all">
                        Konsultasi Sekarang
                    </a>
                </div>

                <!-- Paket 2: Paket Komandan (KARTU MERAH POPULER / BEST SELLER MENONJOL) -->
                <div class="bg-gradient-to-br from-[#FF3B41] via-brand-red to-brand-darkRed rounded-3xl p-8 text-white relative transform lg:-translate-y-4 border-2 border-red-400/70 flex flex-col justify-between shadow-[0_25px_60px_-15px_rgba(235,27,33,0.55)]">
                    <!-- Subtle Highlight Overlay -->
                    <div class="absolute inset-0 rounded-3xl bg-gradient-to-t from-black/25 via-transparent to-white/10 pointer-events-none"></div>

                    <!-- Badge Populer -->
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 whitespace-nowrap bg-white text-brand-red border-2 border-brand-red text-[11px] font-extrabold uppercase tracking-widest px-4 py-1 rounded-full shadow-lg z-10">
                        BEST SELLER / POPULER
                    </div>

                    <div class="relative z-10">
                        <div class="text-xs font-extrabold text-red-100 uppercase tracking-widest mb-2 mt-1">Kaos Event</div>
                        <div class="flex items-baseline gap-1 mb-6">
                            <span class="text-3xl sm:text-4xl font-extrabold text-white">Rp 79.000</span>
                            <span class="text-xs text-red-100/80">/ pcs</span>
                        </div>
                        <p class="text-xs text-red-50/90 mb-6 font-medium text-justify hyphens-auto">Bahan Cotton Combed 30s, 24s, 20s, 16s. Pilihan favorit untuk event perusahaan &amp; gathering.</p>
                        
                        <div class="space-y-3.5 text-xs text-white border-t border-white/25 pt-6">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-white text-sm"></i>
                                <span class="font-bold">Bahan Cotton Combed</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-white text-sm"></i>
                                <span class="font-bold">Sablon DTF</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-white text-sm"></i>
                                <span>2 Titik Sablon</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-white text-sm"></i>
                                <span>Gratis Desain</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-white text-sm"></i>
                                <span class="font-extrabold text-white">Gratis Packing</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="relative z-10 mt-8 block w-full py-4 rounded-xl bg-white hover:bg-red-50 text-brand-red font-extrabold text-center text-xs tracking-wider uppercase shadow-xl transition-all transform hover:-translate-y-0.5">
                        Konsultasi Sekarang
                    </a>
                </div>

                <!-- Paket 3: Paket Jenderal -->
                <div class="bg-[#3B0508]/90 backdrop-blur-md rounded-3xl p-8 border border-white/15 shadow-xl flex flex-col justify-between hover:border-white/30 transition-all">
                    <div>
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Kaos Merchandise</div>
                        <div class="flex items-baseline gap-1 mb-6">
                            <span class="text-3xl sm:text-4xl font-extrabold text-white">Rp 89.000</span>
                            <span class="text-xs text-gray-400">/ pcs</span>
                        </div>
                        <p class="text-xs text-gray-400 mb-6 text-justify hyphens-auto">Bahan Cotton Bamboo 30s, 24s. Cocok untuk merchandise premium dan branding.</p>
                        
                        <div class="space-y-3.5 text-xs text-gray-300 border-t border-white/10 pt-6">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Bahan Cotton Bamboo</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Sablon Rubber</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>2 Titik Sablon</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Gratis Desain</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Gratis Packing</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="mt-8 block w-full py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-center text-xs tracking-wider uppercase transition-all">
                        Konsultasi Sekarang
                    </a>
                </div>

            </div>
        </div>
    </section>
    <style>
        @media (max-width: 1023px) {
            #kaos-pricing-grid > div {
                width: 85vw !important;
                max-width: 340px !important;
                flex-shrink: 0 !important;
                padding: 1.25rem !important;
            }
            #kaos-pricing-grid > div p {
                font-size: 0.75rem !important;
                line-height: 1.4 !important;
                margin-bottom: 0.75rem !important;
            }
            #kaos-pricing-grid > div ul {
                font-size: 0.75rem !important;
                margin-bottom: 1rem !important;
            }
            #kaos-pricing-grid > div a {
                padding: 0.65rem 1rem !important;
                font-size: 0.75rem !important;
            }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const grid = document.getElementById('kaos-pricing-grid');
            if (grid && window.innerWidth < 1024 && grid.children[1]) {
                const card = grid.children[1];
                grid.scrollLeft = card.offsetLeft - (grid.clientWidth - card.clientWidth) / 2;
            }
        });
    </script>
