@extends('layout.frontend')

@section('title', $settings['seo_product_polo_title'] ?? 'Produk Polo Shirt Custom & Bordir Premium - Zipzap Corporation')
@section('meta_description', $settings['seo_product_polo_description'] ??
    'Bikin polo shirt custom partai besar dengan proses produksi cepat, jaminan tepat waktu, dan kualitas bordir premium. Jaminan garansi 100% dari Zipzap Corporation.')
@section('meta_keywords', 'produksi polo shirt custom, konveksi polo shirt, vendor polo shirt, bikin wangki bordir, polo shirt seragam')

@push('meta')
@php
    $currentUrl = url()->current();
    $itemListElements = [];
    foreach($products as $index => $item) {
        $itemListElements[] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'url' => route('product.show', [$category->slug ?? 'polo-shirt', $item->slug]),
            'name' => strip_tags($item->title)
        ];
    }
    $schemaPolo = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'CollectionPage',
                '@id' => $currentUrl . '#webpage',
                'url' => $currentUrl,
                'name' => 'Katalog Produksi ' . ($category->name ?? 'Polo Shirt') . ' - Konveksi Jakarta',
                'keywords' => 'produksi polo shirt custom, konveksi polo shirt, bordir polo shirt, vendor polo shirt',
                'isPartOf' => [ '@id' => 'https://konveksijakarta.co.id/#website' ],
                'mainEntity' => [ '@id' => $currentUrl . '#itemlist' ]
            ],
            [
                '@type' => 'ItemList',
                '@id' => $currentUrl . '#itemlist',
                'itemListElement' => $itemListElements
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
@endphp
<script type="application/ld+json">
{!! $schemaPolo !!}
</script>
@endpush

@push('css')
<style>
    @keyframes poloMarqueeLeft {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .animate-polo-marquee {
        display: flex;
        width: max-content;
        animation: poloMarqueeLeft 24s linear infinite;
        will-change: transform;
    }
    .animate-polo-marquee:hover {
        animation-play-state: paused;
    }
</style>
@endpush

@section('content')
@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waDefaultMessage = urlencode('Halo PT ZIPZAP GARMENT, saya ingin konsultasi pemesanan polo shirt korporat skala besar.');
    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . $waDefaultMessage;

    // Client logos for Hero Trust Bar
    $clientList = [
        (object)['name' => 'BCA', 'logo' => 'clients/1jL6tWKdGTvZLbvypenUW3dlOatbiWIF0rzGzcN0.webp'],
        (object)['name' => 'Mandiri', 'logo' => 'clients/GrmCtZgaTGdhmIG5SCS70uJS2VNJIaFXt8g7JuVg.webp'],
        (object)['name' => 'Shopee', 'logo' => 'clients/ZC79MBWCgghkSpJo1pShnyvFt5OgogMBCxssl4ab.webp'],
        (object)['name' => 'Benyu', 'logo' => 'clients/kia1fzKWskcKaWCOIaB7vwxQ05fIgoIgpVtvrb58.webp'],
        (object)['name' => 'Astra', 'logo' => 'clients/vEyum4dvRtxD9vjVG64L51nRMzVdnlpylAGGQmh2.webp'],
        (object)['name' => 'HP', 'logo' => 'clients/pYfl021FliFZ9GVT1xFQ9kIsl0xZgFOCwiIRkQFC.webp'],
        (object)['name' => 'PLN', 'logo' => 'clients/pln.webp'],
        (object)['name' => 'Adaro', 'logo' => 'clients/Zl6nRhF00o4rsDtREFp8NjWBWCeDwQCcCj3vMnFm.webp'],
    ];
@endphp

    <!-- ========================================================
         SECTION 1: HERO SECTION FULL-BLEED (2 LAPISAN)
         Sesuai visual referensi: Background Workshop Gelap + Polo Timbul 3D di Depan
         ======================================================== -->
    <section class="relative w-full min-h-[85vh] lg:min-h-[750px] xl:min-h-[780px] flex items-center overflow-hidden bg-neutral-950 pt-28 pb-16 lg:py-32">
        
        <!-- Lapisan 1: Background Utama Full-Bleed (Workshop Gelap & Lampu Neon Merah) -->
        <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            <img src="/storage/site-assets/polo-hero-workshop-bg.jpg"
                 onerror="this.onerror=null;this.src='{{ asset('storage/site-assets/polo-hero-workshop-bg.jpg') }}';"
                 alt="Workshop Produksi Polo PT ZIPZAP GARMENT"
                 class="w-full h-full object-cover object-center scale-102"
                 fetchpriority="high" decoding="async">
            
            <!-- Overlay gradasi gelap-merah halus merata -->
            <div class="absolute inset-0 bg-gradient-to-r from-neutral-950/95 via-neutral-950/75 to-neutral-950/30 pointer-events-none"></div>

            <!-- Gradasi lembut di tepi bawah agar memudar halus ke section berikutnya -->
            <div class="absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-neutral-950 via-neutral-950/60 to-transparent pointer-events-none"></div>
        </div>

        <!-- Lapisan 2: Polo Timbul 3D di Depan (Dinaikkan Lebih Tinggi & Bersih Tanpa Bar Merah) -->
        <div class="absolute right-0 bottom-4 sm:bottom-6 lg:bottom-10 xl:bottom-12 w-full sm:w-4/5 md:w-3/5 lg:w-[48%] xl:w-[48%] h-[88%] sm:h-[94%] lg:h-full flex items-end justify-center lg:justify-end z-10 pointer-events-none overflow-hidden">
            <img src="/storage/site-assets/polo-hero-cutout.png?v=2"
                 onerror="this.onerror=null;this.src='{{ asset('storage/site-assets/polo-hero-cutout.png') }}?v=2';"
                 alt="Model Polo Shirt 3D PT ZIPZAP GARMENT"
                 class="h-full w-auto max-h-[660px] lg:max-h-[720px] xl:max-h-[760px] object-contain object-bottom drop-shadow-[0_20px_45px_rgba(0,0,0,0.95)] filter contrast-[1.06] brightness-[1.03] transform -translate-y-2 lg:-translate-y-6"
                 fetchpriority="high" decoding="async">
        </div>

        <!-- Lapisan 3: Konten Sisi Kiri (Lebar, Megah & Proporsional Persis Beranda) -->
        <div class="w-full max-w-[1536px] mx-auto px-6 sm:px-8 lg:px-12 xl:px-14 relative z-20">
            <div class="w-full lg:w-[68%] xl:w-[65%] text-left">
                
                <!-- Badge PREMIUM SERIES -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-md bg-brand-red text-white text-[11px] sm:text-xs font-extrabold uppercase tracking-widest mb-5 shadow-red-glow">
                    <span>PREMIUM SERIES</span>
                </div>

                <!-- Headline Utama (Megah & Lapang Persis Beranda - 4.2rem) -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-[4.2rem] font-black text-white leading-[1.08] tracking-tight mb-6">
                    Produksi <span class="text-brand-red">Polo Shirt</span> Skala <br class="hidden sm:inline">
                    <span class="text-brand-red">Besar</span> untuk Seragam <br class="hidden sm:inline">
                    Kantor &amp; Brand
                </h1>

                <!-- Deskripsi Singkat (Lega & Jelas) -->
                <p class="text-base sm:text-lg lg:text-xl text-gray-200 leading-relaxed max-w-2xl lg:max-w-3xl mb-8 font-normal">
                    Tingkatkan wibawa tim dan brand Anda dengan polo shirt berkualitas tinggi. Potongan presisi, bahan anti-gerah, dan bordir komputer yang super tajam.
                </p>

                <!-- 2 Tombol CTA Sesuai Referensi Gambar -->
                <div class="flex flex-wrap items-center gap-4 sm:gap-5 mb-10">
                    <a href="{{ $waUrl }}" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2.5 px-8 py-3.5 sm:py-4 rounded-full bg-brand-red hover:bg-red-700 text-white font-extrabold text-xs sm:text-sm tracking-wide shadow-red-glow transition-all transform hover:-translate-y-0.5">
                        <span>Konsultasi Desain Gratis</span>
                        <span class="text-base leading-none">&rarr;</span>
                    </a>

                    <a href="#pricelist" 
                       class="inline-flex items-center gap-2 px-7 py-3.5 sm:py-4 rounded-full bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm tracking-wide border border-white/20 transition-all">
                        <span>Lihat Pricelist</span>
                    </a>
                </div>

                <!-- Klien Kami + Dark Glass Floating Marquee Pill (Lebar & Elegan Sesuai Beranda) -->
                <div>
                    <p class="text-[11px] sm:text-xs uppercase tracking-widest text-gray-400 font-bold mb-3">
                        Klien yang Mempercayai Kami
                    </p>
                    
                    <!-- Floating Pill Box Container (Lebih Lebar max-w-2xl / xl:max-w-3xl) -->
                    <div class="relative w-full max-w-2xl xl:max-w-3xl rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md px-4 py-2.5 overflow-hidden shadow-lg">
                        <!-- Left & Right Fade Shadows -->
                        <div class="absolute left-0 top-0 bottom-0 w-8 bg-gradient-to-r from-neutral-900/90 to-transparent z-10 pointer-events-none"></div>
                        <div class="absolute right-0 top-0 bottom-0 w-8 bg-gradient-to-l from-neutral-900/90 to-transparent z-10 pointer-events-none"></div>

                        <div class="animate-polo-marquee items-center">
                            {{-- Set 1 --}}
                            <div class="flex items-center gap-7 shrink-0 pr-7">
                                @foreach($clientList as $client)
                                    @php
                                        $logoUrl = Str::startsWith($client->logo, ['http://', 'https://']) 
                                            ? $client->logo 
                                            : asset('storage/' . $client->logo);
                                    @endphp
                                    <div class="h-6 flex items-center justify-center shrink-0">
                                        <img src="{{ $logoUrl }}" 
                                             alt="{{ $client->name }}" 
                                             class="h-5 sm:h-6 w-auto max-w-[90px] object-contain opacity-80 filter brightness-200 grayscale hover:grayscale-0 hover:opacity-100 transition-all duration-300"
                                             loading="lazy">
                                    </div>
                                @endforeach
                            </div>
                            {{-- Set 2 (Seamless Loop) --}}
                            <div class="flex items-center gap-7 shrink-0 pr-7" aria-hidden="true">
                                @foreach($clientList as $client)
                                    @php
                                        $logoUrl = Str::startsWith($client->logo, ['http://', 'https://']) 
                                            ? $client->logo 
                                            : asset('storage/' . $client->logo);
                                    @endphp
                                    <div class="h-6 flex items-center justify-center shrink-0">
                                        <img src="{{ $logoUrl }}" 
                                             alt="{{ $client->name }}" 
                                             class="h-5 sm:h-6 w-auto max-w-[90px] object-contain opacity-80 filter brightness-200 grayscale hover:grayscale-0 hover:opacity-100 transition-all duration-300"
                                             loading="lazy">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ========================================================
         SECTION 2: PILIHAN MODEL POLO TERBAIK (BG-WHITE)
         ======================================================== -->
    @php
        $poloModels = [
            [
                'num' => '01',
                'title' => 'Polo Klasik',
                'tag' => 'Best Seller',
                'tag_dark' => false,
                'spec' => 'Placket 2–3 Kancing',
                'image' => asset('storage/site-assets/model-polo-klasik.jpg'),
                'desc' => 'Untuk acara semi-formal & promosi, placket standar 2–3 kancing, rib kerah warna senada.',
                'wa_text' => 'Halo PT ZIPZAP GARMENT, saya tertarik memesan Polo Klasik.',
            ],
            [
                'num' => '02',
                'title' => 'Polo Raglan',
                'tag' => 'Two-Tone Cut',
                'tag_dark' => true,
                'spec' => 'Potongan Serong',
                'image' => asset('storage/site-assets/model-polo-raglan.jpg'),
                'desc' => 'Potongan serong dari kerah ke ketiak, variasi dua warna aktif berkesan dinamis & modern.',
                'wa_text' => 'Halo PT ZIPZAP GARMENT, saya tertarik memesan Polo Raglan.',
            ],
            [
                'num' => '03',
                'title' => 'Polo Kombinasi',
                'tag' => 'Custom Warna',
                'tag_dark' => false,
                'spec' => '2–3 Warna Identitas',
                'image' => asset('storage/site-assets/model-polo-kombinasi.jpg'),
                'desc' => 'Perpaduan 2–3 warna custom, list kancing senada, aksen modern untuk identitas perusahaan.',
                'wa_text' => 'Halo PT ZIPZAP GARMENT, saya tertarik memesan Polo Kombinasi.',
            ],
            [
                'num' => '04',
                'title' => 'Polo Sport',
                'tag' => 'Active Wear',
                'tag_dark' => true,
                'spec' => 'Panel Samping Atletis',
                'image' => asset('storage/site-assets/model-polo-sport.jpg'),
                'desc' => 'Desain sporty dengan aksen panel samping, bahan dryfit/lacoste sport adem & elastis.',
                'wa_text' => 'Halo PT ZIPZAP GARMENT, saya tertarik memesan Polo Sport.',
            ],
            [
                'num' => '05',
                'title' => 'Polo Panjang',
                'tag' => 'Full Sleeve',
                'tag_dark' => false,
                'spec' => 'Manset Rib Rapi',
                'image' => asset('storage/site-assets/model-polo-panjang.jpg'),
                'desc' => 'Polo shirt lengan panjang premium, proteksi cuaca, cocok untuk lapangan & seragam hijabi.',
                'wa_text' => 'Halo PT ZIPZAP GARMENT, saya tertarik memesan Polo Lengan Panjang.',
            ],
        ];
    @endphp
    <section class="py-14 lg:py-20 bg-gradient-to-b from-white via-slate-50/60 to-white relative overflow-hidden">
        <!-- Dekorasi Ambient Halus -->
        <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[560px] h-[220px] bg-red-500/5 blur-3xl rounded-full"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <!-- Header Section -->
            <div class="text-center max-w-3xl mx-auto mb-10 lg:mb-12">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-lightRed text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3.5 border border-red-200/80 shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
                    KATALOG MODEL
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight leading-tight">
                    Berbagai Pilihan <span class="text-brand-red">Model Polo Terbaik</span>
                </h2>
                <div class="mt-4 h-1.5 w-24 bg-gradient-to-r from-transparent via-brand-red to-transparent mx-auto rounded-full"></div>
            </div>

            <!-- Grid 5 Model Polo Shirt -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 sm:gap-6">
                @foreach($poloModels as $model)
                    <div class="group bg-white rounded-3xl overflow-hidden border border-gray-200/90 shadow-card hover:shadow-2xl hover:border-red-200 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <!-- Bar Aksen Gradien Atas -->
                            <div class="h-1 w-full bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>

                            <!-- Area Visual Studio Polo -->
                            <div class="relative aspect-[4/5] bg-[#f6f6f6] overflow-hidden">
                                <img src="{{ $model['image'] }}"
                                     alt="{{ $model['title'] }}"
                                     class="w-full h-full object-cover object-center scale-[1.03] group-hover:scale-110 transition-transform duration-500"
                                     loading="lazy"
                                     decoding="async">

                                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-black/10 to-transparent"></div>

                                <!-- Tag Fitur di Kiri Atas -->
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider shadow-sm {{ $model['tag_dark'] ? 'bg-neutral-900 text-white' : 'bg-brand-red text-white' }}">
                                    {{ $model['tag'] }}
                                </span>

                                <!-- Nomor Model di Kanan Atas -->
                                <span class="absolute top-3 right-3 w-7 h-7 rounded-full bg-white/90 backdrop-blur-xs border border-gray-200/80 text-[10px] font-extrabold text-gray-700 flex items-center justify-center shadow-xs">
                                    {{ $model['num'] }}
                                </span>
                            </div>

                            <div class="p-4 sm:p-5 pb-3">
                                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-brand-red uppercase tracking-wider">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                                    {{ $model['spec'] }}
                                </span>
                                <h3 class="mt-1 text-base sm:text-lg font-extrabold text-gray-900 group-hover:text-brand-red transition-colors">
                                    {{ $model['title'] }}
                                </h3>
                                <p class="mt-1.5 text-xs text-gray-600 leading-relaxed">
                                    {{ $model['desc'] }}
                                </p>
                            </div>
                        </div>

                        <div class="px-4 sm:px-5 pb-4 sm:pb-5 pt-2">
                            <a href="{{ $waUrl }}&text={{ urlencode($model['wa_text']) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl bg-slate-100 group-hover:bg-gradient-to-r group-hover:from-brand-red group-hover:to-brand-darkRed text-gray-800 group-hover:text-white text-xs font-extrabold transition-all shadow-xs group-hover:shadow-red-soft">
                                <span>Pilih Model</span>
                                <i class="fa-solid fa-arrow-right text-[11px] group-hover:translate-x-0.5 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    <!-- ========================================================
         SECTION 3: MATERIAL TERBAIK (HITAM CAMPUR MERAH)
         Sesuai visual referensi: Spesialisasi Material + 4 Kartu Kain Pique/Lacoste
         ======================================================== -->
    <section class="py-12 lg:py-16 relative overflow-hidden text-white"
             style="background: radial-gradient(circle at 65% 45%, rgba(185, 28, 28, 0.22) 0%, rgba(10, 10, 10, 0.98) 65%), #0a0a0a;">
        
        <!-- Ambient Red Glow Spheres -->
        <div class="absolute -top-32 right-1/4 w-[500px] h-[500px] bg-red-600/20 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-32 left-10 w-[500px] h-[500px] bg-red-900/25 rounded-full blur-[140px] pointer-events-none"></div>
        <div class="absolute inset-0 bg-dot-pattern opacity-10 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                
                <!-- Kolom Kiri: Headline & Penjelasan Sesuai Gambar Referensi -->
                <div class="lg:col-span-4 text-left">
                    <span class="inline-block px-3.5 py-1 rounded-full bg-red-500/15 border border-red-500/30 text-red-400 text-xs font-extrabold tracking-wider uppercase mb-4 shadow-sm">
                        Spesialisasi
                    </span>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-[1.15] tracking-tight mb-4">
                        Material Terbaik<br>
                        untuk <span class="text-brand-red italic">Kenyamanan</span><br>
                        <span class="text-brand-red italic">Maksimal</span>
                    </h2>
                    <p class="text-sm sm:text-base text-gray-300 leading-relaxed font-normal max-w-sm">
                        Tingkatkan wibawa tim dan brand Anda dengan polo shirt berkualitas dan bordir tajam.
                    </p>
                </div>

                <!-- Kolom Kanan: 4 Kartu Kain Pique & Lacoste (Putih Campur Merah) -->
                @php
                    $poloMaterials = [
                        [
                            'title' => 'Lacoste CVC',
                            'image' => 'storage/site-assets/kain-pe-soft.webp',
                            'alt' => 'Lacoste CVC',
                            'img_class' => 'filter contrast-105',
                            'desc' => 'Tekstur heksagonal lembut &amp; sejuk.',
                            'badge' => 'Adem',
                        ],
                        [
                            'title' => 'Lacoste Cotton',
                            'image' => 'storage/site-assets/kain-cotton-combed.webp',
                            'alt' => 'Lacoste Cotton',
                            'img_class' => 'filter contrast-115',
                            'desc' => '100% serat katun serap keringat.',
                            'badge' => 'Tidak Menyusut',
                        ],
                        [
                            'title' => 'Lacoste Pique',
                            'image' => 'storage/site-assets/bahan lacoste pique.webp',
                            'alt' => 'Lacoste Pique',
                            'img_class' => '',
                            'desc' => 'Pori kokoh khas polo korporat.',
                            'badge' => 'Alami',
                        ],
                        [
                            'title' => 'Polyester',
                            'image' => 'storage/site-assets/kain-cotton-bamboo.webp',
                            'alt' => 'Polyester Dryfit',
                            'img_class' => 'filter brightness-105',
                            'desc' => 'Cepat kering &amp; tahan cuci awet.',
                            'badge' => 'Praktis',
                        ],
                    ];
                @endphp
                <div class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-5">
                    @foreach($poloMaterials as $material)
                        <div class="relative overflow-hidden bg-gradient-to-b from-white via-white to-red-50/70 rounded-2xl p-4 pt-5 border border-red-200/80 shadow-xl flex flex-col justify-between hover:-translate-y-1.5 hover:border-brand-red hover:shadow-red-glow transition-all duration-300 group">
                            <!-- Aksen Strip Merah Atas -->
                            <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-brand-red via-red-500 to-brand-darkRed"></div>

                            <div>
                                <div class="w-full aspect-square rounded-xl overflow-hidden mb-3.5 bg-red-50/60 border border-red-100 shadow-inner">
                                    <img src="{{ asset($material['image']) }}"
                                         alt="{{ $material['alt'] }}"
                                         class="w-full h-full object-cover {{ $material['img_class'] }} group-hover:scale-105 transition-transform duration-500"
                                         loading="lazy">
                                </div>
                                <h4 class="text-sm font-extrabold text-gray-900 group-hover:text-brand-red transition-colors mb-1">
                                    {{ $material['title'] }}
                                </h4>
                                <p class="text-[11px] text-gray-600 leading-snug mb-3">
                                    {!! $material['desc'] !!}
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 w-fit px-2.5 py-0.5 rounded-full bg-brand-red text-white text-[10px] font-bold uppercase tracking-wider shadow-sm">
                                {{ $material['badge'] }}
                            </span>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </section>


    <!-- ========================================================
         SECTION 4: DETAIL YANG MEMBUAT ANDA BERBEDA (BG-WHITE)
         Sesuai visual referensi: Kelebihan Bordir & Sablon (5 Feature Cards)
         ======================================================== -->
    <section class="py-12 lg:py-16 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-8 lg:mb-10">
                <span class="inline-block px-3.5 py-1 rounded-full bg-red-50 text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3">
                    Kelebihan Bordir &amp; Sablon
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight">
                    Detail yang Membuat Anda Berbeda
                </h2>
                <div class="mt-4 h-1 w-20 bg-brand-red mx-auto rounded-full"></div>
            </div>

            <!-- 5 Kartu Detail Sesuai Gambar Referensi -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-5">
                
                <!-- Detail 1: Bordir Komputer Padat -->
                <div class="bg-neutral-900 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group">
                    <div class="aspect-[4/3] bg-red-800 relative overflow-hidden flex items-center justify-center p-3">
                        <img src="{{ asset('storage/site-assets/sablon-bordir.jpeg') }}" 
                             alt="Bordir Komputer Padat" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                    </div>
                    <div class="p-3.5 bg-neutral-950 text-left">
                        <h4 class="text-xs sm:text-sm font-bold text-white mb-1">Bordir Komputer Padat</h4>
                        <p class="text-[11px] text-gray-400 leading-snug">Jarum multi-head presisi tinggi tanpa benang rontok.</p>
                    </div>
                </div>

                <!-- Detail 2: Sablon Premium -->
                <div class="bg-neutral-900 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group">
                    <div class="aspect-[4/3] bg-neutral-900 relative overflow-hidden flex items-center justify-center p-3">
                        <img src="{{ asset('storage/site-assets/sablon-dtf.jpeg') }}" 
                             alt="Sablon Premium" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                    </div>
                    <div class="p-3.5 bg-neutral-950 text-left">
                        <h4 class="text-xs sm:text-sm font-bold text-white mb-1">Sablon Premium</h4>
                        <p class="text-[11px] text-gray-400 leading-snug">DTF &amp; Plastisol HD lentur dan tahan retak cuci.</p>
                    </div>
                </div>

                <!-- Detail 3: Detail Kancing Custom -->
                <div class="bg-neutral-900 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group">
                    <div class="aspect-[4/3] bg-red-900 relative overflow-hidden flex items-center justify-center p-3">
                        <img src="{{ asset('storage/site-assets/model-polo-klasik.jpg') }}" 
                             alt="Detail Kancing Custom" 
                             class="w-full h-full object-cover object-top group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                    </div>
                    <div class="p-3.5 bg-neutral-950 text-left">
                        <h4 class="text-xs sm:text-sm font-bold text-white mb-1">Detail Kancing Custom</h4>
                        <p class="text-[11px] text-gray-400 leading-snug">Kancing kokoh 2-3 lubang opsi ukir logo brand.</p>
                    </div>
                </div>

                <!-- Detail 4: Jahitan Double Stitch -->
                <div class="bg-neutral-900 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group">
                    <div class="aspect-[4/3] bg-neutral-800 relative overflow-hidden flex items-center justify-center p-3">
                        <img src="{{ asset('storage/site-assets/sablon-plastisol.jpeg') }}" 
                             alt="Jahitan Double Stitch" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                    </div>
                    <div class="p-3.5 bg-neutral-950 text-left">
                        <h4 class="text-xs sm:text-sm font-bold text-white mb-1">Jahitan Double Stitch</h4>
                        <p class="text-[11px] text-gray-400 leading-snug">Jahitan rantai pundak ganda tidak mudah sobek.</p>
                    </div>
                </div>

                <!-- Detail 5: Kerah Anti-Melipat -->
                <div class="bg-neutral-900 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group col-span-2 sm:col-span-1">
                    <div class="aspect-[4/3] bg-red-800 relative overflow-hidden flex items-center justify-center p-3">
                        <img src="{{ asset('storage/site-assets/model-polo-panjang.jpg') }}" 
                             alt="Kerah Anti-Melipat" 
                             class="w-full h-full object-cover object-top group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                    </div>
                    <div class="p-3.5 bg-neutral-950 text-left">
                        <h4 class="text-xs sm:text-sm font-bold text-white mb-1">Kerah Anti-Melipat</h4>
                        <p class="text-[11px] text-gray-400 leading-snug">Rajutan kerah tebal kencang bebas keriting/kusut.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- ========================================================
         SECTION 5: ALUR PRODUKSI TERSTRUKTUR (BG-SLATE-50)
         ======================================================== -->
    @php
        $poloProductionSteps = [
            [
                'num' => '01',
                'icon' => 'fa-comments',
                'title' => 'Konsultasi & Desain',
                'desc' => 'Diskusi model kerah, warna kain, posisi bordir logo, & approval mockup digital.',
                'output' => 'Gratis Mockup & Warna',
                'highlight' => false,
            ],
            [
                'num' => '02',
                'icon' => 'fa-file-signature',
                'title' => 'Estimasi & Kontrak',
                'desc' => 'Penawaran invoice transparan, sample proofing fisik kain, & kepastian timeline.',
                'output' => 'Sample Kain & Quotation',
                'highlight' => false,
            ],
            [
                'num' => '03',
                'icon' => 'fa-gears',
                'title' => 'Proses Produksi Massal',
                'desc' => 'Cutting kain presisi, bordir komputer multi-head otomatis, serta jahit standar distro.',
                'output' => 'Bordir Multi-Head Presisi',
                'highlight' => false,
            ],
            [
                'num' => '04',
                'icon' => 'fa-clipboard-check',
                'title' => 'Quality Control Ketat',
                'desc' => 'Pembersihan sisa benang, inspeksi jahitan, setrika uap, & polybag packing rapi.',
                'output' => 'Inspeksi & Polybag Rapi',
                'highlight' => false,
            ],
            [
                'num' => '05',
                'icon' => 'fa-truck-fast',
                'title' => 'Pengiriman Aman',
                'desc' => 'Ekspedisi terpercaya menjamin pesanan tiba tepat waktu di lokasi kantor Anda.',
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
                    @foreach($poloProductionSteps as $step)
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
         SECTION 6: BEBERAPA HASIL PRODUKSI KAMI (BG-WHITE)
         Sesuai visual referensi: 5 Foto Portofolio Polo Shirt Klien
         ======================================================== -->
    <section class="py-12 lg:py-16 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-8 lg:mb-10">
                <span class="inline-block px-4 py-1 rounded-full bg-red-50 text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3 border border-red-100">
                    GALERI POLO KLIEN
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight">
                    Beberapa Hasil Produksi Kami
                </h2>
                <div class="mt-4 h-1 w-20 bg-brand-red mx-auto rounded-full"></div>
            </div>

            <!-- Grid 5 Kolom Foto Portofolio Polo Shirt Klien -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-6">
                
                <div class="rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group aspect-[4/5] bg-gray-100 relative">
                    <img src="{{ asset('storage/site-assets/polo1.webp') }}" 
                         alt="Polo Shirt Korporat" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                         loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                        <span class="text-xs font-bold text-white">Polo Korporat PT Wika</span>
                    </div>
                </div>

                <div class="rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group aspect-[4/5] bg-gray-100 relative">
                    <img src="{{ asset('storage/site-assets/kaos acara matari.webp') }}" 
                         alt="Polo Seragam Event" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                         loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                        <span class="text-xs font-bold text-white">Polo Acara Matari</span>
                    </div>
                </div>

                <div class="rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group aspect-[4/5] bg-gray-100 relative">
                    <img src="{{ asset('storage/site-assets/zipzap produksi kaos custom.jpeg') }}" 
                         alt="Workshop Produksi Polo Zipzap" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                         loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                        <span class="text-xs font-bold text-white">Produksi Massal Polo Zipzap</span>
                    </div>
                </div>

                <div class="rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group aspect-[4/5] bg-gray-100 relative">
                    <img src="{{ asset('storage/site-assets/kaos event jict.webp') }}" 
                         alt="Polo Event Perusahaan JICT" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                         loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                        <span class="text-xs font-bold text-white">Polo Karyawan JICT</span>
                    </div>
                </div>

                <div class="rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group aspect-[4/5] bg-gray-100 relative col-span-2 sm:col-span-1">
                    <img src="{{ asset('storage/site-assets/kaos gathering labiru tour.webp') }}" 
                         alt="Polo Gathering Perusahaan" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                         loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                        <span class="text-xs font-bold text-white">Polo Gathering Komunitas</span>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- ========================================================
         SECTION 7: HARGA PRODUKSI POLO SHIRT (DARK STUDIO)
         Sesuai visual referensi: Paket Standar, Paket Populer (Paling Banyak Dipesan), Paket Eksklusif
         ======================================================== -->
    <section id="pricelist" class="py-12 lg:py-16 bg-neutral-950 text-white relative overflow-hidden">
        <!-- Ambient Red Glow -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-red-600/15 rounded-full blur-[130px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-8 lg:mb-10">
                <span class="inline-block px-3.5 py-1 rounded-full bg-white/10 border border-white/20 text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3">
                    PAKET ESTIMASI
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">
                    Harga Produksi <span class="text-brand-red">Polo Shirt</span>
                </h2>
                <div class="mt-4 h-1 w-20 bg-brand-red mx-auto rounded-full"></div>
            </div>

            <!-- 3 Kartu Paket Harga Berdampingan -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-stretch max-w-6xl mx-auto">
                
                <!-- Paket 1: Paket Standar -->
                <div class="bg-neutral-900 rounded-3xl p-8 border border-white/10 shadow-xl flex flex-col justify-between hover:border-gray-600 transition-all">
                    <div>
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Paket Standar</div>
                        <div class="flex items-baseline gap-1 mb-3">
                            <span class="text-3xl sm:text-4xl font-extrabold text-white">Rp 79.000</span>
                            <span class="text-xs text-gray-400">/ pcs</span>
                        </div>
                        <p class="text-xs text-gray-400 mb-6 font-medium">Untuk event &amp; promosi</p>
                        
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
                <div class="bg-gradient-to-br from-red-600 via-brand-red to-red-900 rounded-3xl p-8 text-white relative transform lg:-translate-y-4 border-2 border-red-400/70 flex flex-col justify-between shadow-[0_25px_60px_-15px_rgba(200,16,46,0.65)]">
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
                        <p class="text-xs text-red-50/90 mb-6 font-medium">Lacoste premium, kancing custom, bordir 2 titik</p>
                        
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
                <div class="bg-neutral-900 rounded-3xl p-8 border border-white/10 shadow-xl flex flex-col justify-between hover:border-gray-600 transition-all">
                    <div>
                        <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Paket Eksklusif</div>
                        <div class="flex items-baseline gap-1 mb-3">
                            <span class="text-3xl sm:text-4xl font-extrabold text-white">Rp 135.000</span>
                            <span class="text-xs text-gray-400">/ pcs</span>
                        </div>
                        <p class="text-xs text-gray-400 mb-6 font-medium">Untuk kebutuhan brand &amp; korporat eksekutif</p>
                        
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


    <!-- ========================================================
         SECTION 8: PERTANYAAN YANG SERING DIAJUKAN (FAQ ACCORDION)
         ======================================================== -->
    @php
        $poloFaqs = [
            [
                'id' => 1,
                'tag' => 'Minimum Order',
                'icon' => 'fa-box-open',
                'question' => 'Berapa minimal order pembuatan polo shirt custom?',
                'answer' => 'Minimal pemesanan standar mulai dari 30 pcs untuk polo shirt custom bordir maupun sablon. Anda bebas mengombinasikan berbagai ukuran (S, M, L, XL, hingga XXL+) dalam satu kali pemesanan.',
            ],
            [
                'id' => 2,
                'tag' => 'Garansi Produk',
                'icon' => 'fa-shield-halved',
                'question' => 'Apakah ada garansi jika terdapat cacat produksi atau luntur?',
                'answer' => 'Kami memberikan garansi 100% perbaikan atau ganti baru apabila ditemukan cacat jahitan, bordir tidak sesuai mockup yang disetujui, atau bahan mengalami kerusakan dari pihak produksi.',
            ],
            [
                'id' => 3,
                'tag' => 'Estimasi Waktu',
                'icon' => 'fa-clock',
                'question' => 'Berapa lama waktu pengerjaan produksi polo shirt?',
                'answer' => 'Rata-rata waktu produksi berkisar antara 7 hingga 12 hari kerja tergantung jumlah pesanan dan tingkat kerumitan bordir/kombinasi warna. Untuk kebutuhan mendesak, tersedia opsi jalur prioritas.',
            ],
            [
                'id' => 4,
                'tag' => 'Desain & Sampel',
                'icon' => 'fa-swatchbook',
                'question' => 'Apakah tersedia mockup desain dan konsultasi bahan gratis?',
                'answer' => 'Ya! Tim desainer kami siap membuatkan mockup digital secara gratis dan membantu memilihkan material terbaik seperti Lacoste CVC, Cotton Pique, atau Lacoste Cotton sesuai anggaran perusahaan.',
            ],
            [
                'id' => 5,
                'tag' => 'Pengiriman',
                'icon' => 'fa-truck-fast',
                'question' => 'Bagaimana pengiriman pesanan untuk area Jabodetabek dan luar kota?',
                'answer' => 'Untuk wilayah Jabodetabek kami melayani pengantaran langsung menggunakan armada konveksi. Untuk luar kota hingga seluruh Indonesia, kami bekerja sama dengan ekspedisi kargo darat, laut, dan udara terpercaya.',
            ],
        ];
    @endphp
    <section id="faq-polo" class="py-14 lg:py-20 bg-gradient-to-b from-slate-50/80 via-white to-white relative overflow-hidden border-t border-gray-100" 
             x-data="{ activeFaq: 1 }">
        <!-- Dekorasi Background Halus -->
        <div class="pointer-events-none absolute -top-24 right-0 w-[420px] h-[240px] bg-red-500/5 blur-3xl rounded-full"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <div class="text-center max-w-3xl mx-auto mb-10 lg:mb-12">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-lightRed border border-red-200/80 text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3.5 shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-red animate-pulse"></span>
                    FAQ POLO SHIRT
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight leading-tight">
                    Pertanyaan yang <span class="text-brand-red">Sering Diajukan</span>
                </h2>
                <div class="mt-4 h-1.5 w-24 bg-gradient-to-r from-transparent via-brand-red to-transparent mx-auto rounded-full"></div>
            </div>

            <!-- Split Layout: Kartu Bantuan Cepat (Kiri) + Accordion Interaktif (Kanan) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-8 items-start">
                
                <!-- Kolom Kiri: Kartu Dukungan Konsultasi -->
                <div class="lg:col-span-4 bg-gradient-to-br from-neutral-900 via-neutral-950 to-brand-darkRed text-white rounded-3xl p-6 sm:p-7 shadow-xl border border-white/10 relative overflow-hidden">
                    <div class="pointer-events-none absolute inset-0 opacity-15" style="background-image: radial-gradient(rgba(255,255,255,0.4) 1px, transparent 1px); background-size: 18px 18px;"></div>
                    <div class="pointer-events-none absolute -bottom-16 -right-16 w-48 h-48 rounded-full bg-brand-red/25 blur-2xl"></div>

                    <div class="relative z-10">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-red to-brand-darkRed text-white flex items-center justify-center text-lg shadow-red-glow mb-5">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <span class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-red-300 block">KONSULTASI LANGSUNG</span>
                        <h3 class="mt-1.5 text-xl sm:text-2xl font-extrabold leading-snug">
                            Masih Ada Pertanyaan Lain?
                        </h3>
                        <p class="mt-2.5 text-xs sm:text-sm text-gray-300 leading-relaxed">
                            Tim konsultan konveksi kami siap membantu rekomendasi bahan Lacoste, estimasi titik bordir, hingga penawaran resmi.
                        </p>

                        <div class="mt-5 space-y-2.5 pt-5 border-t border-white/15 text-xs text-gray-200">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-red-400"></i>
                                <span>Gratis konsultasi &amp; mockup desain</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-red-400"></i>
                                <span>Bisa kirim sampel fisik kain</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-circle-check text-red-400"></i>
                                <span>Dukungan administrasi &amp; faktur B2B</span>
                            </div>
                        </div>

                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                           class="mt-6 w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-white hover:bg-red-50 text-brand-red font-extrabold text-xs sm:text-sm shadow-lg transition-all hover:-translate-y-0.5">
                            <i class="fa-brands fa-whatsapp text-green-600 text-base"></i>
                            <span>Tanya CS via WhatsApp</span>
                        </a>
                    </div>
                </div>

                <!-- Kolom Kanan: Accordion FAQ Interaktif -->
                <div class="lg:col-span-8 space-y-3.5">
                    @foreach($poloFaqs as $faq)
                        <div class="rounded-2xl border overflow-hidden transition-all duration-300"
                             :class="activeFaq === {{ $faq['id'] }} ? 'bg-white border-brand-red/60 shadow-red-soft ring-1 ring-brand-red/15' : 'bg-white border-gray-200/90 shadow-xs hover:border-red-200 hover:shadow-md'">
                            <button type="button"
                                    @click="activeFaq = (activeFaq === {{ $faq['id'] }} ? null : {{ $faq['id'] }})"
                                    :aria-expanded="activeFaq === {{ $faq['id'] }}"
                                    class="w-full px-5 py-4 sm:px-6 sm:py-5 text-left flex items-center justify-between gap-4 transition-colors cursor-pointer">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 transition-all duration-300"
                                         :class="activeFaq === {{ $faq['id'] }} ? 'bg-gradient-to-br from-brand-red to-brand-darkRed text-white shadow-sm' : 'bg-brand-lightRed text-brand-red'">
                                        <i class="fa-solid {{ $faq['icon'] }} text-sm"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <span class="inline-block text-[10px] font-extrabold uppercase tracking-wider text-brand-red mb-0.5">
                                            {{ $faq['tag'] }}
                                        </span>
                                        <h3 class="text-sm sm:text-base font-extrabold leading-snug transition-colors"
                                            :class="activeFaq === {{ $faq['id'] }} ? 'text-brand-red' : 'text-gray-900'">
                                            {{ $faq['question'] }}
                                        </h3>
                                    </div>
                                </div>

                                <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 transition-all duration-300"
                                     :class="activeFaq === {{ $faq['id'] }} ? 'bg-brand-red text-white rotate-45 shadow-sm' : 'bg-slate-100 text-gray-600'">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                </div>
                            </button>

                            <div x-show="activeFaq === {{ $faq['id'] }}" x-collapse>
                                <div class="px-5 pb-5 sm:px-6 sm:pb-5 pt-0">
                                    <div class="pl-0 sm:pl-[54px] pt-3 border-t border-gray-100 text-xs sm:text-sm text-gray-600 leading-relaxed">
                                        {{ $faq['answer'] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </section>


    <!-- ========================================================
         SECTION 9: BANNER CTA MERAH KORPORAT
         Sesuai visual referensi: Background Merah Gradien + Foto Stack Polo Rapi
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
                    Siap Produksi Polo Shirt Bersama ZIPZAP?
                </h3>
                <p class="text-sm sm:text-base text-white/90 leading-relaxed mb-6 font-normal">
                    Tingkatkan citra profesional seragam kantor dan brand Anda dengan polo shirt berkualitas prima. Dapatkan konsultasi desain dan estimasi penawaran harga terbaik hari ini.
                </p>
                <div class="flex flex-wrap items-center gap-3.5">
                    <a href="{{ $waUrl }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="inline-flex items-center gap-2.5 px-7 py-4 rounded-full bg-white text-brand-red hover:bg-gray-100 font-extrabold text-sm shadow-xl transition-all transform hover:-translate-y-0.5">
                        <i class="fa-brands fa-whatsapp text-green-600 text-lg"></i>
                        <span>Hubungi Kami Via WhatsApp</span>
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

@endsection
