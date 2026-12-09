    <!-- ========================================================
         SECTION 7: HARGA PRODUKSI POLO SHIRT (MERAH LOGO & MAROON BLEND)
         Sesuai visual referensi: Paket Standar, Paket Populer (Paling Banyak Dipesan), Paket Eksklusif
         ======================================================== -->
    <section id="pricelist" class="py-12 lg:py-16 bg-gradient-to-br from-[#9E0D13] via-[#610509] to-[#2E0204] text-white relative overflow-hidden border-t border-[#8F0D11]/40">
        <!-- Ambient Red & Maroon Glow -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-brand-red/25 rounded-full blur-[130px] pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-[#5C0609]/60 blur-3xl pointer-events-none"></div>
        <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-brand-red/20 blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-8 lg:mb-10">
                <span class="inline-block px-3.5 py-1 rounded-full bg-white/10 border border-white/20 text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3">
                    PAKET ESTIMASI
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                    Harga Produksi <span class="text-brand-red">Kaos Polo Custom</span>
                </h2>
                <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
            </div>

            <!-- 3 Kartu Paket Harga Berdampingan (Horizontal Swipe on Mobile) -->
            <div id="polo-pricing-grid" class="flex overflow-x-auto snap-x snap-mandatory gap-4 pt-4 pb-4 -mx-4 px-4 lg:mx-0 lg:px-0 lg:pt-0 lg:pb-0 lg:grid lg:grid-cols-3 lg:gap-8 lg:overflow-visible items-stretch max-w-6xl lg:mx-auto [&>*]:snap-center">
                
                <!-- Paket 1: Paket Standar -->
                <div class="bg-[#3B0508]/90 backdrop-blur-md rounded-3xl p-8 border border-white/15 shadow-xl flex flex-col justify-between hover:border-white/30 transition-all">
                    <div>
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Paket Standar</div>
                        <div class="flex items-baseline gap-1 mb-3">
                            <span class="text-3xl sm:text-4xl font-extrabold text-white">Rp 79.000</span>
                            <span class="text-xs text-gray-400">/ pcs</span>
                        </div>
                        <p class="text-xs text-gray-400 mb-6 font-medium text-justify hyphens-auto">Untuk event &amp; promosi</p>
                        
                        <div class="space-y-3.5 text-xs text-gray-300 border-t border-white/10 pt-6">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Bahan Lacoste PE / Pique Standar</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Bordir Komputer 1 Titik Dada</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Kancing Standar Senada Warna Kain</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Free Packing Plastik Rapi</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Minimal Order 36 pcs</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ $waUrl }}&text={{ urlencode('Halo PT ZIPZAP GARMENT, saya ingin konsultasi Paket Standar Polo Shirt Rp 79.000.') }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="mt-8 block w-full py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-center text-xs tracking-wider uppercase transition-all">
                        Konsultasi Paket Standar
                    </a>
                </div>

                <!-- Paket 2: Paket Populer (BEST SELLER MERAH MENONJOL) -->
                <div class="bg-gradient-to-br from-[#FF3B41] via-brand-red to-brand-darkRed rounded-3xl p-8 text-white relative transform lg:-translate-y-4 border-2 border-red-400/70 flex flex-col justify-between shadow-[0_25px_60px_-15px_rgba(235,27,33,0.65)]">
                    <!-- Subtle Highlight Overlay -->
                    <div class="absolute inset-0 rounded-3xl bg-gradient-to-t from-black/25 via-transparent to-white/10 pointer-events-none"></div>

                    <!-- Badge Populer -->
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 whitespace-nowrap bg-white text-brand-red border border-red-200 text-[11px] font-extrabold uppercase tracking-widest px-4 py-1 rounded-full shadow-xl z-10">
                        Paling Banyak Dipesan
                    </div>

                    <div class="relative z-10">
                        <div class="text-xs font-extrabold text-red-100 uppercase tracking-widest mb-2 mt-1">Paket Populer</div>
                        <div class="flex items-baseline gap-1 mb-3">
                            <span class="text-3xl sm:text-4xl font-extrabold text-white">Rp 115.000</span>
                            <span class="text-xs text-red-100/80">/ pcs</span>
                        </div>
                        <p class="text-xs text-red-50/90 mb-6 font-medium text-justify hyphens-auto">Lacoste premium, kancing custom, bordir 2 titik</p>
                        
                        <div class="space-y-3.5 text-xs text-white border-t border-white/25 pt-6">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-white text-sm"></i>
                                <span class="font-bold">Bahan Lacoste CVC 24s Premium Adem</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-white text-sm"></i>
                                <span class="font-bold">Bordir Komputer HD 2 Titik Presisi</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-white text-sm"></i>
                                <span>Custom Kancing Engraved / List Kerah</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-white text-sm"></i>
                                <span>Free Digital Proofing &amp; Sample Kain</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-white text-sm"></i>
                                <span class="font-extrabold text-white">Garansi Tepat Waktu 100%</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ $waUrl }}&text={{ urlencode('Halo PT ZIPZAP GARMENT, saya ingin memesan Paket Populer Polo Shirt Rp 115.000.') }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="relative z-10 mt-8 block w-full py-4 rounded-xl bg-white hover:bg-red-50 text-brand-red font-extrabold text-center text-xs tracking-wider uppercase shadow-xl transition-all transform hover:-translate-y-0.5">
                        Pilih Paket Ini
                    </a>
                </div>

                <!-- Paket 3: Paket Eksklusif -->
                <div class="bg-[#3B0508]/90 backdrop-blur-md rounded-3xl p-8 border border-white/15 shadow-xl flex flex-col justify-between hover:border-white/30 transition-all">
                    <div>
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Paket Eksklusif</div>
                        <div class="flex items-baseline gap-1 mb-3">
                            <span class="text-3xl sm:text-4xl font-extrabold text-white">Rp 135.000</span>
                            <span class="text-xs text-gray-400">/ pcs</span>
                        </div>
                        <p class="text-xs text-gray-400 mb-6 font-medium text-justify hyphens-auto">Untuk kebutuhan brand &amp; korporat eksekutif</p>
                        
                        <div class="space-y-3.5 text-xs text-gray-300 border-t border-white/10 pt-6">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Bahan Lacoste Cotton Pique Super Soft</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Bordir 3D Komputer Timbul / Metallic Thread</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Custom Woven Label &amp; Hangtag Eksklusif</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Packaging Box Satuan Premium</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Garansi Kepuasan &amp; Kualitas Total</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ $waUrl }}&text={{ urlencode('Halo PT ZIPZAP GARMENT, saya ingin konsultasi Paket Eksklusif Polo Shirt Rp 135.000.') }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="mt-8 block w-full py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-center text-xs tracking-wider uppercase transition-all">
                        Konsultasi Paket Eksklusif
                    </a>
                </div>

            </div>
        </div>
    </section>
    <style>
        @media (max-width: 1023px) {
            #polo-pricing-grid > div {
                width: 85vw !important;
                max-width: 340px !important;
                flex-shrink: 0 !important;
                padding: 1.25rem !important;
            }
            #polo-pricing-grid > div p {
                font-size: 0.75rem !important;
                line-height: 1.4 !important;
                margin-bottom: 0.75rem !important;
            }
            #polo-pricing-grid > div ul {
                font-size: 0.75rem !important;
                margin-bottom: 1rem !important;
            }
            #polo-pricing-grid > div a {
                padding: 0.65rem 1rem !important;
                font-size: 0.75rem !important;
            }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const grid = document.getElementById('polo-pricing-grid');
            if (grid && window.innerWidth < 1024 && grid.children[1]) {
                const card = grid.children[1];
                grid.scrollLeft = card.offsetLeft - (grid.clientWidth - card.clientWidth) / 2;
            }
        });
    </script>
