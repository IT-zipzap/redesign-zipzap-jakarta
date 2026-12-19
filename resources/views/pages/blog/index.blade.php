@extends('components.layouts.frontend')

@section('light_hero', '1')
@section('title', $settings['seo_blog_title'] ?? 'Artikel Produksi Kaos: Tips, Panduan, dan Informasi Garment | ZIPZAP')
@section('og_image', asset('assets/images/og/og-blog-garment-zipzap.webp'))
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
                'isPartOf' => [ '@id' => 'https://zipzap.co.id/#website' ],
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
    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode('Halo CV Zipzap Corporation, saya ingin konsultasi kebutuhan seragam & konveksi.');
@endphp
<script type="application/ld+json">
{!! $schemaBlogIndex !!}
</script>
@endpush

@section('content')
    @include('pages.blog.sections.hero')

    <!-- ==================== 2. DAFTAR BACAAN & FILTER ==================== -->
    <section id="daftar-bacaan" class="py-12 sm:py-16 lg:py-20 bg-white border-t border-gray-100">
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
                            <img src="{{ $post->webp_image ? asset('assets/images/' . $post->webp_image) : asset('assets/images/blogs/konveksi-kaos-custom-zipzap-garment.webp') }}"
                                alt="{{ $post->image_alt ?? $post->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                loading="lazy" decoding="async">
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

            @include('components.shared.consultation-cta')
        </div>
    </section>
@endsection
