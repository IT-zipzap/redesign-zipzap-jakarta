@extends('components.layout.frontend')

@section('title', 'Detail ' . $product->title . ' - Zipzap Corporation')
@section('meta_description', $product->short_description ?? 'Detail produk premium dari Zipzap Corporation.')
@section('light_hero', '1')

@push('meta')
@php
    $currentUrl = url()->current();
    $schemaProductDetail = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                '@id' => $currentUrl . '#breadcrumb',
                'itemListElement' => [
                    [
                        '@type' => 'ListItem',
                        'position' => 1,
                        'name' => 'Home',
                        'item' => 'https://konveksijakarta.co.id/'
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => 'Produk ' . ($category->name ?? 'Kategori'),
                        'item' => route('product.index', $category->public_slug ?? '')
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => strip_tags($product->title ?? 'Produk')
                    ]
                ]
            ],
            [
                '@type' => 'ItemPage',
                '@id' => $currentUrl . '#webpage',
                'url' => $currentUrl,
                'name' => strip_tags($product->title ?? 'Produk') . ' - Konveksi Jakarta',
                'isPartOf' => [ '@id' => 'https://konveksijakarta.co.id/#website' ],
                'mainEntity' => [ '@id' => $currentUrl . '#product' ]
            ],
            [
                '@type' => 'Product',
                '@id' => $currentUrl . '#product',
                'name' => strip_tags($product->title ?? 'Produk Konveksi'),
                'image' => $product->image ? asset('storage/' . $product->image) : asset('storage/site-assets/kemeja3.webp'),
                'description' => strip_tags($product->short_description ?? 'Produk konveksi berkualitas dari Zipzap Corporation.'),
                'brand' => [ '@id' => 'https://konveksijakarta.co.id/#organization' ],
                'offers' => [
                    '@type' => 'Offer',
                    'availability' => 'https://schema.org/InStock',
                    'priceCurrency' => 'IDR',
                    'seller' => [ '@id' => 'https://konveksijakarta.co.id/#organization' ]
                ]
            ]
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
@endphp
<script type="application/ld+json">
{!! $schemaProductDetail !!}
</script>
@endpush

@section('content')
    @php
        $sizeCategory = match ($category->slug ?? '') {
            'polo-shirt' => 'polo',
            'kemeja' => 'kemeja',
            'kaos' => 'kaos',
            default => null,
        };
        $sizeChartUrl = $sizeCategory
            ? route('pages.panduan-ukuran', ['kategori' => $sizeCategory])
            : route('pages.panduan-ukuran');
    @endphp

    <!-- Breadcrumb Navigation -->
    <div class="pt-28 pb-0 bg-white relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-sm font-medium text-slate-500 mb-0 w-fit bg-slate-50 px-4 py-2 rounded-full border border-slate-100 shadow-sm">
                <a href="/" class="hover:text-zipzap-red transition-colors flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('product.index', $category->public_slug) }}" class="hover:text-zipzap-red transition-colors">Produk {{ $category->name }}</a>
                <span class="text-slate-300">/</span>
                <span class="text-zipzap-red font-semibold truncate max-w-[150px] sm:max-w-xs">{{ $product->title }}</span>
            </div>
        </div>
    </div>

    <!-- Product Detail Section -->
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-12">

                <!-- Left: Product Gallery -->
                <div class="lg:col-span-5 space-y-4" x-data="{ 
                    mainImage: '{{ $product->image ? asset('storage/' . $product->image) : asset('storage/site-assets/kaos1.webp') }}',
                    images: @js(collect([$product->image])->merge($product->gallery ?? [])->filter()->values()->all())
                }">
                    <div class="rounded-3xl overflow-hidden shadow-2xl border border-slate-100 bg-slate-50 aspect-square">
                        <img :src="mainImage" class="w-full h-full object-cover transition-all duration-500" alt="{{ $product->title }}">
                    </div>
                    
                    @if($product->gallery && count($product->gallery) > 0)
                    <div class="grid grid-cols-4 gap-4">
                        <button @click="mainImage = '{{ asset('storage/' . $product->image) }}'"
                            class="rounded-xl overflow-hidden border-2 transition-all aspect-square bg-slate-50"
                            :class="mainImage === '{{ asset('storage/' . $product->image) }}' ? 'border-zipzap-red' : 'border-transparent'">
                            <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover" alt="{{ $product->title }}">
                        </button>
                        @foreach ($product->gallery as $img)
                            <button @click="mainImage = '{{ asset('storage/' . $img) }}'"
                                class="rounded-xl overflow-hidden border-2 transition-all aspect-square bg-slate-50"
                                :class="mainImage === '{{ asset('storage/' . $img) }}' ? 'border-zipzap-red' : 'border-transparent'">
                                <img src="{{ asset('storage/' . $img) }}" class="w-full h-full object-cover" alt="{{ $product->title }}">
                            </button>
                        @endforeach
                    </div>
                    @endif
                </div>

                <!-- Right: Product Info -->
                <div class="lg:col-span-7 space-y-8">
                    <div>
                        <h1 class="text-3xl font-black text-slate-900 mb-2 uppercase tracking-tight">{{ $product->title }}</h1>

                    </div>


                    <!-- Accordion Details -->
                    <div x-data="{ openTab: 'desc' }" class="space-y-4">
                        <div class="flex border-b border-slate-100">
                            <button @click="openTab = 'desc'"
                                :class="openTab === 'desc' ? 'border-zipzap-red text-zipzap-red' :
                                    'border-transparent text-slate-500'"
                                class="pb-4 px-6 font-bold text-sm border-b-2 transition-all">Deskripsi</button>
                            <button @click="openTab = 'detail'"
                                :class="openTab === 'detail' ? 'border-zipzap-red text-zipzap-red' :
                                    'border-transparent text-slate-500'"
                                class="pb-4 px-6 font-bold text-sm border-b-2 transition-all">Info Penting</button>
                        </div>

                        <div x-show="openTab === 'desc'" x-transition class="pt-4 space-y-6">
                            <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed text-sm">
                                {!! $product->description !!}
                            </div>

                            @if($product->specs)
                            <div class="space-y-4 pt-4">
                                <h4 class="font-black text-slate-900 text-sm uppercase">Spesifikasi Produk:</h4>
                                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-3 mt-4">
                                    @foreach ($product->specs as $spec)
                                        <li class="flex items-center gap-3">
                                            <span class="w-1.5 h-1.5 bg-zipzap-red rounded-full shrink-0"></span>
                                            <p class="text-xs font-bold text-slate-700 leading-tight">{{ $spec }}
                                            </p>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>

                        <div x-show="openTab === 'detail'" x-transition class="pt-4">
                            @if($product->important_info)
                                <div class="text-sm text-slate-600 prose prose-slate max-w-none">
                                    {!! $product->important_info !!}
                                </div>
                            @else
                                <ul class="space-y-3 text-sm text-slate-600">
                                    <li class="flex items-start gap-2">
                                        <span class="text-zipzap-red font-black mt-1">•</span>
                                        <span>Pengerjaan cepat (bisa lebih cepat tergantung antrian).</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="text-zipzap-red font-black mt-1">•</span>
                                        <span>Tersedia berbagai pilihan ukuran S s/d 7XL.</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="text-zipzap-red font-black mt-1">•</span>
                                        <span>Bisa request warna kain sesuai katalog Zipzap.</span>
                                    </li>
                                    <li class="flex items-start gap-2">
                                        <span class="text-zipzap-red font-black mt-1">•</span>
                                        <span>Setiap pesanan mendapatkan jaminan garansi 100%.</span>
                                    </li>
                                </ul>
                            @endif
                        </div>
                    </div>

                    <a href="{{ $sizeChartUrl }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-red-100 bg-red-50/60 px-4 py-3 text-sm font-bold text-zipzap-red hover:bg-red-50 hover:border-red-200 transition-colors">
                        <i class="fa-solid fa-ruler-combined"></i>
                        Lihat Panduan Ukuran
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>

                    <div class="pt-6 border-t border-slate-100">
                        <a href="#contact" 
                            class="w-full flex items-center justify-center gap-3 bg-zipzap-green hover:bg-green-600 text-white font-black py-5 rounded-2xl transition-all shadow-2xl shadow-green-100 text-lg uppercase tracking-widest">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                            </svg>
                            KONSULTASI VIA WHATSAPP
                        </a>
                    </div>
                </div>
            </div>


            <!-- Relevant Products -->
            @if($relatedProducts->count() > 0)
            <div class="mt-24 border-t border-slate-100 pt-16">
                <div class="flex justify-between items-end mb-12">
                    <div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold font-black text-slate-900 uppercase">Produk Serupa</h2>
                        <p class="text-slate-400 text-sm mt-1">Mungkin Anda juga membutuhkan produk {{ $category->name }} ini</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($relatedProducts as $rel)
                        <a href="{{ route('product.show', [$category->public_slug, $rel->slug]) }}" class="group">
                            <div class="bg-slate-50 rounded-2xl overflow-hidden mb-4 border border-slate-100 relative">
                                <div class="aspect-square">
                                    <img src="{{ $rel->image ? asset('storage/' . $rel->image) : asset('storage/site-assets/kaos1.webp') }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $rel->title }}">
                                </div>
                                <div class="absolute top-2 right-2">
                                    <span
                                        class="bg-white/80 backdrop-blur-md text-[10px] font-bold px-2 py-1 rounded-lg">Pilihan</span>
                                </div>
                            </div>
                            <h3
                                class="font-bold text-slate-900 group-hover:text-zipzap-red transition-colors text-sm truncate">
                                {{ $rel->title }}</h3>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>

     @include('components.section.contact-cs3')
@endsection
