@extends('components.layouts.frontend')

@section('light_hero', '1')
@section('title', $settings['seo_blog_title'] ?? 'Blog & Edukasi Seputar Konveksi & Seragam | ZIPZAP')
@section('meta_description', $settings['seo_blog_description'] ?? 'Temukan berbagai artikel, tips, inspirasi desain, panduan bahan, serta informasi seputar produksi seragam di ZIPZAP.')

@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode('Halo PT ZIPZAP GARMENT, saya ingin konsultasi kebutuhan seragam & konveksi.');

    $heroPost = $featuredPost ?? ($blogs->first() ?? null);
    $sidePosts = $sidePosts ?? collect();
@endphp

@section('content')
<div class="bg-white pt-24 pb-16 lg:pt-28 lg:pb-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- HERO HEADER --}}
        <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-wider text-brand-red">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-red"></span>
                    BLOG & EDUKASI ZIPZAP
                </span>
                <h1 class="mt-4 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 leading-[1.12] tracking-tight">
                    Blog & Edukasi <br>
                    <span class="text-brand-red">Seputar Konveksi & Seragam</span>
                </h1>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                    Temukan berbagai artikel, tips, inspirasi desain, panduan bahan, serta informasi seputar produksi seragam di ZIPZAP.
                </p>
            </div>

            {{-- 3 QUICK PILLS --}}
            <div class="grid grid-cols-3 items-center gap-2.5 sm:gap-3 lg:shrink-0">
                <a href="{{ route('blog.alt', ['category' => 'Panduan Produksi']) }}" class="flex items-center gap-2.5 rounded-xl border border-slate-100 bg-slate-50/70 px-3 py-2.5 transition hover:border-red-200 hover:bg-red-50/50">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-100 text-brand-red">
                        <i class="fa-solid fa-book-open text-xs"></i>
                    </span>
                    <span class="text-xs font-bold leading-tight text-slate-800">Panduan<br>Produksi</span>
                </a>
                <a href="{{ route('blog.alt', ['category' => 'Tips & Trik']) }}" class="flex items-center gap-2.5 rounded-xl border border-slate-100 bg-slate-50/70 px-3 py-2.5 transition hover:border-red-200 hover:bg-red-50/50">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-100 text-brand-red">
                        <i class="fa-solid fa-lightbulb text-xs"></i>
                    </span>
                    <span class="text-xs font-bold leading-tight text-slate-800">Tips &<br>Inspirasi</span>
                </a>
                <a href="{{ route('blog.alt', ['category' => 'Edukasi']) }}" class="flex items-center gap-2.5 rounded-xl border border-slate-100 bg-slate-50/70 px-3 py-2.5 transition hover:border-red-200 hover:bg-red-50/50">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-100 text-brand-red">
                        <i class="fa-solid fa-layer-group text-xs"></i>
                    </span>
                    <span class="text-xs font-bold leading-tight text-slate-800">Edukasi<br>Bahan & Desain</span>
                </a>
            </div>
        </div>

        {{-- FEATURED STORY + 3 SIDE ARTICLES --}}
        @if($heroPost)
        <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- FEATURED CARD --}}
            <a href="{{ route('blog.detail', $heroPost->slug) }}" class="group relative flex min-h-[340px] flex-col justify-between overflow-hidden rounded-3xl bg-slate-900 p-6 sm:p-8 lg:col-span-7 lg:min-h-[380px]">
                @if($heroPost->image)
                    <img src="{{ asset('assets/images/' . $heroPost->image) }}" alt="{{ $heroPost->title }}" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105">
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/55 to-slate-900/20"></div>

                <div class="relative z-10 mt-auto">
                    @if($heroPost->category)
                        <span class="text-xs font-semibold text-red-200">{{ $heroPost->category }}</span>
                    @endif
                    <h2 class="mt-1.5 text-2xl font-extrabold leading-snug text-white sm:text-3xl">
                        {{ $heroPost->title }}
                    </h2>
                    <p class="mt-2 line-clamp-2 max-w-xl text-xs leading-relaxed text-slate-200 sm:text-sm">
                        {{ $heroPost->excerpt ?: Str::limit(strip_tags($heroPost->content), 120) }}
                    </p>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-300">
                            <i class="fa-regular fa-calendar"></i>
                            {{ $heroPost->published_at ? $heroPost->published_at->format('d M, Y') : $heroPost->created_at->format('d M, Y') }}
                        </span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-brand-red shadow transition group-hover:bg-brand-red group-hover:text-white">
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </span>
                    </div>
                </div>
            </a>

            {{-- 3 SIDE ARTICLES --}}
            <div class="flex flex-col justify-between gap-4 lg:col-span-5">
                @foreach($sidePosts as $side)
                <a href="{{ route('blog.detail', $side->slug) }}" class="group flex items-center gap-4 rounded-2xl border border-slate-100 bg-white p-3 shadow-sm transition hover:border-red-200 hover:shadow-md">
                    <div class="h-24 w-28 shrink-0 overflow-hidden rounded-xl bg-slate-100 sm:w-32">
                        @if($side->image)
                            <img src="{{ asset('assets/images/' . $side->image) }}" alt="{{ $side->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-slate-300">
                                <i class="fa-regular fa-image text-xl"></i>
                            </div>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        @if($side->category)
                            <span class="text-[11px] font-bold text-brand-red">{{ $side->category }}</span>
                        @endif
                        <h3 class="mt-1 line-clamp-2 text-sm font-extrabold leading-snug text-slate-900 group-hover:text-brand-red">
                            {{ $side->title }}
                        </h3>
                        <p class="mt-2 inline-flex items-center gap-1.5 text-[11px] text-slate-400">
                            <i class="fa-regular fa-calendar"></i>
                            {{ $side->published_at ? $side->published_at->format('d M, Y') : $side->created_at->format('d M, Y') }}
                        </p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- MAIN CONTENT + SIDEBAR --}}
        <div class="mt-14 grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- LEFT: DAFTAR BACAAN --}}
            <div class="lg:col-span-8">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight">
                    Daftar <span class="text-brand-red">Bacaan</span>
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Kumpulan artikel, panduan, dan inspirasi terbaru untuk kebutuhan seragam Anda.
                </p>

                {{-- SEARCH BAR --}}
                <form action="{{ route('blog.alt') }}" method="GET" class="mt-5 flex items-center gap-2 rounded-full border border-slate-200 bg-white p-1.5 shadow-sm focus-within:border-brand-red">
                    <span class="pl-3.5 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder='Cari artikel, misalnya "jenis bahan", "tips desain", "cara pemesanan"...'
                           class="w-full border-0 bg-transparent text-xs text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-0 sm:text-sm">
                    <button type="submit" class="shrink-0 rounded-full bg-brand-red px-5 py-2 text-xs font-bold text-white transition hover:bg-brand-darkRed">
                        Cari
                    </button>
                </form>

                {{-- CATEGORY PILLS --}}
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <a href="{{ route('blog.alt') }}"
                       class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ !request('category') ? 'bg-brand-red text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-600 hover:border-red-200 hover:text-brand-red' }}">
                        Semua
                    </a>
                    @foreach($allCategories ?? [] as $cat)
                        <a href="{{ route('blog.alt', ['category' => $cat]) }}"
                           class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ request('category') === $cat ? 'bg-brand-red text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-600 hover:border-red-200 hover:text-brand-red' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>

                {{-- ARTICLES GRID --}}
                <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse($blogs as $post)
                    <a href="{{ route('blog.detail', $post->slug) }}" class="group flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm transition hover:-translate-y-1 hover:border-red-200 hover:shadow-md">
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100">
                            @if($post->image)
                                <img src="{{ asset('assets/images/' . $post->image) }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105" loading="lazy">
                            @endif
                            @if($post->category)
                                <span class="absolute left-3 top-3 rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-bold text-slate-800 shadow-sm">
                                    {{ $post->category }}
                                </span>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-4">
                            <h3 class="line-clamp-2 text-base font-extrabold leading-snug text-gray-900 group-hover:text-brand-red">
                                {{ $post->title }}
                            </h3>
                            <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-slate-500">
                                {{ $post->excerpt ?: Str::limit(strip_tags($post->content), 85) }}
                            </p>
                            <div class="mt-auto flex items-center justify-between pt-4">
                                <span class="inline-flex items-center gap-1.5 text-[11px] text-slate-400">
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ $post->published_at ? $post->published_at->format('d M, Y') : $post->created_at->format('d M, Y') }}
                                </span>
                                <span class="flex h-7 w-7 items-center justify-center rounded-full border border-red-100 bg-red-50 text-brand-red transition group-hover:bg-brand-red group-hover:text-white">
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                    @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-200 p-10 text-center">
                        <p class="text-sm font-semibold text-slate-600">Belum ada artikel yang sesuai dengan pencarian Anda.</p>
                        <a href="{{ route('blog.alt') }}" class="mt-3 inline-block text-xs font-bold text-brand-red hover:underline">Reset Filter</a>
                    </div>
                    @endforelse
                </div>

                {{-- PAGINATION --}}
                @if($blogs->hasPages())
                <div class="mt-8">
                    {{ $blogs->links() }}
                </div>
                @endif
            </div>

            {{-- RIGHT: SIDEBAR --}}
            <aside class="space-y-6 lg:col-span-4">
                {{-- ARTIKEL POPULER --}}
                <div class="rounded-2xl border border-red-100 bg-red-50/40 p-5">
                    <h3 class="flex items-center gap-2 text-base font-extrabold text-slate-900">
                        <i class="fa-solid fa-fire text-brand-red"></i>
                        Artikel Populer
                    </h3>
                    <div class="mt-4 space-y-3">
                        @foreach($popularPosts ?? [] as $index => $pop)
                        <a href="{{ route('blog.detail', $pop->slug) }}" class="group flex items-start gap-3 rounded-xl bg-white p-3 shadow-sm transition hover:shadow">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-red-50 text-xs font-extrabold text-brand-red">
                                {{ $index + 1 }}
                            </span>
                            <span class="line-clamp-2 text-xs font-bold leading-snug text-slate-800 group-hover:text-brand-red">
                                {{ $pop->title }}
                            </span>
                        </a>
                        @endforeach
                    </div>
                </div>

                {{-- TOPIK UNGGULAN --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <h3 class="flex items-center gap-2 text-base font-extrabold text-slate-900">
                        <i class="fa-solid fa-tag text-brand-red"></i>
                        Topik Unggulan
                    </h3>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @forelse($topTags ?? [] as $tag)
                            <a href="{{ route('blog.alt', ['tag' => $tag]) }}" class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700 transition hover:border-brand-red hover:bg-red-50 hover:text-brand-red">
                                {{ $tag }}
                            </a>
                        @empty
                            @foreach(['Konveksi', 'Bahan Kaos', 'Bordir', 'Sablon', 'Seragam Kantor', 'Desain Kaos', 'Tren Warna'] as $defaultTag)
                                <a href="{{ route('blog.alt', ['search' => $defaultTag]) }}" class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700 transition hover:border-brand-red hover:bg-red-50 hover:text-brand-red">
                                    {{ $defaultTag }}
                                </a>
                            @endforeach
                        @endforelse
                    </div>
                </div>

                {{-- PROMO CTA CARD --}}
                <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-red via-brand-darkRed to-slate-950 p-6 text-white shadow-lg">
                    <div class="relative z-10">
                        <span class="text-[11px] font-extrabold uppercase tracking-widest text-red-200">ZIPZAP GARMENT</span>
                        <h3 class="mt-2 text-xl font-extrabold leading-snug">
                            Butuh Seragam atau Kaos Custom?
                        </h3>
                        <p class="mt-2 text-xs leading-relaxed text-red-100">
                            Konsultasikan kebutuhan produksi Anda bersama tim ZIPZAP.
                        </p>
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                           class="mt-5 inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-xs font-extrabold text-brand-red shadow transition hover:bg-red-50">
                            Konsultasi Sekarang
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </aside>
        </div>

    </div>
</div>

{{-- BOTTOM CTA --}}
@include('components.shared.ready-production')
@endsection
