@extends('layout.frontend')

@section('title', $settings['seo_product_kaos_title'] ?? 'Produksi Kaos Custom Skala Besar untuk Korporat & Event - PT ZIPZAP GARMENT')
@section('meta_description', $settings['seo_product_kaos_description'] ?? 'Mitra konveksi kaos custom skala besar di Jakarta untuk perusahaan, event, dan brand. Bahan premium Cotton Combed 24s/30s, sablon DTF & Plastisol bergaransi tepat waktu.')
@section('meta_keywords', 'produksi kaos custom, konveksi kaos jakarta, vendor kaos sablon, bikin kaos partai besar, kaos event perusahaan')

@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waDefaultMessage = urlencode('Halo PT ZIPZAP GARMENT, saya ingin konsultasi pemesanan kaos custom skala besar.');
    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . $waDefaultMessage;
@endphp

@push('css')
<style>
    .bg-dot-pattern {
        background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1.5px, transparent 1.5px);
        background-size: 24px 24px;
    }

    /* Infinite Seamless Marquee Slider Bergerak ke Samping Kiri */
    @keyframes clientMarqueeLeft {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(-50%);
        }
    }

    .animate-marquee-left {
        display: flex;
        width: max-content;
        animation: clientMarqueeLeft 28s linear infinite;
        will-change: transform;
    }

    .animate-marquee-left:hover {
        animation-play-state: paused;
    }

    /* Infinite Seamless Gallery Marquee Bergerak ke Kiri + Pause & Spotlight on Hover */
    .animate-gallery-marquee {
        display: flex;
        width: max-content;
        animation: clientMarqueeLeft 42s linear infinite;
        will-change: transform;
    }

    .animate-gallery-marquee:hover,
    .animate-gallery-marquee:focus-within {
        animation-play-state: paused;
    }

    .gallery-marquee-card {
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
    }

    .animate-gallery-marquee:hover .gallery-marquee-card:not(:hover) {
        opacity: 0.62;
        transform: scale(0.98);
    }

    /* Bouncy Spring Pop Transition untuk Baju Terpilih */
    .hanger-pop-transition {
        transition: transform 0.38s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.3s ease, opacity 0.3s ease;
        transform-origin: top center;
    }
</style>
@endpush

@section('content')

    <!-- ========================================================
         SECTION 1: HERO SECTION FULL-BLEED (2 LAPISAN)
         ======================================================== -->
    <section class="relative w-full min-h-[85vh] lg:min-h-[750px] xl:min-h-[780px] flex items-center overflow-hidden bg-neutral-950 pt-28 pb-16 lg:py-32">
        
        <!-- Lapisan 1: Background Utama Full-Bleed (Rak Gantungan & Tumpukan Kaos Bokeh + Gradasi Halus) -->
        <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            <img src="{{ asset('storage/site-assets/hero-garment-racks-bg.jpg') }}"
                 onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=1920&q=85';"
                 alt="Suasana Rak Gantungan dan Tumpukan Kaos PT ZIPZAP GARMENT"
                 class="w-full h-full object-cover object-center scale-102"
                 fetchpriority="high" decoding="async">
            
            <!-- Overlay gradasi gelap-merah halus merata tanpa pembagian 2 kolom -->
            <div class="absolute inset-0 bg-gradient-to-r from-neutral-950/95 via-neutral-950/75 to-neutral-950/40 pointer-events-none"></div>

            <!-- Gradasi lembut di tepi bawah agar memudar halus -->
            <div class="absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-neutral-950 via-neutral-950/60 to-transparent pointer-events-none"></div>
        </div>

        <!-- Lapisan 2: Model Timbul di Depan (Ukuran Lebih Besar, Diangkat ke Atas, dan Digeser ke Kanan) -->
        <div class="absolute right-0 bottom-0 w-full sm:w-4/5 md:w-3/5 lg:w-[50%] xl:w-[48%] h-[92%] sm:h-[96%] lg:h-full flex items-end justify-center lg:justify-end z-10 pointer-events-none overflow-hidden">
            <!-- Pendaran cahaya merah tipis di belakang tubuh model agar makin timbul (3D Pop) -->
            <div class="absolute bottom-20 right-8 lg:right-4 w-80 h-80 sm:w-96 sm:h-96 bg-red-600/25 rounded-full blur-3xl pointer-events-none -z-10"></div>
            
            <img src="{{ asset('storage/site-assets/hero-models-cutout.png') }}?v=2"
                 onerror="this.onerror=null;this.src='{{ asset('storage/site-assets/hero-kaos-models.jpg') }}';"
                 alt="Model Kaos &amp; Polo PT ZIPZAP GARMENT"
                 class="h-full w-auto max-h-[760px] lg:max-h-[840px] xl:max-h-[880px] object-contain object-bottom drop-shadow-[0_25px_45px_rgba(0,0,0,0.92)] filter contrast-[1.08] brightness-[1.05] transform scale-105 sm:scale-110 lg:scale-120 xl:scale-125 origin-bottom-right translate-x-6 sm:translate-x-10 lg:translate-x-16 xl:translate-x-20 -translate-y-4 sm:-translate-y-8 lg:-translate-y-12 xl:-translate-y-14"
                 fetchpriority="high" decoding="async">
        </div>

        <!-- Konten Sisi Kiri (Lebar, Megah, dan Proporsional Sama Persis dengan Beranda) -->
        <div class="w-full max-w-[1536px] mx-auto px-6 sm:px-8 lg:px-12 xl:px-14 relative z-20">
            <div class="w-full lg:w-[68%] xl:w-[65%] text-left">
                <!-- Badge KATALOG PRODUK & SPESIFIKASI -->
                <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs sm:text-sm font-bold text-gray-200 tracking-wider uppercase mb-5">
                    <span class="w-2.5 h-2.5 rounded-full bg-brand-red animate-pulse"></span>
                    <span>KATALOG PRODUK &amp; SPESIFIKASI</span>
                </div>

                <!-- Headline Utama (Megah & Lapang Persis Beranda - 4.2rem) -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-[4.2rem] font-black text-white leading-[1.08] tracking-tight mb-6">
                    Produksi Kaos Custom <br>
                    <span class="text-brand-red">Skala Besar</span> untuk <br>
                    Korporat &amp; Event
                </h1>

                <!-- Deskripsi Singkat -->
                <p class="text-base sm:text-lg lg:text-xl text-gray-200 leading-relaxed max-w-2xl lg:max-w-3xl mb-8 font-normal">
                    Bikin kaos custom berkualitas untuk perusahaan, event, dan brand dengan kapasitas produksi besar dan hasil presisi.
                </p>

                <!-- 3 Checklist (Lebar & Terbaca) -->
                <div class="flex flex-wrap items-center gap-6 sm:gap-8 text-sm sm:text-base font-semibold text-gray-200">
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-check text-brand-red text-base"></i>
                        <span>Kualitas Premium</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-check text-brand-red text-base"></i>
                        <span>Tepat Waktu</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-check text-brand-red text-base"></i>
                        <span>Legalitas Lengkap</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lencana Melayang di Bawah-Tengah/Kanan -->
        <div class="absolute bottom-6 right-8 z-20 bg-black/60 backdrop-blur-md px-4 py-2 rounded-full border border-white/10 text-xs font-semibold text-gray-200 flex items-center gap-2 pointer-events-none shadow-lg">
            <span class="w-2 h-2 rounded-full bg-brand-red"></span>
            <span>Produksi Kaos Event &amp; Korporat</span>
        </div>
    </section>


    <!-- ========================================================
         FLOATING CLIENT LOGO BAR (MELAYANG DI PERBATASAN HERO - SLIDER BERGERAK KE KIRI)
         ======================================================== -->
    <div class="w-full max-w-[1536px] mx-auto px-6 sm:px-8 lg:px-12 xl:px-14 relative z-30 -mt-10 sm:-mt-12">
        <div class="bg-white rounded-2xl sm:rounded-3xl shadow-xl shadow-slate-900/10 border border-gray-100 p-5 sm:p-7 overflow-hidden">
            <p class="text-[11px] sm:text-xs font-bold tracking-[0.2em] text-gray-400 uppercase text-center mb-5">
                DIPERCAYA RATUSAN KORPORAT, BUMN, &amp; BRAND NASIONAL
            </p>

            @php
                $clientList = (isset($clients) && count($clients) > 0) ? $clients : [
                    (object)['name' => 'WIKA', 'logo' => 'site-assets/wika.png'],
                    (object)['name' => 'Garuda Indonesia', 'logo' => 'clients/GrmCtZgaTGdhmIG5SCS70uJS2VNJIaFXt8g7JuVg.webp'],
                    (object)['name' => 'BCA', 'logo' => 'clients/kia1fzKWskcKaWCOIaB7vwxQ05fIgoIgpVtvrb58.webp'],
                    (object)['name' => 'BRI', 'logo' => 'clients/ZxPhhzjRDWJP60GCaWud1M4s25DGPVX2Dx8x3SX8.webp'],
                    (object)['name' => 'PLN', 'logo' => 'clients/pln.webp'],
                    (object)['name' => 'Waskita', 'logo' => 'clients/vEyum4dvRtxD9vjVG64L51nRMzVdnlpylAGGQmh2.webp'],
                    (object)['name' => 'Adaro', 'logo' => 'clients/Zl6nRhF00o4rsDtREFp8NjWBWCeDwQCcCj3vMnFm.webp'],
                    (object)['name' => 'Shopee', 'logo' => 'clients/ZC79MBWCgghkSpJo1pShnyvFt5OgogMBCxssl4ab.webp'],
                    (object)['name' => 'IAPMO', 'logo' => 'site-assets/iapmo.png'],
                    (object)['name' => 'Kemenkes', 'logo' => 'site-assets/kemenkes-binomika.png'],
                    (object)['name' => 'Hijrah Food', 'logo' => 'site-assets/hijrah-food.png'],
                    (object)['name' => 'Zeodda Indonesia', 'logo' => 'site-assets/zeodda-indonesia.png'],
                ];
            @endphp

            <!-- Infinite Seamless Marquee Track (Bergerak Mulus ke Samping Kiri) -->
            <div class="relative w-full overflow-hidden py-2">
                <!-- Fade Gradients at Left & Right Edges for Smooth In/Out -->
                <div class="absolute left-0 top-0 bottom-0 w-12 sm:w-24 bg-gradient-to-r from-white via-white/80 to-transparent z-10 pointer-events-none"></div>
                <div class="absolute right-0 top-0 bottom-0 w-12 sm:w-24 bg-gradient-to-l from-white via-white/80 to-transparent z-10 pointer-events-none"></div>

                <div class="animate-marquee-left items-center">
                    {{-- Set 1: Logo Klien Utama --}}
                    <div class="flex items-center gap-10 sm:gap-14 shrink-0 pr-10 sm:pr-14">
                        @foreach($clientList as $client)
                            @php
                                $logoUrl = Str::startsWith($client->logo, ['http://', 'https://']) 
                                    ? $client->logo 
                                    : asset('storage/' . $client->logo);
                            @endphp
                            <div class="h-8 sm:h-9 flex items-center justify-center shrink-0">
                                <img 
                                    src="{{ $logoUrl }}" 
                                    alt="{{ $client->name ?? 'Client Logo' }}" 
                                    class="h-7 sm:h-8 w-auto max-w-[130px] object-contain opacity-75 grayscale hover:grayscale-0 hover:opacity-100 hover:scale-110 transition-all duration-300 cursor-pointer"
                                    loading="lazy"
                                >
                            </div>
                        @endforeach
                    </div>

                    {{-- Set 2: Duplikasi Persis untuk Seamless Infinite Loop (Tanpa Jeda) --}}
                    <div class="flex items-center gap-10 sm:gap-14 shrink-0 pr-10 sm:pr-14" aria-hidden="true">
                        @foreach($clientList as $client)
                            @php
                                $logoUrl = Str::startsWith($client->logo, ['http://', 'https://']) 
                                    ? $client->logo 
                                    : asset('storage/' . $client->logo);
                            @endphp
                            <div class="h-8 sm:h-9 flex items-center justify-center shrink-0">
                                <img 
                                    src="{{ $logoUrl }}" 
                                    alt="{{ $client->name ?? 'Client Logo' }}" 
                                    class="h-7 sm:h-8 w-auto max-w-[130px] object-contain opacity-75 grayscale hover:grayscale-0 hover:opacity-100 hover:scale-110 transition-all duration-300 cursor-pointer"
                                    loading="lazy"
                                >
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- ========================================================
         SECTION 2: PILIHAN MODEL KAOS (RAK GANTUNGAN / CLOTHES RAIL)
         Sesuai visual referensi: Pipa Besi + 5 Baju Interaktif Otomatis Timbul
         ======================================================== -->
    <section class="py-12 lg:py-16 bg-white relative overflow-hidden" 
             x-data="{ 
                 selectedModel: 'polo',
                 activeModel: null,
                 models: {
                     'oblong': {
                         key: 'oblong',
                         title: 'Kaos Oblong (Crewneck Classic)',
                         tag: 'KAOS OBLONG',
                         img: '{{ asset('storage/site-assets/hanger-oblong.png') }}',
                         desc: 'Model kaos oblong standar leher O-neck paling fleksibel dan populer. Sangat ideal untuk seragam event, kaos merchandise, gathering perusahaan, hingga seragam komunitas harian.',
                         specs: ['Bahan: Cotton Combed 24s / 30s Soft', 'Jahitan: Rantai standar distro 3 jarum', 'Rib leher spandek elastis & anti-melar', 'Kompatibel Sablon DTF, Plastisol, & Rubber'],
                         minOrder: 'Min. Order: 50 pcs'
                     },
                     'oversize': {
                         key: 'oversize',
                         title: 'Kaos Oversize (Drop Shoulder Streetwear)',
                         tag: 'KAOS OVERSIZE',
                         img: '{{ asset('storage/site-assets/hanger-oversize.png') }}',
                         desc: 'Siluet modern boxy fit dengan potongan bahu turun (drop shoulder). Sangat diminati generasi muda, brand clothing lokal, creative agency, startup, dan event kekinian.',
                         specs: ['Bahan: Cotton Combed 20s / 24s Heavyweight', 'Fitting: Boxy Cut dengan jahitan bahu turun', 'Rib leher tebal 2.5 - 3 cm kokoh', 'Tekstur jatuh sempurna & tidak menerawang'],
                         minOrder: 'Min. Order: 50 pcs'
                     },
                     'raglan': {
                         key: 'raglan',
                         title: 'Kaos Raglan (Sporty Two-Tone)',
                         tag: 'KAOS RAGLAN',
                         img: '{{ asset('storage/site-assets/hanger-raglan.png') }}',
                         desc: 'Karakteristik sambungan pola lengan diagonal dari leher hingga ketiak dengan perpaduan dua warna kontras yang dinamis. Memberikan kesan kasual, aktif, dan sporty.',
                         specs: ['Pilihan Lengan: 3/4 atau Lengan Panjang', 'Kombinasi warna badan & lengan bebas kustom', 'Bahan: Cotton Combed 24s/30s adem', 'Sangat cocok untuk seragam outbound & gathering'],
                         minOrder: 'Min. Order: 50 pcs'
                     },
                     'polo': {
                         key: 'polo',
                         title: 'Kaos Polo (Collared Shirt Semi-Formal)',
                         tag: 'KAOS POLO',
                         img: '{{ asset('storage/site-assets/hanger-polo.png') }}',
                         desc: 'Kaos berkerah rapi dengan placket 2-3 kancing yang memadukan kenyamanan kaos harian dan wibawa profesional kemeja untuk seragam kantor, BUMN, dan pameran bisnis.',
                         specs: ['Bahan: Lacoste Pique CVC / Cotton Pique Premium', 'Kerah rajut tenun kencang anti-keriting', 'Aplikasi Bordir Komputer presisi tinggi', 'Belahan samping (side vent) rapi'],
                         minOrder: 'Min. Order: 36 pcs'
                     },
                     'panjang': {
                         key: 'panjang',
                         title: 'Kaos Lengan Panjang (Long Sleeve Protection)',
                         tag: 'LENGAN PANJANG',
                         img: '{{ asset('storage/site-assets/hanger-panjang.png') }}',
                         desc: 'Kaos lengan panjang dengan kenyamanan tinggi untuk kebutuhan seragam kerja lapangan, event outdoor malam, kru broadcast, seragam berkendara, atau tim berhijab.',
                         specs: ['Pilihan Ujung Lengan: Rib karet elastis atau Polos lurus', 'Bahan: Cotton Combed 24s/30s serat alami adem', 'Area cetak sablon lebih luas (hingga kedua lengan)', 'Melindungi dari paparan terik matahari & debu'],
                         minOrder: 'Min. Order: 50 pcs'
                     }
                 }
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header Section -->
            <div class="text-center max-w-3xl mx-auto mb-6 sm:mb-8">
                <span class="inline-block px-4 py-1 rounded-full bg-red-50 text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3 border border-red-100">
                    PILIHAN MODEL
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight leading-tight">
                    Berbagai Model Kaos Sesuai<br class="hidden sm:inline"> Kebutuhan
                </h2>
                <div class="mt-4 h-1 w-16 bg-brand-red mx-auto rounded-full"></div>
            </div>

            <!-- Rak Gantungan Baju Interaktif (Visual Bersih & Mulus Sesuai Desain Referensi) -->
            <div class="max-w-5xl mx-auto">
                <!-- Mobile Horizontal Scroll Container (Geser Hanger) -->
                <div class="overflow-x-auto pb-4 sm:pb-2 scrollbar-thin scrollbar-thumb-gray-200">
                    <div class="min-w-[850px] sm:min-w-0 relative mx-auto pt-2 pb-2">
                        
                        <!-- Gambar Utuh Rak Gantungan Besi + 5 Kaos (Visual Asli Mulus Tanpa Teks Dobel) -->
                        <div class="relative w-full select-none">
                            <img src="{{ asset('storage/site-assets/rack-kaos-models.png') }}" 
                                 alt="Rak Gantungan Model Kaos PT ZIPZAP GARMENT" 
                                 class="w-full h-auto object-contain mx-auto block pointer-events-none select-none"
                                 loading="lazy">

                            <!-- Hotspots Interaktif Bersih Tanpa Kotak Merah -->
                            <div class="absolute inset-0 flex">
                                
                                <!-- Hotspot 1: Kaos Oblong -->
                                <button type="button" 
                                        @click="activeModel = 'oblong'"
                                        title="Klik untuk lihat detail Kaos Oblong"
                                        class="w-[20%] h-full relative focus:outline-none cursor-pointer group flex flex-col justify-end items-center pb-3 sm:pb-4">
                                    <!-- Tooltip Melayang Elegan saat Hover (Tanpa Bingkai Kotak Merah) -->
                                    <div class="relative z-10 transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 pointer-events-none">
                                        <span class="bg-neutral-900/90 text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-lg flex items-center gap-1.5 backdrop-blur-sm">
                                            <i class="fa-solid fa-magnifying-glass text-[9px] text-brand-red"></i> Detail Oblong
                                        </span>
                                    </div>
                                </button>

                                <!-- Hotspot 2: Kaos Oversize -->
                                <button type="button" 
                                        @click="activeModel = 'oversize'"
                                        title="Klik untuk lihat detail Kaos Oversize"
                                        class="w-[20%] h-full relative focus:outline-none cursor-pointer group flex flex-col justify-end items-center pb-3 sm:pb-4">
                                    <!-- Tooltip Melayang Elegan saat Hover (Tanpa Bingkai Kotak Merah) -->
                                    <div class="relative z-10 transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 pointer-events-none">
                                        <span class="bg-neutral-900/90 text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-lg flex items-center gap-1.5 backdrop-blur-sm">
                                            <i class="fa-solid fa-magnifying-glass text-[9px] text-brand-red"></i> Detail Oversize
                                        </span>
                                    </div>
                                </button>

                                <!-- Hotspot 3: Kaos Raglan -->
                                <button type="button" 
                                        @click="activeModel = 'raglan'"
                                        title="Klik untuk lihat detail Kaos Raglan"
                                        class="w-[20%] h-full relative focus:outline-none cursor-pointer group flex flex-col justify-end items-center pb-3 sm:pb-4">
                                    <!-- Tooltip Melayang Elegan saat Hover (Tanpa Bingkai Kotak Merah) -->
                                    <div class="relative z-10 transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 pointer-events-none">
                                        <span class="bg-neutral-900/90 text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-lg flex items-center gap-1.5 backdrop-blur-sm">
                                            <i class="fa-solid fa-magnifying-glass text-[9px] text-brand-red"></i> Detail Raglan
                                        </span>
                                    </div>
                                </button>

                                <!-- Hotspot 4: Kaos Polo -->
                                <button type="button" 
                                        @click="activeModel = 'polo'"
                                        title="Klik untuk lihat detail Kaos Polo"
                                        class="w-[20%] h-full relative focus:outline-none cursor-pointer group flex flex-col justify-end items-center pb-3 sm:pb-4">
                                    <!-- Tooltip Melayang Elegan saat Hover (Tanpa Bingkai Kotak Merah) -->
                                    <div class="relative z-10 transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 pointer-events-none">
                                        <span class="bg-neutral-900/90 text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-lg flex items-center gap-1.5 backdrop-blur-sm">
                                            <i class="fa-solid fa-magnifying-glass text-[9px] text-brand-red"></i> Detail Polo
                                        </span>
                                    </div>
                                </button>

                                <!-- Hotspot 5: Kaos Lengan Panjang -->
                                <button type="button" 
                                        @click="activeModel = 'panjang'"
                                        title="Klik untuk lihat detail Kaos Lengan Panjang"
                                        class="w-[20%] h-full relative focus:outline-none cursor-pointer group flex flex-col justify-end items-center pb-3 sm:pb-4">
                                    <!-- Tooltip Melayang Elegan saat Hover (Tanpa Bingkai Kotak Merah) -->
                                    <div class="relative z-10 transition-all duration-200 transform translate-y-1 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 pointer-events-none">
                                        <span class="bg-neutral-900/90 text-white text-[11px] font-bold px-3 py-1 rounded-full shadow-lg flex items-center gap-1.5 backdrop-blur-sm">
                                            <i class="fa-solid fa-magnifying-glass text-[9px] text-brand-red"></i> Detail Lengan Panjang
                                        </span>
                                    </div>
                                </button>

                            </div>
                        </div>

                    </div>
                </div>

                <!-- Petunjuk Geser untuk Mobile -->
                <div class="flex items-center justify-center gap-2 mt-1 text-xs text-gray-400 sm:hidden">
                    <i class="fa-solid fa-arrows-left-right text-brand-red"></i>
                    <span>Geser layar ke samping untuk melihat seluruh model</span>
                </div>

                <!-- Teks Keterangan & Tombol Pill Merah Sesuai Referensi -->
                <div class="text-center mt-5 sm:mt-6">
                    <p class="text-sm sm:text-base text-gray-600 font-medium mb-4">
                        Geser hanger untuk melihat detail model, atau pilih varian sesuai kebutuhan.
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
             style="display: none;"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 overflow-y-auto bg-neutral-950/80 backdrop-blur-sm flex items-center justify-center p-4">
            
            <div @click.away="activeModel = null"
                 x-show="activeModel !== null"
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

                            <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4"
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


    <!-- ========================================================
         SECTION 3: MATERIAL BAHAN KAOS (HITAM CAMPUR MERAH)
         Sesuai visual referensi: 3 Kartu (PE SOFT, COTTON COMBED, COTTON BAMBOO)
         ======================================================== -->
    <section class="py-12 lg:py-16 relative overflow-hidden text-white"
             style="background: radial-gradient(circle at 65% 45%, rgba(185, 28, 28, 0.22) 0%, rgba(10, 10, 10, 0.98) 65%), #0a0a0a;">
        
        <!-- Ambient Red Glow Spheres (Latar Belakang Hitam Campur Merah Elegan) -->
        <div class="absolute -top-32 right-1/4 w-[500px] h-[500px] bg-red-600/20 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 left-10 w-[500px] h-[500px] bg-red-900/25 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute inset-0 bg-dot-pattern opacity-10 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                
                <!-- Kolom Kiri: Headline & Penjelasan Sesuai Gambar Referensi -->
                <div class="lg:col-span-4 text-left">
                    <span class="inline-block px-4 py-1 rounded-full bg-red-500/15 border border-red-500/30 text-red-400 text-xs font-extrabold tracking-wider uppercase mb-4 shadow-sm">
                        MATERIAL
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-[1.15] tracking-tight mb-4">
                        Material<br>
                        <span class="text-brand-red italic">Bahan Kaos</span>
                    </h2>
                    <p class="text-sm sm:text-base text-gray-300 leading-relaxed font-normal max-w-sm">
                        Kami menyediakan berbagai pilihan bahan kaos sesuai kebutuhan dan budget Anda, tanpa mengorbankan kenyamanan.
                    </p>
                </div>

                <!-- Kolom Kanan: 3 Kartu Bahan (Putih Campur Merah Sesuai Polo Material) -->
                @php
                    $kaosMaterials = [
                        [
                            'title' => 'PE SOFT',
                            'image' => 'storage/site-assets/kain-pe-soft.webp',
                            'alt' => 'Tekstur Bahan PE Soft',
                            'features' => ['Cepat kering', 'Tidak mudah kusut', 'Warna lebih awet'],
                            'badge' => 'Cepat Kering',
                        ],
                        [
                            'title' => 'COTTON COMBED',
                            'image' => 'storage/site-assets/kain-cotton-combed.webp',
                            'alt' => 'Tekstur Bahan Cotton Combed',
                            'features' => ['Bahan 100% katun', 'Bahan nyaman dipakai', 'Menyerap keringat'],
                            'badge' => '100% Katun',
                        ],
                        [
                            'title' => 'COTTON BAMBOO',
                            'image' => 'storage/site-assets/kain-cotton-bamboo.webp',
                            'alt' => 'Tekstur Bahan Cotton Bamboo',
                            'features' => ['Super lembut', 'Antibakteri alami', 'Bahan adem'],
                            'badge' => 'Super Lembut',
                        ],
                    ];
                @endphp
                <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-3 gap-5 sm:gap-6">
                    @foreach($kaosMaterials as $material)
                        <div class="relative overflow-hidden bg-gradient-to-b from-white via-white to-red-50/70 rounded-3xl p-5 sm:p-6 pt-6 border border-red-200/80 shadow-xl flex flex-col justify-between hover:-translate-y-1.5 hover:border-brand-red hover:shadow-red-glow transition-all duration-300 group">
                            <!-- Aksen Strip Merah Atas -->
                            <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>

                            <div>
                                <div class="w-full aspect-[4/3] rounded-2xl overflow-hidden mb-5 bg-red-50/60 border border-red-100 shadow-inner">
                                    <img src="{{ asset($material['image']) }}"
                                         alt="{{ $material['alt'] }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                         loading="lazy">
                                </div>
                                <h3 class="text-base sm:text-lg font-extrabold text-gray-900 group-hover:text-brand-red transition-colors tracking-tight mb-3.5">
                                    {{ $material['title'] }}
                                </h3>
                                <ul class="space-y-2.5 text-xs sm:text-sm text-gray-700 font-medium mb-5">
                                    @foreach($material['features'] as $feature)
                                        <li class="flex items-center gap-2.5">
                                            <i class="fa-solid fa-check text-brand-red text-sm shrink-0"></i>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <span class="inline-flex items-center gap-1.5 w-fit px-3 py-1 rounded-full bg-brand-red text-white text-[10px] font-bold uppercase tracking-wider shadow-sm">
                                {{ $material['badge'] }}
                            </span>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </section>


    <!-- ========================================================
         SECTION 4: TEKNIK SABLON & BORDIR (BG-WHITE)
         ======================================================== -->
    <section class="py-12 lg:py-16 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-8 lg:mb-10">
                <span class="inline-block px-3.5 py-1 rounded-full bg-red-50 text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3">
                    TEKNOLOGI SABLON &amp; BORDIR
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight">
                    Hasil Tajam dan Tidak Mudah Pudar
                </h2>
                <div class="mt-4 h-1 w-20 bg-brand-red mx-auto rounded-full"></div>
            </div>

            <!-- Grid 5 Teknik Sablon & Bordir -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 sm:gap-7">
                
                <!-- Teknik 1: Plastisol -->
                <div class="bg-slate-50 rounded-2xl p-4 border border-gray-100 hover:border-brand-red hover:bg-white hover:shadow-xl transition-all duration-300 group">
                    <div class="aspect-[4/3] rounded-xl overflow-hidden mb-4 bg-gray-200">
                        <img src="{{ asset('storage/site-assets/sablon-plastisol.jpeg') }}" alt="Sablon Plastisol" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <h3 class="text-base font-bold text-gray-900 group-hover:text-brand-red transition-colors mb-1">
                        Plastisol
                    </h3>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Karakter tinta berbasis minyak, warna pekat tahan lama, detail presisi, dan daya rekat sangat kuat.
                    </p>
                </div>

                <!-- Teknik 2: Rubber -->
                <div class="bg-slate-50 rounded-2xl p-4 border border-gray-100 hover:border-brand-red hover:bg-white hover:shadow-xl transition-all duration-300 group">
                    <div class="aspect-[4/3] rounded-xl overflow-hidden mb-4 bg-gray-200">
                        <img src="{{ asset('storage/site-assets/sablon-rubber.jpeg') }}" alt="Sablon Rubber" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <h3 class="text-base font-bold text-gray-900 group-hover:text-brand-red transition-colors mb-1">
                        Rubber
                    </h3>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Tinta water-based elastis yang menyatu lembut dengan pori kain, sangat fleksibel dan nyaman dipakai.
                    </p>
                </div>

                <!-- Teknik 3: DTF (Direct to Film) -->
                <div class="bg-slate-50 rounded-2xl p-4 border border-gray-100 hover:border-brand-red hover:bg-white hover:shadow-xl transition-all duration-300 group">
                    <div class="aspect-[4/3] rounded-xl overflow-hidden mb-4 bg-gray-200">
                        <img src="{{ asset('storage/site-assets/sablon-dtf.jpeg') }}" alt="Sablon DTF" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <h3 class="text-base font-bold text-gray-900 group-hover:text-brand-red transition-colors mb-1">
                        DTF (Direct to Film)
                    </h3>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Teknologi digital modern untuk mencetak gradasi warna kompleks, foto, dan desain raster beresolusi tinggi.
                    </p>
                </div>

                <!-- Teknik 4: Bordir Komputer -->
                <div class="bg-slate-50 rounded-2xl p-4 border border-gray-100 hover:border-brand-red hover:bg-white hover:shadow-xl transition-all duration-300 group">
                    <div class="aspect-[4/3] rounded-xl overflow-hidden mb-4 bg-gray-200">
                        <img src="{{ asset('storage/site-assets/sablon-bordir.jpeg') }}" alt="Bordir Komputer" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <h3 class="text-base font-bold text-gray-900 group-hover:text-brand-red transition-colors mb-1">
                        Bordir Komputer
                    </h3>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Kerapatan benang tinggi dengan jarum multi-head otomatis, hasil timbul elegan dan kokoh untuk seragam korporat.
                    </p>
                </div>

                <!-- Teknik 5: Discharge -->
                <div class="bg-slate-50 rounded-2xl p-4 border border-gray-100 hover:border-brand-red hover:bg-white hover:shadow-xl transition-all duration-300 group">
                    <div class="aspect-[4/3] rounded-xl overflow-hidden mb-4 bg-gray-200">
                        <img src="{{ asset('storage/site-assets/sablon-discharge.jpeg') }}" alt="Sablon Discharge" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <h3 class="text-base font-bold text-gray-900 group-hover:text-brand-red transition-colors mb-1">
                        Discharge
                    </h3>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Teknik cabut warna kain yang menghasilkan cetakan menyatu rata tanpa tekstur sablon, terasa adem alami.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- ========================================================
         SECTION 5: GALERI HASIL PRODUKSI (HITAM CAMPUR MERAH)
         ======================================================== -->
    @php
        $clientGalleries = [
            [
                'image' => asset('storage/galleries/akunls7kpz80O2YnGVGtF0ZDLsDAlg8GxX29FxJT.jpg'),
                'title' => 'Hijrah Food Group',
                'subtitle' => 'Employee Gathering — Talaga Cikeas, Bogor',
                'category' => 'Employee Gathering',
            ],
            [
                'image' => asset('storage/galleries/eUQkngigrS9qtDg0ux4oxMEg3CajOmyhcMieaXlJ.jpg'),
                'title' => 'Zeodda Indonesia',
                'subtitle' => 'Corporate Gathering 2025 — Carita Anyer',
                'category' => 'Corporate Gathering',
            ],
            [
                'image' => asset('storage/galleries/sjnIXqBwQEer2w91aC3fCIlENfkWEYknvkoqGjqB.jpg'),
                'title' => 'Biro Perekonomian & SDA Setda DIY',
                'subtitle' => '13th Anniversary — Kaos Kombinasi Custom',
                'category' => 'Anniversary Event',
            ],
            [
                'image' => asset('storage/galleries/8o9sV4gCzTRxAN4wCK2mBgRCIVMQ9kO4B9tarbkJ.jpg'),
                'title' => 'PT Wijaya Karya (Persero) Tbk',
                'subtitle' => 'Dirgahayu ke-64 — Seragam Tim Operasional',
                'category' => 'BUMN / Korporat',
            ],
            [
                'image' => asset('storage/galleries/5fRriBxusM6uZ770d8EHBTSkE8BWyGYNvYaHHZnh.jpg'),
                'title' => 'PT IAPMO Group Indonesia',
                'subtitle' => 'Seragam Kerja Tim Testing & Inspection',
                'category' => 'Corporate Team',
            ],
            [
                'image' => asset('storage/galleries/L2DpYOdUaowmHbBJ7eXeUAnEbV0h1BalzVXvz0l2.jpg'),
                'title' => 'Corporate Outing & Community',
                'subtitle' => 'Kaos Event Outdoor — Cotton Combed Premium',
                'category' => 'Outdoor Outing',
            ],
        ];
    @endphp
    <section id="galeri-klien" class="py-14 lg:py-20 relative overflow-hidden text-white"
             style="background: radial-gradient(circle at 50% 35%, rgba(220, 38, 38, 0.22) 0%, rgba(10, 10, 10, 0.98) 70%), #0a0a0a;">
        
        <!-- Ambient Red Glow Spheres (Latar Belakang Hitam Campur Merah Elegan) -->
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[650px] h-[650px] bg-red-600/20 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute -bottom-32 right-10 w-[500px] h-[500px] bg-red-900/25 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute inset-0 bg-dot-pattern opacity-10 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <!-- Header Galeri -->
            <div class="text-center max-w-3xl mx-auto mb-10 lg:mb-12">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-red-500/15 border border-red-500/30 text-red-400 text-xs font-extrabold tracking-wider uppercase mb-3 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
                    GALERI KLIEN
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">
                    Dokumentasi <span class="text-brand-red">Hasil Produksi Kami</span>
                </h2>
                <div class="mt-4 h-1.5 w-24 bg-gradient-to-r from-transparent via-brand-red to-transparent mx-auto rounded-full"></div>
                <p class="mt-4 text-sm sm:text-base text-gray-300 leading-relaxed">
                    Dipercaya oleh perusahaan BUMN, swasta nasional, instansi pemerintahan, hingga acara gathering berskala ratusan hingga ribuan peserta.
                </p>
            </div>

        </div>

        <!-- Infinite Seamless Marquee Slider Foto Klien (Bergeser ke Kiri, Berhenti Saat Hover) -->
        <div class="relative w-full overflow-hidden z-10 py-3">
            <!-- Gradient Edge Fade Kiri & Kanan -->
            <div class="pointer-events-none absolute inset-y-0 left-0 w-12 sm:w-28 lg:w-40 bg-gradient-to-r from-[#0a0a0a] via-[#0a0a0a]/75 to-transparent z-20"></div>
            <div class="pointer-events-none absolute inset-y-0 right-0 w-12 sm:w-28 lg:w-40 bg-gradient-to-l from-[#0a0a0a] via-[#0a0a0a]/75 to-transparent z-20"></div>

            <div class="animate-gallery-marquee items-stretch">
                @for($loopSet = 0; $loopSet < 2; $loopSet++)
                    <div class="flex items-stretch gap-5 sm:gap-6 shrink-0 pr-5 sm:pr-6" @if($loopSet === 1) aria-hidden="true" @endif>
                        @foreach($clientGalleries as $index => $gallery)
                            <button type="button"
                                    onclick="openGalleryLightbox({{ $index }})"
                                    @if($loopSet === 1) tabindex="-1" @endif
                                    class="gallery-marquee-card group w-[290px] sm:w-[360px] lg:w-[410px] shrink-0 text-left rounded-3xl p-2.5 bg-white/[0.04] backdrop-blur-md border border-white/10 shadow-2xl hover:border-brand-red hover:bg-white/[0.08] hover:shadow-[0_20px_50px_-12px_rgba(200,16,46,0.55)] hover:-translate-y-1.5 hover:scale-[1.02] relative cursor-pointer focus:outline-none focus:ring-2 focus:ring-brand-red flex flex-col">
                                
                                <!-- Frame Foto Landscape 16:10 Utuh Tanpa Terpotong -->
                                <div class="relative aspect-[16/10] w-full rounded-2xl overflow-hidden bg-neutral-950">
                                    <img src="{{ $gallery['image'] }}"
                                         alt="{{ $gallery['title'] }} - {{ $gallery['subtitle'] }}"
                                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700"
                                         loading="lazy"
                                         decoding="async">

                                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-black/20"></div>

                                    <!-- Badge Kategori di Kiri Atas -->
                                    <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-black/70 backdrop-blur-md border border-white/15 text-[10px] sm:text-[11px] font-bold text-white tracking-wide">
                                        <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                                        {{ $gallery['category'] }}
                                    </span>

                                    <!-- Ikon Zoom Hint di Kanan Atas -->
                                    <span class="absolute top-3 right-3 w-8 h-8 rounded-full bg-black/60 backdrop-blur-md border border-white/15 text-white/85 group-hover:bg-brand-red group-hover:border-brand-red group-hover:text-white flex items-center justify-center transition-all">
                                        <i class="fa-solid fa-expand text-xs"></i>
                                    </span>
                                </div>

                                <!-- Info Klien di Bawah Foto agar Wajah Tim Tidak Tertutup -->
                                <div class="px-2.5 pt-3 pb-1.5 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <h3 class="text-sm sm:text-base font-extrabold text-white leading-snug truncate group-hover:text-red-300 transition-colors">
                                            {{ $gallery['title'] }}
                                        </h3>
                                        <p class="text-[11px] sm:text-xs text-gray-400 mt-0.5 truncate">
                                            {{ $gallery['subtitle'] }}
                                        </p>
                                    </div>
                                    <span class="w-8 h-8 rounded-xl bg-white/5 border border-white/10 text-gray-300 group-hover:bg-brand-red group-hover:border-brand-red group-hover:text-white flex items-center justify-center shrink-0 transition-colors">
                                        <i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i>
                                    </span>
                                </div>
                            </button>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>

        <!-- Hint Interaksi di Bawah Slider -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 mt-6 flex justify-center">
            <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/5 border border-white/10 text-[11px] sm:text-xs font-medium text-gray-300">
                <i class="fa-solid fa-hand-pointer text-brand-red text-xs"></i>
                <span>Arahkan kursor ke foto untuk berhenti &bull; Klik foto untuk tampilan penuh</span>
            </div>
        </div>

        <!-- Modal Lightbox Preview Foto Galeri -->
        <div id="gallery-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/90 backdrop-blur-sm p-4" role="dialog" aria-modal="true" aria-label="Preview Galeri Klien">
            <div class="relative max-w-4xl w-full bg-neutral-900 rounded-3xl overflow-hidden border border-white/15 shadow-2xl">
                <button type="button" onclick="closeGalleryLightbox()" aria-label="Tutup Preview" class="absolute top-4 right-4 z-20 w-10 h-10 rounded-full bg-black/70 hover:bg-brand-red text-white border border-white/20 flex items-center justify-center transition-colors cursor-pointer">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>

                <button type="button" onclick="navigateGalleryLightbox(-1)" aria-label="Foto Sebelumnya" class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/65 hover:bg-brand-red text-white border border-white/20 flex items-center justify-center transition-colors cursor-pointer">
                    <i class="fa-solid fa-chevron-left text-sm"></i>
                </button>
                <button type="button" onclick="navigateGalleryLightbox(1)" aria-label="Foto Berikutnya" class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/65 hover:bg-brand-red text-white border border-white/20 flex items-center justify-center transition-colors cursor-pointer">
                    <i class="fa-solid fa-chevron-right text-sm"></i>
                </button>

                <div class="bg-black flex items-center justify-center max-h-[75vh] overflow-hidden">
                    <img id="lightbox-img" src="" alt="" class="w-full max-h-[75vh] object-contain">
                </div>

                <div class="p-4 sm:p-5 bg-neutral-950 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <span id="lightbox-category" class="inline-block text-[10px] font-extrabold uppercase tracking-wider text-red-400"></span>
                        <h3 id="lightbox-title" class="text-base sm:text-lg font-extrabold text-white"></h3>
                        <p id="lightbox-subtitle" class="text-xs sm:text-sm text-gray-400"></p>
                    </div>
                    <span id="lightbox-counter" class="text-xs font-bold text-gray-400 shrink-0"></span>
                </div>
            </div>
        </div>

        <script>
            (function () {
                const galleryItems = @json($clientGalleries);
                const modal = document.getElementById('gallery-lightbox');
                const imgEl = document.getElementById('lightbox-img');
                const catEl = document.getElementById('lightbox-category');
                const titleEl = document.getElementById('lightbox-title');
                const subEl = document.getElementById('lightbox-subtitle');
                const counterEl = document.getElementById('lightbox-counter');
                let currentIdx = 0;

                function renderLightbox(idx) {
                    const item = galleryItems[idx];
                    if (!item) return;
                    currentIdx = idx;
                    imgEl.src = item.image;
                    imgEl.alt = item.title + ' - ' + item.subtitle;
                    catEl.textContent = item.category;
                    titleEl.textContent = item.title;
                    subEl.textContent = item.subtitle;
                    counterEl.textContent = `${idx + 1} / ${galleryItems.length}`;
                }

                window.openGalleryLightbox = function (idx) {
                    renderLightbox(idx);
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                };

                window.closeGalleryLightbox = function () {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.body.style.overflow = '';
                };

                window.navigateGalleryLightbox = function (dir) {
                    const nextIdx = (currentIdx + dir + galleryItems.length) % galleryItems.length;
                    renderLightbox(nextIdx);
                };

                if (modal) {
                    modal.addEventListener('click', (e) => {
                        if (e.target === modal) window.closeGalleryLightbox();
                    });
                }

                document.addEventListener('keydown', (e) => {
                    if (!modal || modal.classList.contains('hidden')) return;
                    if (e.key === 'Escape') window.closeGalleryLightbox();
                    if (e.key === 'ArrowLeft') window.navigateGalleryLightbox(-1);
                    if (e.key === 'ArrowRight') window.navigateGalleryLightbox(1);
                });
            })();
        </script>
    </section>


    <!-- ========================================================
         SECTION 6: PAKET ESTIMASI HARGA (BG-WHITE)
         ======================================================== -->
    <section class="py-12 lg:py-16 bg-white text-gray-900 relative overflow-hidden border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-8 lg:mb-10">
                <span class="inline-block px-4 py-1 rounded-full bg-red-50 text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3 border border-red-100">
                    PAKET ESTIMASI
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight">
                    Harga Produksi Kaos Custom
                </h2>
                <div class="mt-4 h-1 w-20 bg-brand-red mx-auto rounded-full"></div>
            </div>

            <!-- 3 Kartu Paket Harga Berdampingan -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-stretch max-w-6xl mx-auto">
                
                <!-- Paket 1: Paket Sersan (Kartu Putih Elegan / Border Halus) -->
                <div class="bg-slate-50/70 rounded-3xl p-8 border border-gray-200 shadow-sm flex flex-col justify-between hover:shadow-xl hover:border-gray-300 transition-all">
                    <div>
                        <div class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Paket Sersan</div>
                        <div class="flex items-baseline gap-1 mb-6">
                            <span class="text-3xl sm:text-4xl font-extrabold text-gray-900">Rp 55.000</span>
                            <span class="text-xs text-gray-500">/ pcs</span>
                        </div>
                        <p class="text-xs text-gray-600 mb-6">Pilihan ekonomis terbaik untuk event skala besar, gathering akbar, &amp; merchandise umum.</p>
                        
                        <div class="space-y-3.5 text-xs text-gray-700 border-t border-gray-200/80 pt-6">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Bahan Cotton Combed 30s Standar</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Sablon Rubber / Plastisol 2 Warna</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Free Packing Plastik Rapi</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Minimal Order 50 pcs</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="mt-8 block w-full py-3.5 rounded-xl bg-white hover:bg-gray-100 text-gray-800 font-bold text-center text-xs tracking-wider uppercase transition-all border border-gray-200 shadow-sm">
                        Konsultasi Paket Sersan
                    </a>
                </div>

                <!-- Paket 2: Paket Komandan (KARTU MERAH POPULER / BEST SELLER MENONJOL) -->
                <div class="bg-gradient-to-br from-red-600 via-brand-red to-red-900 rounded-3xl p-8 text-white relative transform lg:-translate-y-4 border-2 border-red-400/70 flex flex-col justify-between shadow-[0_25px_60px_-15px_rgba(200,16,46,0.55)]">
                    <!-- Subtle Highlight Overlay -->
                    <div class="absolute inset-0 rounded-3xl bg-gradient-to-t from-black/25 via-transparent to-white/10 pointer-events-none"></div>

                    <!-- Badge Populer -->
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 whitespace-nowrap bg-white text-brand-red border-2 border-brand-red text-[11px] font-extrabold uppercase tracking-widest px-4 py-1 rounded-full shadow-lg z-10">
                        BEST SELLER / POPULER
                    </div>

                    <div class="relative z-10">
                        <div class="text-xs font-extrabold text-red-100 uppercase tracking-widest mb-2 mt-1">Paket Komandan</div>
                        <div class="flex items-baseline gap-1 mb-6">
                            <span class="text-3xl sm:text-4xl font-extrabold text-white">Rp 79.000</span>
                            <span class="text-xs text-red-100/80">/ pcs</span>
                        </div>
                        <p class="text-xs text-red-50/90 mb-6 font-medium">Pilihan paling direkomendasikan untuk seragam kantor, event premium, &amp; merchandise eksklusif.</p>
                        
                        <div class="space-y-3.5 text-xs text-white border-t border-white/25 pt-6">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-white text-sm"></i>
                                <span class="font-bold">Bahan Cotton Combed 24s Premium</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-white text-sm"></i>
                                <span class="font-bold">Sablon DTF Full Color / Plastisol HD</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-white text-sm"></i>
                                <span>Free Digital Proofing &amp; Approval Sample</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-white text-sm"></i>
                                <span>Free Polybag Satuan &amp; Sorting Size</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-white text-sm"></i>
                                <span class="font-extrabold text-white">Garansi Tepat Waktu 100%</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="relative z-10 mt-8 block w-full py-4 rounded-xl bg-white hover:bg-red-50 text-brand-red font-extrabold text-center text-xs tracking-wider uppercase shadow-xl transition-all transform hover:-translate-y-0.5">
                        Pesan Paket Komandan Sekarang
                    </a>
                </div>

                <!-- Paket 3: Paket Jenderal (Kartu Putih Elegan / Border Halus) -->
                <div class="bg-slate-50/70 rounded-3xl p-8 border border-gray-200 shadow-sm flex flex-col justify-between hover:shadow-xl hover:border-gray-300 transition-all">
                    <div>
                        <div class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Paket Jenderal</div>
                        <div class="flex items-baseline gap-1 mb-6">
                            <span class="text-3xl sm:text-4xl font-extrabold text-gray-900">Rp 89.000</span>
                            <span class="text-xs text-gray-500">/ pcs</span>
                        </div>
                        <p class="text-xs text-gray-600 mb-6">Kualitas ultra luxury untuk brand apparel premium, seragam VIP korporat, &amp; eksekutif.</p>
                        
                        <div class="space-y-3.5 text-xs text-gray-700 border-t border-gray-200/80 pt-6">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Bahan Cotton Bamboo Super Soft / Heavyweight</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Sablon Discharge / Bordir Komputer Timbul</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Custom Woven Label &amp; Hangtag Eksklusif</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-brand-red text-sm"></i>
                                <span>Garansi Kepuasan &amp; Kualitas Total</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="mt-8 block w-full py-3.5 rounded-xl bg-white hover:bg-gray-100 text-gray-800 font-bold text-center text-xs tracking-wider uppercase transition-all border border-gray-200 shadow-sm">
                        Konsultasi Paket Jenderal
                    </a>
                </div>

            </div>
        </div>
    </section>


    <!-- ========================================================
         SECTION 7: ALUR PRODUKSI TERSTRUKTUR (BG-SLATE-50)
         ======================================================== -->
    @php
        $productionSteps = [
            [
                'num' => '01',
                'icon' => 'fa-comments',
                'title' => 'Konsultasi',
                'desc' => 'Diskusi spesifikasi model, jumlah pesanan, pemilihan kain, & estimasi timeline pengiriman.',
                'output' => 'Gratis Konsultasi & Mockup',
                'highlight' => false,
            ],
            [
                'num' => '02',
                'icon' => 'fa-swatchbook',
                'title' => 'Sampel & Penawaran',
                'desc' => 'Pemberian mockup digital / proofing fisik sampel kain dan invoice penawaran resmi transparan.',
                'output' => 'Sample & Quotation Resmi',
                'highlight' => false,
            ],
            [
                'num' => '03',
                'icon' => 'fa-gears',
                'title' => 'Produksi & QC',
                'desc' => 'Proses potong kain presisi, sablon/bordir, jahit rapi, serta quality control berlapis setiap helai.',
                'output' => 'QC Berlapis Setiap Unit',
                'highlight' => false,
            ],
            [
                'num' => '04',
                'icon' => 'fa-box-open',
                'title' => 'Packing & Distribusi',
                'desc' => 'Penyetrikaan uap, pelipatan rapi, polybag individual tebal, & pengelompokan ukuran tertata.',
                'output' => 'Polybag & Sorting Ukuran',
                'highlight' => false,
            ],
            [
                'num' => '05',
                'icon' => 'fa-truck-fast',
                'title' => 'Pengiriman',
                'desc' => 'Ekspedisi rekanan terpercaya menjamin pesanan tiba tepat waktu di lokasi Anda se-Indonesia.',
                'output' => 'Garansi Tepat Waktu',
                'highlight' => true,
            ],
        ];
    @endphp
    <section class="py-14 lg:py-20 bg-gradient-to-b from-slate-50 via-white to-slate-50 relative overflow-hidden border-t border-gray-100">
        <!-- Dekorasi Background Halus -->
        <div class="pointer-events-none absolute inset-0 opacity-45" style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 24px 24px;"></div>
        <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[560px] h-[220px] bg-red-500/10 blur-3xl rounded-full"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-10 lg:mb-14">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-lightRed border border-red-200/80 text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3.5 shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
                    ALUR PRODUKSI TERSTRUKTUR
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight leading-tight">
                    Alur Produksi Terstruktur, <br><span class="text-brand-red">Hasil Lebih Terjamin</span>
                </h2>
                <div class="mt-4 h-1.5 w-24 bg-gradient-to-r from-transparent via-brand-red to-transparent mx-auto rounded-full"></div>
            </div>

            <!-- 5 Langkah Alur Produksi Terhubung -->
            <div class="relative">
                <!-- Garis Penghubung Gradien Desktop -->
                <div class="hidden lg:block absolute top-[46px] left-[10%] right-[10%] h-0.5 bg-gradient-to-r from-red-200 via-brand-red/50 to-brand-red z-0"></div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 sm:gap-6 relative z-10">
                    @foreach($productionSteps as $step)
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
                                    <p class="text-xs leading-relaxed {{ $step['highlight'] ? 'text-red-100' : 'text-gray-600' }}">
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


    <!-- ========================================================
         SECTION 8: BANNER CTA MERAH KORPORAT (BG-RED-600)
         ======================================================== -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
        <div class="bg-gradient-to-r from-red-700 via-brand-red to-red-600 rounded-3xl shadow-2xl p-8 sm:p-12 lg:p-14 text-white relative overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-8">
            <!-- Ambient Pattern Glow -->
            <div class="absolute -right-20 -top-20 w-80 h-80 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>

            <div class="max-w-2xl text-left relative z-10">
                <span class="inline-block px-3 py-1 rounded-full bg-white/20 text-white text-xs font-extrabold uppercase tracking-wider mb-3">
                    KONSULTASI GRATIS SEKARANG
                </span>
                <h3 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight mb-4">
                    Siap Produksi Kaos Custom untuk Kebutuhan Anda?
                </h3>
                <p class="text-sm sm:text-base text-white/90 leading-relaxed mb-6 font-normal">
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

@endsection
