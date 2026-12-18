@php
    $steps = [
        ['num' => '01', 'icon' => 'fa-comments', 'title' => 'Konsultasi', 'desc' => 'Diskusikan kebutuhan model, bahan, jumlah, serta estimasi waktu dan harga bersama tim ZIPZAP.', 'output' => 'Rekomendasi & Penawaran', 'highlight' => false],
        ['num' => '02', 'icon' => 'fa-file-circle-check', 'title' => 'Pembayaran dan Approval', 'desc' => 'Pembayaran DP dan persetujuan mockup/sampel desain sebelum produksi massal dimulai.', 'output' => 'Desain & DP Disetujui', 'highlight' => false],
        ['num' => '03', 'icon' => 'fa-gears', 'title' => 'Produksi dan QC', 'desc' => 'Proses produksi terstandar dengan pemeriksaan Quality Control berlapis di setiap tahap.', 'output' => 'Lolos Standar QC', 'highlight' => false],
        ['num' => '04', 'icon' => 'fa-money-check-dollar', 'title' => 'Pelunasan', 'desc' => 'Konfirmasi hasil produksi yang telah lolos QC dan pelunasan sisa pembayaran.', 'output' => 'Pembayaran Lunas', 'highlight' => false],
        ['num' => '05', 'icon' => 'fa-truck-fast', 'title' => 'Pengiriman', 'desc' => 'Pengemasan rapi dan pengiriman aman tepat waktu ke seluruh Indonesia.', 'output' => 'Pesanan Diterima', 'highlight' => true],
    ];
@endphp
    <!-- ========================================================
         SECTION: ALUR PRODUKSI TERSTRUKTUR (SHARED)
         ======================================================== -->
    <section class="py-14 lg:py-20 bg-gradient-to-b from-[#FFF5F5]/65 via-white to-[#FFF5F5]/65 relative overflow-hidden border-t border-gray-100">
        <!-- Dekorasi Background Halus -->
        <div class="pointer-events-none absolute inset-0 opacity-45" style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 24px 24px;"></div>
        <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[560px] h-[220px] bg-red-500/10 blur-3xl rounded-full"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-10 lg:mb-14">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-lightRed border border-red-200/80 text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3.5 shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
                    ALUR PRODUKSI TERSTRUKTUR
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight leading-tight">
                    @if(!empty($flowHeading))
                        {{ $flowHeading }}
                    @else
                        Alur Produksi Terstruktur, <br><span class="text-brand-red">Hasil Lebih Terjamin</span>
                    @endif
                </h2>
                <div class="mt-4 h-1.5 w-24 bg-gradient-to-r from-transparent via-brand-red to-transparent mx-auto rounded-full"></div>
                @if(!empty($flowDescription))
                    <p class="mt-4 text-sm sm:text-base text-gray-600 leading-relaxed max-w-2xl mx-auto">{{ $flowDescription }}</p>
                @endif
            </div>

            <!-- 5 Langkah Alur Produksi Terhubung -->
            <div class="relative">
                <!-- Garis Penghubung Gradien Desktop -->
                <div class="hidden lg:block absolute top-[46px] left-[10%] right-[10%] h-0.5 bg-gradient-to-r from-red-200 via-brand-red/50 to-brand-red z-0"></div>

                <style>
                    @media (max-width: 639px) {
                        #production-flow-grid > div {
                            min-width: 82vw !important;
                            max-width: 320px !important;
                            flex-shrink: 0 !important;
                        }
                    }
                </style>
                <div id="production-flow-grid" class="flex overflow-x-auto snap-x snap-mandatory gap-4 pb-4 -mx-4 px-4 sm:mx-0 sm:px-0 sm:pb-0 sm:grid sm:grid-cols-2 lg:grid-cols-5 sm:gap-6 sm:overflow-visible relative z-10 [&>*]:snap-center">
                    @foreach($steps as $step)
                        <div class="group relative rounded-3xl overflow-hidden flex flex-col justify-between transition-all duration-300 hover:-translate-y-1.5 {{ $step['highlight'] ? 'bg-gradient-to-br from-brand-red via-brand-darkRed to-neutral-950 text-white border border-red-400/40 shadow-red-glow' : 'bg-white text-gray-900 border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200' }}">
                            <!-- Bar Aksen Atas -->
                            <div class="h-1.5 w-full {{ $step['highlight'] ? 'bg-gradient-to-r from-white/70 via-red-200 to-transparent' : 'bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed' }}"></div>

                            <!-- Watermark Angka di Pojok Kanan Atas -->
                            <span class="pointer-events-none absolute top-4 right-4 text-5xl font-black select-none leading-none transition-colors {{ $step['highlight'] ? 'text-white/15' : 'text-slate-100 group-hover:text-red-100/80' }}">
                                {{ $step['num'] }}
                            </span>

                            <div class="relative p-5 sm:p-6 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-lg shadow-sm group-hover:scale-110 transition-transform {{ $step['highlight'] ? 'bg-white text-brand-red shadow-lg' : 'bg-gradient-to-br from-brand-red to-brand-darkRed text-white shadow-red-soft' }}">
                                            <i class="fa-solid {{ $step['icon'] }}"></i>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider {{ $step['highlight'] ? 'bg-white/15 text-white border border-white/20' : 'bg-brand-lightRed text-brand-red border border-red-100' }}">
                                            Tahap {{ $step['num'] }}
                                        </span>
                                    </div>

                                    <h4 class="text-base sm:text-lg font-extrabold mb-2 leading-snug transition-colors {{ $step['highlight'] ? 'text-white' : 'text-gray-900 group-hover:text-brand-red' }}">
                                        {{ $step['title'] }}
                                    </h4>
                                    <p class="text-xs leading-relaxed text-left sm:text-justify sm:hyphens-auto {{ $step['highlight'] ? 'text-red-100' : 'text-gray-600' }}">
                                        {{ $step['desc'] }}
                                    </p>
                                </div>

                                <div class="mt-5 pt-3.5 border-t flex items-center gap-2 text-[11px] font-bold {{ $step['highlight'] ? 'border-white/20 text-white' : 'border-gray-100 text-gray-700' }}">
                                    <i class="fa-solid fa-circle-check {{ $step['highlight'] ? 'text-red-200' : 'text-brand-red' }} shrink-0"></i>
                                    <span>{{ $step['output'] }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
