    <!-- ========================================================
         SECTION 2: PILIHAN MODEL KAOS (RAK GANTUNGAN / CLOTHES RAIL)
         Sesuai visual referensi: Pipa Besi + 5 Baju Interaktif Otomatis Timbul
         ======================================================== -->
    @php
        $dynamicKaosModels = null;
    @endphp
    <section id="model-kaos" class="py-12 lg:py-16 bg-white relative overflow-hidden" 
             x-data="{ 
                 selectedModel: 'polo',
                 activeModel: null,
                 models: @if($dynamicKaosModels) {{ \Illuminate\Support\Js::from($dynamicKaosModels) }}, @else {
                     'oblong': {
                         key: 'oblong',
                         title: 'Kaos Oblong (Crewneck Classic)',
                         tag: 'KAOS OBLONG',
                         img: '{{ asset('assets/images/produksi-kaos-custom/hanger-oblong.webp') }}',
                         desc: 'Model kaos oblong standar leher O-neck paling fleksibel dan populer. Sangat ideal untuk seragam event, kaos merchandise, gathering perusahaan, hingga seragam komunitas harian.',
                         specs: ['Bahan: Cotton Combed 24s / 30s Soft', 'Jahitan: Rantai standar distro 3 jarum', 'Rib leher spandek elastis & anti-melar', 'Kompatibel Sablon DTF, Plastisol, & Rubber'],
                         minOrder: 'Min. Order: 50 pcs'
                     },
                     'oversize': {
                         key: 'oversize',
                         title: 'Kaos Oversize (Drop Shoulder Streetwear)',
                         tag: 'KAOS OVERSIZE',
                         img: '{{ asset('assets/images/produksi-kaos-custom/hanger-oversize.webp') }}',
                         desc: 'Siluet modern boxy fit dengan potongan bahu turun (drop shoulder). Sangat diminati generasi muda, brand clothing lokal, creative agency, startup, dan event kekinian.',
                         specs: ['Bahan: Cotton Combed 20s / 24s Heavyweight', 'Fitting: Boxy Cut dengan jahitan bahu turun', 'Rib leher tebal 2.5 - 3 cm kokoh', 'Tekstur jatuh sempurna & tidak menerawang'],
                         minOrder: 'Min. Order: 50 pcs'
                     },
                     'raglan': {
                         key: 'raglan',
                         title: 'Kaos Raglan (Sporty Two-Tone)',
                         tag: 'KAOS RAGLAN',
                         img: '{{ asset('assets/images/produksi-kaos-custom/hanger-raglan.webp') }}',
                         desc: 'Karakteristik sambungan pola lengan diagonal dari leher hingga ketiak dengan perpaduan dua warna kontras yang dinamis. Memberikan kesan kasual, aktif, dan sporty.',
                         specs: ['Pilihan Lengan: 3/4 atau Lengan Panjang', 'Kombinasi warna badan & lengan bebas kustom', 'Bahan: Cotton Combed 24s/30s adem', 'Sangat cocok untuk seragam outbound & gathering'],
                         minOrder: 'Min. Order: 50 pcs'
                     },
                     'polo': {
                         key: 'polo',
                         title: 'Kaos Polo (Collared Shirt Semi-Formal)',
                         tag: 'KAOS POLO',
                         img: '{{ asset('assets/images/produksi-kaos-custom/hanger-polo.webp') }}',
                         desc: 'Kaos berkerah rapi dengan placket 2-3 kancing yang memadukan kenyamanan kaos harian dan wibawa profesional kemeja untuk seragam kantor, BUMN, dan pameran bisnis.',
                         specs: ['Bahan: Lacoste Pique CVC / Cotton Pique Premium', 'Kerah rajut tenun kencang anti-keriting', 'Aplikasi Bordir Komputer presisi tinggi', 'Belahan samping (side vent) rapi'],
                         minOrder: 'Min. Order: 36 pcs'
                     },
                     'panjang': {
                         key: 'panjang',
                         title: 'Kaos Lengan Panjang (Long Sleeve Protection)',
                         tag: 'LENGAN PANJANG',
                         img: '{{ asset('assets/images/produksi-kaos-custom/hanger-panjang.webp') }}',
                         desc: 'Kaos lengan panjang dengan kenyamanan tinggi untuk kebutuhan seragam kerja lapangan, event outdoor malam, kru broadcast, seragam berkendara, atau tim berhijab.',
                         specs: ['Pilihan Ujung Lengan: Rib karet elastis atau Polos lurus', 'Bahan: Cotton Combed 24s/30s serat alami adem', 'Area cetak sablon lebih luas (hingga kedua lengan)', 'Melindungi dari paparan terik matahari & debu'],
                         minOrder: 'Min. Order: 50 pcs'
                     },
                     'tunik': {
                         key: 'tunik',
                         title: 'Kaos Tunik (Modest Longline)',
                         tag: 'KAOS TUNIK',
                         img: '{{ asset('assets/images/produksi-kaos-custom/hanger-tunik.jpg') }}',
                         desc: 'Model kaos tunik dengan potongan panjang menutup pinggul dan lengan panjang yang nyaman, dirancang khusus untuk seragam muslimah, komunitas pengajian, event syariah, hingga seragam kerja wanita berhijab.',
                         specs: ['Bahan: Cotton Combed 24s/30s adem & tidak menerawang', 'Potongan panjang (longline) dengan belahan samping (side slit) rapi', 'Lengan panjang nyaman dengan pilihan rib atau polos', 'Kompatibel Sablon DTF, Plastisol, & Bordir Komputer'],
                         minOrder: 'Min. Order: 50 pcs'
                     }
                 }@endif
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header Section -->
            <div class="text-center max-w-3xl mx-auto mb-4 sm:mb-2">
                <span class="eyebrow-std mb-3">
                    <span class="dot"></span>
                    PILIHAN MODEL
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight leading-tight">
                    Beragam Model Kaos Custom<br class="hidden sm:inline"> Sesuai Kebutuhan Anda
                </h2>
                <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
            </div>

            <!-- Rak Gantungan Baju Interaktif (Desktop/Tablet) + Kartu Pilihan Grid (Mobile) -->
            <div class="max-w-5xl mx-auto">
                <!-- Tampilan Grid Kartu Khusus Mobile (< sm) agar Mudah Di-tap Tanpa Geser Samping -->
                <div class="grid grid-cols-2 gap-3 sm:hidden mb-6">
                    <template x-for="(item, idx) in Object.values(models)" :key="item.key">
                        <button type="button"
                                @click="activeModel = item.key"
                                :class="{
                                    'border-brand-red bg-red-50/40 ring-2 ring-brand-red/20': activeModel === item.key,
                                    'border-gray-200 bg-white': activeModel !== item.key
                                }"
                                class="rounded-2xl border p-3 text-left shadow-xs hover:border-brand-red transition-all flex flex-col justify-between min-h-[168px] cursor-pointer">
                            <div class="h-24 w-full flex items-center justify-center overflow-hidden rounded-xl bg-gray-50 p-1.5">
                                <img :src="item.img" :alt="item.title" class="h-full w-auto object-contain" loading="lazy">
                            </div>
                            <div class="mt-2.5">
                                <span class="inline-block text-[9px] font-extrabold uppercase tracking-wider text-brand-red" x-text="item.tag"></span>
                                <p class="text-xs font-extrabold text-gray-900 leading-snug line-clamp-2 mt-0.5" x-text="item.title.split(' (')[0]"></p>
                            </div>
                        </button>
                    </template>
                </div>

                <!-- Rak Gantungan Interaktif Desktop & Tablet (>= sm) -->
                <div class="hidden sm:block">
                    <div class="relative mx-auto sm:mt-4 sm:-mb-10">
                        
                        <!-- Gambar Utuh Rak Gantungan Besi + 5 Kaos (Visual Asli Mulus Tanpa Teks Dobel) -->
                        <div class="relative w-full select-none">
                            <img src="{{ asset('assets/images/produksi-kaos-custom/rack-kaos-models-6.jpg') }}" 
                                 alt="Rak Gantungan Model Kaos PT ZIPZAP GARMENT" 
                                 class="w-full h-auto object-contain mx-auto block pointer-events-none select-none"
                                 loading="lazy">

                            <!-- Hotspots Interaktif Bersih Tanpa Kotak Merah -->
                            <div class="absolute inset-0 flex">
                                
                                <!-- Hotspot 1: Kaos Oblong -->
                                <button type="button" 
                                        @click="activeModel = 'oblong'"
                                        title="Klik untuk lihat detail Kaos Oblong"
                                        class="flex-1 h-full relative focus:outline-none cursor-pointer group">
                                    <!-- Tooltip Melayang Elegan saat Hover (Tanpa Bingkai Kotak Merah) -->
                                    <div class="absolute left-1/2 -translate-x-1/2 z-10 transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 pointer-events-none" style="top: 83%">
                                        <span class="bg-neutral-900/90 text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-lg flex items-center gap-1.5 backdrop-blur-sm">
                                            <i class="fa-solid fa-magnifying-glass text-[9px] text-brand-red"></i> Detail Oblong
                                        </span>
                                    </div>
                                </button>

                                <!-- Hotspot 2: Kaos Oversize -->
                                <button type="button" 
                                        @click="activeModel = 'oversize'"
                                        title="Klik untuk lihat detail Kaos Oversize"
                                        class="flex-1 h-full relative focus:outline-none cursor-pointer group">
                                    <!-- Tooltip Melayang Elegan saat Hover (Tanpa Bingkai Kotak Merah) -->
                                    <div class="absolute left-1/2 -translate-x-1/2 z-10 transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 pointer-events-none" style="top: 83%">
                                        <span class="bg-neutral-900/90 text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-lg flex items-center gap-1.5 backdrop-blur-sm">
                                            <i class="fa-solid fa-magnifying-glass text-[9px] text-brand-red"></i> Detail Oversize
                                        </span>
                                    </div>
                                </button>

                                <!-- Hotspot 3: Kaos Raglan -->
                                <button type="button" 
                                        @click="activeModel = 'raglan'"
                                        title="Klik untuk lihat detail Kaos Raglan"
                                        class="flex-1 h-full relative focus:outline-none cursor-pointer group">
                                    <!-- Tooltip Melayang Elegan saat Hover (Tanpa Bingkai Kotak Merah) -->
                                    <div class="absolute left-1/2 -translate-x-1/2 z-10 transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 pointer-events-none" style="top: 83%">
                                        <span class="bg-neutral-900/90 text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-lg flex items-center gap-1.5 backdrop-blur-sm">
                                            <i class="fa-solid fa-magnifying-glass text-[9px] text-brand-red"></i> Detail Raglan
                                        </span>
                                    </div>
                                </button>

                                <!-- Hotspot 4: Kaos Polo -->
                                <button type="button" 
                                        @click="activeModel = 'polo'"
                                        title="Klik untuk lihat detail Kaos Polo"
                                        class="flex-1 h-full relative focus:outline-none cursor-pointer group">
                                    <!-- Tooltip Melayang Elegan saat Hover (Tanpa Bingkai Kotak Merah) -->
                                    <div class="absolute left-1/2 -translate-x-1/2 z-10 transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 pointer-events-none" style="top: 83%">
                                        <span class="bg-neutral-900/90 text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-lg flex items-center gap-1.5 backdrop-blur-sm">
                                            <i class="fa-solid fa-magnifying-glass text-[9px] text-brand-red"></i> Detail Polo
                                        </span>
                                    </div>
                                </button>

                                <!-- Hotspot 5: Kaos Lengan Panjang -->
                                <button type="button" 
                                        @click="activeModel = 'panjang'"
                                        title="Klik untuk lihat detail Kaos Lengan Panjang"
                                        class="flex-1 h-full relative focus:outline-none cursor-pointer group">
                                    <!-- Tooltip Melayang Elegan saat Hover (Tanpa Bingkai Kotak Merah) -->
                                    <div class="absolute left-1/2 -translate-x-1/2 z-10 transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 pointer-events-none" style="top: 93%">
                                        <span class="bg-neutral-900/90 text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-lg flex items-center gap-1.5 backdrop-blur-sm">
                                            <i class="fa-solid fa-magnifying-glass text-[9px] text-brand-red"></i> Detail Lengan Panjang
                                        </span>
                                    </div>
                                </button>

                                <!-- Hotspot 6: Kaos Tunik -->
                                <button type="button" 
                                        @click="activeModel = 'tunik'"
                                        title="Klik untuk lihat detail Kaos Tunik"
                                        class="flex-1 h-full relative focus:outline-none cursor-pointer group">
                                    <!-- Tooltip Melayang Elegan saat Hover (Tanpa Bingkai Kotak Merah) -->
                                    <div class="absolute left-1/2 -translate-x-1/2 z-10 transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 pointer-events-none" style="top: 93%">
                                        <span class="bg-neutral-900/90 text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-lg flex items-center gap-1.5 backdrop-blur-sm">
                                            <i class="fa-solid fa-magnifying-glass text-[9px] text-brand-red"></i> Detail Tunik
                                        </span>
                                    </div>
                                </button>

                            </div>
                        </div>

                    </div>
                </div>

                <!-- Teks Keterangan & Tombol Pill Merah Sesuai Referensi -->
                <div class="text-center mt-2 sm:mt-0">
                    <p class="text-xs text-gray-600 font-medium mb-4 sm:hidden">
                        Tap salah satu model di atas untuk melihat spesifikasi lengkapnya.
                    </p>

                    <!-- Tombol Pill Merah Sesuai Gambar Asli -->
                    <div class="flex justify-center">
                        <button type="button" 
                                @click="activeModel = 'polo'"
                                class="inline-flex items-center justify-center px-8 py-3.5 rounded-full bg-brand-red hover:bg-red-700 text-white font-bold text-sm sm:text-base shadow-md hover:shadow-xl transition-all transform hover:-translate-y-0.5 cursor-pointer">
                            <span>Lihat Detail Model</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <!-- ========================================================
             POPUP MODAL DETAIL MODEL KAOS (INTERAKTIF & RESPONSIF)
             ======================================================== -->
        <div x-show="activeModel !== null" 
             x-cloak
             @click.self="activeModel = null"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 overflow-y-auto bg-neutral-950/80 backdrop-blur-sm flex items-center justify-center p-4">
            
            <div x-show="activeModel !== null"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                 class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl relative border border-gray-100 overflow-hidden">
                
                <!-- Tombol Close Modal -->
                <button type="button" 
                        @click="activeModel = null" 
                        class="absolute top-5 right-5 w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500 hover:text-gray-900 flex items-center justify-center transition-colors cursor-pointer z-10">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>

                <!-- Konten Modal Dinamis -->
                <template x-if="activeModel && models[activeModel]">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                        <!-- Gambar Model Kaos dari Hanger -->
                        <div class="md:col-span-5 bg-slate-50 rounded-2xl p-4 flex items-center justify-center border border-gray-100">
                            <img :src="models[activeModel].img" 
                                 :alt="models[activeModel].title" 
                                 class="max-h-[260px] w-auto object-contain drop-shadow-md">
                        </div>

                        <!-- Keterangan & Spesifikasi -->
                        <div class="md:col-span-7 text-left">
                            <div class="inline-block px-3 py-1 rounded-md bg-brand-red text-white text-[11px] font-bold uppercase tracking-wider mb-2"
                                 x-text="models[activeModel].tag"></div>
                            
                            <h3 class="text-xl sm:text-2xl font-extrabold text-gray-900 leading-tight mb-2.5"
                                x-text="models[activeModel].title"></h3>

                            <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 text-justify hyphens-auto"
                               x-text="models[activeModel].desc"></p>

                            <!-- Fitur & Spesifikasi -->
                            <div class="bg-gray-50 rounded-xl p-3.5 border border-gray-100 mb-5">
                                <p class="text-xs font-bold text-gray-800 uppercase tracking-wider mb-2">Keunggulan &amp; Spesifikasi:</p>
                                <ul class="space-y-1.5 text-xs text-gray-600">
                                    <template x-for="(spec, idx) in models[activeModel].specs" :key="idx">
                                        <li class="flex items-center gap-2">
                                            <i class="fa-solid fa-check text-brand-red text-[11px]"></i>
                                            <span x-text="spec"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>

                            <!-- Tombol Pesan Langsung via WhatsApp -->
                            <div class="flex flex-wrap items-center gap-3">
                                <a :href="'{{ $waUrl }}&text=' + encodeURIComponent('Halo PT ZIPZAP GARMENT, saya tertarik memesan ' + models[activeModel].title + ' skala besar.')"
                                   target="_blank" 
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 bg-brand-red hover:bg-red-700 text-white font-bold text-xs sm:text-sm px-5 py-3 rounded-xl shadow-md transition-all cursor-pointer">
                                    <i class="fa-brands fa-whatsapp text-base"></i>
                                    <span>Konsultasi Model Ini</span>
                                </a>
                                <button type="button" 
                                        @click="activeModel = null" 
                                        class="px-4 py-3 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-100 font-semibold text-xs sm:text-sm transition-colors cursor-pointer">
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </template>

            </div>
        </div>
    </section>
