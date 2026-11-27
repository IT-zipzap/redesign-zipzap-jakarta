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
         Sesuai visual referensi: 5 Model Card Berdampingan
         ======================================================== -->
    <section class="py-12 lg:py-16 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header Section -->
            <div class="text-center max-w-3xl mx-auto mb-8 lg:mb-10">
                <span class="inline-block px-4 py-1 rounded-full bg-red-50 text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3 border border-red-100">
                    KATALOG MODEL
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight">
                    Berbagai Pilihan Model Polo Terbaik
                </h2>
                <div class="mt-4 h-1 w-20 bg-brand-red mx-auto rounded-full"></div>
            </div>

            <!-- Grid 5 Model Polo Shirt Sesuai Gambar Referensi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 sm:gap-6">
                
                <!-- Model 1: Polo Klasik -->
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm hover:shadow-xl hover:border-brand-red/40 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="aspect-[4/5] rounded-xl overflow-hidden mb-4 bg-slate-50 relative flex items-center justify-center p-2">
                            <img src="/storage/site-assets/model-polo-klasik.jpg" 
                                 onerror="this.onerror=null;this.src='{{ asset('storage/site-assets/model-polo-klasik.jpg') }}';"
                                 alt="Polo Klasik" 
                                 class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300"
                                 loading="lazy">
                            <span class="absolute bottom-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-neutral-900 text-white text-[10px] font-extrabold uppercase tracking-wider">
                                Polo Klasik
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-gray-900 mb-1.5 group-hover:text-brand-red transition-colors">
                            Polo Klasik
                        </h3>
                        <p class="text-xs text-gray-500 leading-relaxed mb-4">
                            Untuk acara semi-formal &amp; promosi, placket standar 2-3 kancing, rib leher warna senada.
                        </p>
                    </div>
                    <a href="{{ $waUrl }}&text={{ urlencode('Halo PT ZIPZAP GARMENT, saya tertarik memesan Polo Klasik.') }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="block w-full py-2 rounded-lg bg-gray-50 hover:bg-brand-red hover:text-white text-gray-700 text-xs font-bold text-center transition-all">
                        Pilih Model &rarr;
                    </a>
                </div>

                <!-- Model 2: Polo Raglan -->
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm hover:shadow-xl hover:border-brand-red/40 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="aspect-[4/5] rounded-xl overflow-hidden mb-4 bg-slate-50 relative flex items-center justify-center p-2">
                            <img src="/storage/site-assets/model-polo-raglan.jpg" 
                                 onerror="this.onerror=null;this.src='{{ asset('storage/site-assets/model-polo-raglan.jpg') }}';"
                                 alt="Polo Raglan" 
                                 class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300"
                                 loading="lazy">
                            <span class="absolute bottom-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-brand-red text-white text-[10px] font-extrabold uppercase tracking-wider">
                                Polo Raglan
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-gray-900 mb-1.5 group-hover:text-brand-red transition-colors">
                            Polo Raglan
                        </h3>
                        <p class="text-xs text-gray-500 leading-relaxed mb-4">
                            Potongan serong dari kerah ke ketiak, variasi dua warna aktif dan aerodinamis tinggi.
                        </p>
                    </div>
                    <a href="{{ $waUrl }}&text={{ urlencode('Halo PT ZIPZAP GARMENT, saya tertarik memesan Polo Raglan.') }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="block w-full py-2 rounded-lg bg-gray-50 hover:bg-brand-red hover:text-white text-gray-700 text-xs font-bold text-center transition-all">
                        Pilih Model &rarr;
                    </a>
                </div>

                <!-- Model 3: Polo Kombinasi -->
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm hover:shadow-xl hover:border-brand-red/40 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="aspect-[4/5] rounded-xl overflow-hidden mb-4 bg-slate-50 relative flex items-center justify-center p-2">
                            <img src="/storage/site-assets/model-polo-kombinasi.jpg" 
                                 onerror="this.onerror=null;this.src='{{ asset('storage/site-assets/model-polo-kombinasi.jpg') }}';"
                                 alt="Polo Kombinasi" 
                                 class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300"
                                 loading="lazy">
                            <span class="absolute bottom-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-brand-red text-white text-[10px] font-extrabold uppercase tracking-wider">
                                Kombinasi
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-gray-900 mb-1.5 group-hover:text-brand-red transition-colors">
                            Polo Kombinasi
                        </h3>
                        <p class="text-xs text-gray-500 leading-relaxed mb-4">
                            Perpaduan 2-3 warna custom, list kancing senada, aksen modern dinamis untuk seragam unik.
                        </p>
                    </div>
                    <a href="{{ $waUrl }}&text={{ urlencode('Halo PT ZIPZAP GARMENT, saya tertarik memesan Polo Kombinasi.') }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="block w-full py-2 rounded-lg bg-gray-50 hover:bg-brand-red hover:text-white text-gray-700 text-xs font-bold text-center transition-all">
                        Pilih Model &rarr;
                    </a>
                </div>

                <!-- Model 4: Polo Sport -->
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm hover:shadow-xl hover:border-brand-red/40 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="aspect-[4/5] rounded-xl overflow-hidden mb-4 bg-slate-50 relative flex items-center justify-center p-2">
                            <img src="/storage/site-assets/model-polo-sport.jpg" 
                                 onerror="this.onerror=null;this.src='{{ asset('storage/site-assets/model-polo-sport.jpg') }}';"
                                 alt="Polo Sport" 
                                 class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300"
                                 loading="lazy">
                            <span class="absolute bottom-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-neutral-900 text-white text-[10px] font-extrabold uppercase tracking-wider">
                                Polo Sport
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-gray-900 mb-1.5 group-hover:text-brand-red transition-colors">
                            Polo Sport
                        </h3>
                        <p class="text-xs text-gray-500 leading-relaxed mb-4">
                            Desain sporty dengan aksen atletis, bahan dryfit/lacoste sport adem, elastis &amp; aktif.
                        </p>
                    </div>
                    <a href="{{ $waUrl }}&text={{ urlencode('Halo PT ZIPZAP GARMENT, saya tertarik memesan Polo Sport.') }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="block w-full py-2 rounded-lg bg-gray-50 hover:bg-brand-red hover:text-white text-gray-700 text-xs font-bold text-center transition-all">
                        Pilih Model &rarr;
                    </a>
                </div>

                <!-- Model 5: Polo Lengan Panjang -->
                <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm hover:shadow-xl hover:border-brand-red/40 transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="aspect-[4/5] rounded-xl overflow-hidden mb-4 bg-slate-50 relative flex items-center justify-center p-2">
                            <img src="/storage/site-assets/model-polo-panjang.jpg" 
                                 onerror="this.onerror=null;this.src='{{ asset('storage/site-assets/model-polo-panjang.jpg') }}';"
                                 alt="Polo Lengan Panjang" 
                                 class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300"
                                 loading="lazy">
                            <span class="absolute bottom-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-brand-red text-white text-[10px] font-extrabold uppercase tracking-wider">
                                Polo Panjang
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-gray-900 mb-1.5 group-hover:text-brand-red transition-colors">
                            Polo Panjang
                        </h3>
                        <p class="text-xs text-gray-500 leading-relaxed mb-4">
                            Polo shirt lengan panjang premium, proteksi cuaca, cocok untuk outdoor dan seragam hijabi.
                        </p>
                    </div>
                    <a href="{{ $waUrl }}&text={{ urlencode('Halo PT ZIPZAP GARMENT, saya tertarik memesan Polo Lengan Panjang.') }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="block w-full py-2 rounded-lg bg-gray-50 hover:bg-brand-red hover:text-white text-gray-700 text-xs font-bold text-center transition-all">
                        Pilih Model &rarr;
                    </a>
                </div>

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
         Sesuai visual referensi: 5 Langkah Horizontal dengan Indikator Merah
         ======================================================== -->
    <section class="py-12 lg:py-16 bg-slate-50 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-8 lg:mb-10">
                <span class="inline-block px-3.5 py-1 rounded-full bg-red-100/80 text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3">
                    ALUR PRODUKSI TERSTRUKTUR
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight">
                    Alur Produksi Terstruktur
                </h2>
                <div class="mt-4 h-1 w-20 bg-brand-red mx-auto rounded-full"></div>
            </div>

            <!-- 5 Langkah Alur Produksi Horizontal -->
            <div class="relative">
                <!-- Connecting Line Desktop -->
                <div class="hidden lg:block absolute top-1/2 left-10 right-10 h-0.5 bg-red-200 -translate-y-8 z-0"></div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 sm:gap-7 relative z-10">
                    
                    <!-- Langkah 1 -->
                    <div class="bg-white rounded-2xl p-5 text-center border border-gray-100 shadow-sm hover:shadow-lg transition-all group">
                        <div class="w-12 h-12 rounded-full bg-red-50 border-2 border-brand-red text-brand-red flex items-center justify-center mx-auto mb-3.5 shadow-sm group-hover:bg-brand-red group-hover:text-white transition-all">
                            <i class="fa-solid fa-comments text-base"></i>
                        </div>
                        <h4 class="text-sm font-bold text-gray-900 mb-1">Konsultasi &amp; Desain</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Diskusi model kerah, warna kain, posisi bordir logo, &amp; approval mockup digital.
                        </p>
                    </div>

                    <!-- Langkah 2 -->
                    <div class="bg-white rounded-2xl p-5 text-center border border-gray-100 shadow-sm hover:shadow-lg transition-all group">
                        <div class="w-12 h-12 rounded-full bg-red-50 border-2 border-brand-red text-brand-red flex items-center justify-center mx-auto mb-3.5 shadow-sm group-hover:bg-brand-red group-hover:text-white transition-all">
                            <i class="fa-solid fa-file-signature text-base"></i>
                        </div>
                        <h4 class="text-sm font-bold text-gray-900 mb-1">Estimasi &amp; Kontrak</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Penawaran invoice transparan, sample proofing fisik kain, &amp; kepastian timeline.
                        </p>
                    </div>

                    <!-- Langkah 3 -->
                    <div class="bg-white rounded-2xl p-5 text-center border border-gray-100 shadow-sm hover:shadow-lg transition-all group">
                        <div class="w-12 h-12 rounded-full bg-red-50 border-2 border-brand-red text-brand-red flex items-center justify-center mx-auto mb-3.5 shadow-sm group-hover:bg-brand-red group-hover:text-white transition-all">
                            <i class="fa-solid fa-gears text-base"></i>
                        </div>
                        <h4 class="text-sm font-bold text-gray-900 mb-1">Proses Produksi Massal</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Cutting kain presisi, bordir komputer multi-head otomatis, serta jahit standar distro.
                        </p>
                    </div>

                    <!-- Langkah 4 -->
                    <div class="bg-white rounded-2xl p-5 text-center border border-gray-100 shadow-sm hover:shadow-lg transition-all group">
                        <div class="w-12 h-12 rounded-full bg-red-50 border-2 border-brand-red text-brand-red flex items-center justify-center mx-auto mb-3.5 shadow-sm group-hover:bg-brand-red group-hover:text-white transition-all">
                            <i class="fa-solid fa-clipboard-check text-base"></i>
                        </div>
                        <h4 class="text-sm font-bold text-gray-900 mb-1">Quality Control Ketat</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Pembersihan sisa benang, inspeksi jahitan, setrika uap, &amp; polybag packing rapi.
                        </p>
                    </div>

                    <!-- Langkah 5 -->
                    <div class="bg-white rounded-2xl p-5 text-center border border-gray-100 shadow-sm hover:shadow-lg transition-all group">
                        <div class="w-12 h-12 rounded-full bg-red-50 border-2 border-brand-red text-brand-red flex items-center justify-center mx-auto mb-3.5 shadow-sm group-hover:bg-brand-red group-hover:text-white transition-all">
                            <i class="fa-solid fa-truck-fast text-base"></i>
                        </div>
                        <h4 class="text-sm font-bold text-gray-900 mb-1">Pengiriman Aman</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Ekspedisi terpercaya menjamin pesanan tiba tepat waktu di lokasi kantor Anda.
                        </p>
                    </div>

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
         Sesuai visual referensi: 4 FAQ Pill Box dengan Icon Plus Merah
         ======================================================== -->
    <section class="py-12 lg:py-16 bg-white relative overflow-hidden" 
             x-data="{ activeFaq: null }">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-8 lg:mb-10">
                <span class="inline-block px-3.5 py-1 rounded-full bg-red-50 text-brand-red text-xs font-extrabold tracking-wider uppercase mb-3">
                    FAQ
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight">
                    Pertanyaan yang Sering Diajukan
                </h2>
                <div class="mt-4 h-1 w-20 bg-brand-red mx-auto rounded-full"></div>
            </div>

            <!-- Grid 2 Kolom FAQ Sesuai Gambar Referensi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                
                <!-- FAQ 1: Minimal Order -->
                <div class="border border-gray-200 rounded-2xl overflow-hidden shadow-sm transition-all bg-white">
                    <button type="button" 
                            @click="activeFaq = (activeFaq === 1 ? null : 1)"
                            class="w-full px-5 py-4 text-left flex items-center justify-between gap-3 font-bold text-xs sm:text-sm text-gray-800 hover:text-brand-red transition-colors cursor-pointer">
                        <span>Minimal order minimal 30 pcs?</span>
                        <div class="w-6 h-6 rounded-md bg-brand-red text-white flex items-center justify-center shrink-0 transition-transform"
                             :class="{ 'rotate-45': activeFaq === 1 }">
                            <i class="fa-solid fa-plus text-[10px]"></i>
                        </div>
                    </button>
                    <div x-show="activeFaq === 1" x-collapse class="px-5 pb-4 text-xs text-gray-600 leading-relaxed border-t border-gray-100 pt-3">
                        Ya, minimal pemesanan standar mulai dari 36 pcs untuk polo shirt custom bordir. Anda dapat mengombinasikan berbagai ukuran (S, M, L, XL, XXL) dalam satu kali pemesanan.
                    </div>
                </div>

                <!-- FAQ 2: Garansi Kualitas -->
                <div class="border border-gray-200 rounded-2xl overflow-hidden shadow-sm transition-all bg-white">
                    <button type="button" 
                            @click="activeFaq = (activeFaq === 2 ? null : 2)"
                            class="w-full px-5 py-4 text-left flex items-center justify-between gap-3 font-bold text-xs sm:text-sm text-gray-800 hover:text-brand-red transition-colors cursor-pointer">
                        <span>Garansi kualitas cacat/rusak/luntur?</span>
                        <div class="w-6 h-6 rounded-md bg-brand-red text-white flex items-center justify-center shrink-0 transition-transform"
                             :class="{ 'rotate-45': activeFaq === 2 }">
                            <i class="fa-solid fa-plus text-[10px]"></i>
                        </div>
                    </button>
                    <div x-show="activeFaq === 2" x-collapse class="px-5 pb-4 text-xs text-gray-600 leading-relaxed border-t border-gray-100 pt-3">
                        Kami memberikan garansi 100% perbaikan atau ganti baru bila ditemukan cacat jahitan, logo bordir tidak sesuai mockup yang disetujui, atau bahan mengalami kerusakan dari pabrik.
                    </div>
                </div>

                <!-- FAQ 3: Waktu Pengerjaan -->
                <div class="border border-gray-200 rounded-2xl overflow-hidden shadow-sm transition-all bg-white">
                    <button type="button" 
                            @click="activeFaq = (activeFaq === 3 ? null : 3)"
                            class="w-full px-5 py-4 text-left flex items-center justify-between gap-3 font-bold text-xs sm:text-sm text-gray-800 hover:text-brand-red transition-colors cursor-pointer">
                        <span>Waktu pengerjaan maksimal 12 hari?</span>
                        <div class="w-6 h-6 rounded-md bg-brand-red text-white flex items-center justify-center shrink-0 transition-transform"
                             :class="{ 'rotate-45': activeFaq === 3 }">
                            <i class="fa-solid fa-plus text-[10px]"></i>
                        </div>
                    </button>
                    <div x-show="activeFaq === 3" x-collapse class="px-5 pb-4 text-xs text-gray-600 leading-relaxed border-t border-gray-100 pt-3">
                        Rata-rata waktu produksi berkisar antara 7 hingga 12 hari kerja tergantung jumlah pesanan dan tingkat kerumitan desain. Untuk kebutuhan mendesak, kami menyediakan opsi express priority.
                    </div>
                </div>

                <!-- FAQ 4: Bantuan Pengiriman -->
                <div class="border border-gray-200 rounded-2xl overflow-hidden shadow-sm transition-all bg-white">
                    <button type="button" 
                            @click="activeFaq = (activeFaq === 4 ? null : 4)"
                            class="w-full px-5 py-4 text-left flex items-center justify-between gap-3 font-bold text-xs sm:text-sm text-gray-800 hover:text-brand-red transition-colors cursor-pointer">
                        <span>Pengiriman bantu pengiriman?</span>
                        <div class="w-6 h-6 rounded-md bg-brand-red text-white flex items-center justify-center shrink-0 transition-transform"
                             :class="{ 'rotate-45': activeFaq === 4 }">
                            <i class="fa-solid fa-plus text-[10px]"></i>
                        </div>
                    </button>
                    <div x-show="activeFaq === 4" x-collapse class="px-5 pb-4 text-xs text-gray-600 leading-relaxed border-t border-gray-100 pt-3">
                        Tentu! Kami melayani pengiriman langsung armada konveksi untuk area Jabodetabek serta bekerja sama dengan kargo rekanan terpercaya (darat, laut, udara) ke seluruh pelosok Indonesia.
                    </div>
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
