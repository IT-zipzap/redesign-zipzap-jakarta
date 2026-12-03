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
@endphp
<script type="application/ld+json">
{!! $schemaBlogIndex !!}
</script>
@endpush

@section('content')
    <!-- Blog Hero Section & Search -->
    <section class="hero-standard relative w-full lg:min-h-[680px] flex items-center bg-slate-50 pt-24 pb-10 sm:pt-28 sm:pb-14 lg:py-28 border-b border-slate-200 overflow-hidden">
        <!-- Background Decor like About Us -->
        <div class="absolute inset-x-0 top-0 h-96 bg-gradient-to-b from-white to-transparent opacity-80 pointer-events-none">
        </div>

        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <div class="text-center max-w-3xl mx-auto mb-5">
                <h1 class="text-base text-zipzap-red font-semibold tracking-wide uppercase">Blog & Edukasi</h1>
                <h2 class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    Pilihan Editor
                </h2>
                <div class="mt-4 max-w-2xl mx-auto">
                    <div class="h-1 w-20 bg-zipzap-red mx-auto rounded-full"></div>
                </div>
            </div>

            @if($featuredPost)
            <div
                class="bg-white rounded-[2rem] shadow-lg hover:shadow-xl transition-shadow duration-300 border border-slate-100 overflow-hidden flex flex-col lg:flex-row group">
                <div class="lg:w-[45%] aspect-video bg-slate-100 relative overflow-hidden">
                    <img src="{{ $featuredPost->image ? asset('storage/' . $featuredPost->image) : asset('storage/site-assets/kemeja3.jpg') }}" alt="{{ $featuredPost->image_alt ?? $featuredPost->title }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <span
                        class="absolute top-6 right-6 bg-zipzap-red text-white text-xs font-bold px-4 py-2 rounded-full shrink-0 shadow-sm z-10">{{ $featuredPost->category }}</span>
                </div>
                <div class="p-6 lg:p-10 lg:w-[55%] flex flex-col justify-center">
                    <div class="flex items-center gap-4 text-sm text-slate-400 font-medium mb-4">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <span>{{ $featuredPost->published_at->format('d M, Y') }}</span>
                        </div>
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 mb-3 line-clamp-2">
                        <a href="{{ route('blog.detail', $featuredPost->slug) }}" class="hover:text-zipzap-red transition-colors">{{ $featuredPost->title }}</a>
                    </h3>

                    <p class="text-slate-500 mb-6 line-clamp-2">
                        {{ $featuredPost->excerpt ?? Str::limit(strip_tags($featuredPost->content), 150) }}
                    </p>

                    <div>
                        <a href="{{ route('blog.detail', $featuredPost->slug) }}"
                            class="inline-flex items-center px-6 py-2.5 border border-transparent text-sm font-bold rounded-xl shadow-sm text-white bg-zipzap-red hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-zipzap-red transition-colors">
                            Baca Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </section>

    <!-- Featured Article Section -->
    <section class="pt-10 bg-white shrink-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-5">
                <h2 class="text-base text-zipzap-red font-semibold tracking-wide uppercase">Daftar Bacaan</h2>
                <h3 class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    Semua Blog
                </h3>
                <div class="mt-4 max-w-2xl mx-auto">
                    <div class="h-1 w-20 bg-zipzap-red mx-auto rounded-full"></div>
                </div>
            </div>

            <!-- Search Bar & Filters -->
            <div class="max-w-4xl mx-auto mb-10">
                <!-- Search Input -->
                <form action="{{ route('blog.index') }}" method="GET"
                    class="relative mb-6 sm:mb-8 shadow-sm rounded-full overflow-hidden border border-slate-200 bg-white group hover:shadow-md transition-shadow flex items-center p-1.5 pl-4 gap-2">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <svg class="w-5 h-5 text-slate-400 group-focus-within:text-zipzap-red transition-colors shrink-0"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="block w-full min-w-0 py-2.5 sm:py-3 border-none text-sm sm:text-base text-slate-800 focus:ring-0 focus:outline-none placeholder-slate-400 bg-transparent flex-1"
                        placeholder="Cari blog, panduan bahan, tips...">
                    <button type="submit"
                        class="min-h-[44px] px-5 sm:px-8 py-2.5 sm:py-3 bg-zipzap-red hover:bg-red-700 text-white text-sm font-bold rounded-full transition-colors whitespace-nowrap shadow-sm shrink-0">
                        Cari
                    </button>
                </form>

                <!-- Category Pills -->
                <div class="flex flex-wrap justify-center gap-2 sm:gap-3">
                    <a href="{{ route('blog.index', ['search' => request('search')]) }}"
                        class="inline-flex items-center min-h-[40px] px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-semibold {{ !request('category') ? 'bg-zipzap-red text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-zipzap-red hover:text-zipzap-red' }} transition-all">Semua</a>
                    @foreach(['Edukasi', 'Tips & Trik', 'Inspirasi', 'Corporate', 'Guide'] as $cat)
                    <a href="{{ route('blog.index', ['category' => $cat, 'search' => request('search')]) }}"
                        class="inline-flex items-center min-h-[40px] px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-semibold {{ request('category') == $cat ? 'bg-zipzap-red text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-zipzap-red hover:text-zipzap-red' }} transition-all">{{ $cat }}</a>
                    @endforeach
                </div>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($blogs as $post)
                <div
                    class="group bg-white rounded-[2rem] hover:shadow-xl transition-shadow duration-300 border border-slate-100 overflow-hidden flex flex-col">
                    <div class="aspect-video bg-slate-100 relative overflow-hidden">
                        <img src="{{ $post->image ? asset('storage/' . $post->image) : asset('storage/site-assets/kaos1.png') }}" alt="{{ $post->image_alt ?? $post->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span
                            class="absolute top-4 right-4 bg-white/90 backdrop-blur text-zipzap-red text-xs font-bold px-3 py-1.5 rounded-full">{{ $post->category }}</span>
                    </div>
                    <div class="p-8 flex-1 flex flex-col">
                        <h3 class="text-xl font-bold text-slate-900 mb-3 line-clamp-2">
                            <a href="{{ route('blog.detail', $post->slug) }}" class="hover:text-zipzap-red transition-colors">{{ $post->title }}</a>
                        </h3>
                        <p class="text-slate-500 mb-6 line-clamp-2">{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 100) }}</p>
                        <div
                            class="mt-auto flex items-center gap-4 text-sm text-slate-400 font-medium border-t border-slate-50 pt-6">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <span>{{ $post->published_at->format('d M, Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-20 text-center">
                    <p class="text-slate-400 font-bold">Belum ada artikel yang diterbitkan untuk kategori ini.</p>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-12 pb-12 flex justify-center">
                {{ $blogs->links('vendor.pagination.tailwind_custom') }}
            </div>
        </div>
    </section>

     @include('components.section.contact-cs1')

@endsection
