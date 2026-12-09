@extends('layout.frontend')

@section('light_hero', '1')
@section('title', $settings['seo_blog_title'] ?? 'Artikel Produksi Kaos: Tips, Panduan, dan Informasi Garment | ZIPZAP')
@section('meta_description', $settings['seo_blog_description'] ?? 'Baca artikel produksi kaos dari ZIPZAP yang membahas tips memilih bahan, proses pembuatan, teknik sablon dan bordir, serta panduan seragam untuk kebutuhan bisnis.')

@push('meta')
@php
    $currentUrl = url()->current();
    $itemListElements = [];
    if(isset($blogs)) {
        foreach($blogs as $index => $post) {
            $itemListElements[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'url' => route('blog.detail', $post->slug),
                'name' => strip_tags($post->title)
            ];
        }
    }

    $schemaBlogIndex = json_encode([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'CollectionPage',
                '@id' => $currentUrl . '#webpage',
                'url' => $currentUrl,
                'name' => 'Blog & Edukasi - Zipzap Custom Clothing',
                'description' => 'Kumpulan artikel edukasi bahan, tips fashion, dan tren konveksi dari Zipzap Corporation.',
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

    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode('Halo PT ZIPZAP GARMENT, saya ingin konsultasi kebutuhan seragam & konveksi.');
@endphp
<script type="application/ld+json">
{!! $schemaBlogIndex !!}
</script>
@endpush

@section('content')
    <!-- ==================== 1. BLOG HERO SECTION ==================== -->
    <section class="hero-standard relative w-full overflow-hidden bg-white pt-24 pb-10 sm:pt-28 sm:pb-14 lg:min-h-[88vh] lg:flex lg:items-center">
        <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-[1.05fr_0.95fr] gap-10 lg:gap-12 items-center">
                <div>
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-lightRed border border-red-200/80 text-brand-red text-xs font-extrabold tracking-[0.16em] uppercase mb-4 shadow-xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                        BLOG &amp; EDUKASI ZIPZAP
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 leading-[1.12] tracking-tight">
                        Blog &amp; Edukasi <span class="block text-brand-red">Seputar Konveksi &amp; Seragam</span>
                    </h1>

                    <p class="mt-4 text-sm sm:text-base text-gray-600 leading-relaxed max-w-xl">
                        Temukan berbagai artikel, tips, inspirasi desain, panduan bahan, serta informasi seputar produksi seragam di ZIPZAP.
                    </p>

                    <div class="mt-7 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="flex items-center gap-3 rounded-2xl border border-gray-200 bg-white px-4 py-3 shadow-xs">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-lightRed text-brand-red">
                                <i class="fa-solid fa-book-open"></i>
                            </span>
                            <span class="text-xs font-extrabold text-gray-900 leading-tight">Panduan<br>Produksi</span>
                        </div>
                        <div class="flex items-center gap-3 rounded-2xl border border-gray-200 bg-white px-4 py-3 shadow-xs">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-lightRed text-brand-red">
                                <i class="fa-solid fa-lightbulb"></i>
                            </span>
                            <span class="text-xs font-extrabold text-gray-900 leading-tight">Tips &amp;<br>Inspirasi</span>
                        </div>
                        <div class="flex items-center gap-3 rounded-2xl border border-gray-200 bg-white px-4 py-3 shadow-xs">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-lightRed text-brand-red">
                                <i class="fa-solid fa-layer-group"></i>
                            </span>
                            <span class="text-xs font-extrabold text-gray-900 leading-tight">Edukasi<br>Bahan &amp; Desain</span>
                        </div>
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-xl lg:max-w-none">
                    <img
                        src="{{ asset('storage/gambar_per_menu/blog/blog-hero.webp') }}?v={{ @filemtime(public_path('storage/gambar_per_menu/blog/blog-hero.webp')) ?: 1 }}"
                        alt="Blog dan Edukasi Konveksi ZIPZAP"
                        class="w-full h-auto object-contain"
                        loading="eager"
                        fetchpriority="high"
                    >
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== 2. DAFTAR BACAAN & FILTER ==================== -->
    <section class="py-12 sm:py-16 lg:py-20 bg-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center max-w-2xl mx-auto mb-8">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                    Daftar <span class="text-brand-red">Bacaan</span>
                </h2>
                <p class="mt-2.5 text-sm sm:text-base text-gray-600">
                    Kumpulan artikel, panduan, dan inspirasi terbaru untuk kebutuhan seragam Anda.
                </p>
                <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
            </div>

            <!-- Search Bar & Category Filters -->
            <div class="max-w-4xl mx-auto mb-10">
                <form action="{{ route('blog.index') }}" method="GET"
                    class="relative mb-6 shadow-sm rounded-full overflow-hidden border border-gray-200 bg-white hover:shadow-md transition-shadow flex items-center p-1.5 pl-4 gap-2">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <i class="fa-solid fa-magnifying-glass text-gray-400 text-sm shrink-0"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="block w-full min-w-0 py-2 border-none text-xs sm:text-sm text-gray-800 focus:ring-0 focus:outline-none placeholder-gray-400 bg-transparent flex-1"
                        placeholder='Cari artikel, misalnya "jenis bahan", "tips desain", "cara pemesanan"...'>
                    <button type="submit"
                        class="px-6 py-2.5 bg-brand-red hover:bg-brand-darkRed text-white text-xs sm:text-sm font-bold rounded-full transition-colors whitespace-nowrap shadow-sm shrink-0 cursor-pointer">
                        Cari
                    </button>
                </form>

                <div class="flex flex-wrap justify-center gap-2 sm:gap-2.5">
                    <a href="{{ route('blog.index', ['search' => request('search')]) }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold {{ !request('category') ? 'bg-brand-red text-white shadow-sm' : 'bg-white text-gray-700 border border-gray-200 hover:border-brand-red hover:text-brand-red' }} transition-all">
                        Semua
                    </a>
                    @foreach([
                        ['name' => 'Edukasi', 'icon' => 'fa-book-open'],
                        ['name' => 'Tips & Trik', 'icon' => 'fa-screwdriver-wrench'],
                        ['name' => 'Inspirasi', 'icon' => 'fa-lightbulb'],
                        ['name' => 'Corporate', 'icon' => 'fa-building'],
                        ['name' => 'Guide', 'icon' => 'fa-file-lines'],
                    ] as $cat)
                        <a href="{{ route('blog.index', ['category' => $cat['name'], 'search' => request('search')]) }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold {{ request('category') == $cat['name'] ? 'bg-brand-red text-white shadow-sm' : 'bg-white text-gray-700 border border-gray-200 hover:border-brand-red hover:text-brand-red' }} transition-all">
                            <i class="fa-solid {{ $cat['icon'] }} {{ request('category') == $cat['name'] ? 'text-white' : 'text-brand-red' }}"></i>
                            <span>{{ $cat['name'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Article Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($blogs as $post)
                    <article class="group bg-white rounded-2xl border border-gray-200 hover:border-red-200 hover:shadow-lg transition-all duration-300 overflow-hidden flex flex-col">
                        <a href="{{ route('blog.detail', $post->slug) }}" class="aspect-[16/10] bg-slate-100 relative overflow-hidden block">
                            <img src="{{ $post->image ? asset('storage/' . $post->image) : asset('storage/site-assets/kaos1.webp') }}"
                                alt="{{ $post->image_alt ?? $post->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                loading="lazy">
                            <span class="absolute top-3 left-3 bg-white/95 backdrop-blur text-gray-800 text-[11px] font-bold px-3 py-1 rounded-full shadow-xs">
                                {{ $post->category }}
                            </span>
                        </a>
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="text-base font-extrabold text-gray-900 mb-2 line-clamp-2 leading-snug">
                                <a href="{{ route('blog.detail', $post->slug) }}" class="hover:text-brand-red transition-colors">
                                    {{ $post->title }}
                                </a>
                            </h3>
                            <p class="text-xs text-gray-600 mb-5 line-clamp-2 leading-relaxed">
                                {{ $post->excerpt ?? Str::limit(strip_tags($post->content), 110) }}
                            </p>
                            <div class="mt-auto flex items-center justify-between text-xs text-gray-500 border-t border-gray-100 pt-3.5">
                                <div class="flex items-center gap-1.5">
                                    <i class="fa-regular fa-calendar text-gray-400"></i>
                                    <span>{{ $post->published_at ? $post->published_at->format('d M, Y') : '' }}</span>
                                </div>
                                <a href="{{ route('blog.detail', $post->slug) }}"
                                    aria-label="Baca {{ $post->title }}"
                                    class="flex h-7 w-7 items-center justify-center rounded-full border border-red-200 text-brand-red group-hover:bg-brand-red group-hover:text-white transition-colors">
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full py-16 text-center">
                        <p class="text-gray-500 font-bold">Belum ada artikel yang diterbitkan untuk kategori ini.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-10 flex justify-center">
                {{ $blogs->links() }}
            </div>

            <!-- Bottom Red CTA Banner -->
            <div class="mt-14 rounded-3xl p-6 sm:p-8 lg:px-10 lg:py-8 shadow-xl flex flex-col lg:flex-row items-center justify-between gap-6"
                 style="background: linear-gradient(135deg, #c8102e 0%, #b91c1c 55%, #991b1b 100%);">
                <div class="flex items-center gap-4 text-white">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/15 border border-white/20 text-2xl">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <div>
                        <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight">Masih Punya Pertanyaan?</h3>
                        <p class="mt-1 text-xs sm:text-sm text-red-100">
                            Tim ZIPZAP siap membantu kebutuhan seragam, produksi, desain, hingga konsultasi bahan.
                        </p>
                    </div>
                </div>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-6 py-3.5 text-xs sm:text-sm font-extrabold text-gray-900 hover:bg-red-50 transition-colors shadow-lg shrink-0">
                    <i class="fa-brands fa-whatsapp text-green-600 text-base"></i>
                    <span>Konsultasi Sekarang</span>
                    <i class="fa-solid fa-arrow-right text-xs text-brand-red"></i>
                </a>
            </div>
        </div>
    </section>
@endsection
