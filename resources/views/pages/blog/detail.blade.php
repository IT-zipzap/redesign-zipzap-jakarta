@extends('components.layouts.frontend')

@section('light_hero', '1')
@section('title', $blog->meta_title ? $blog->meta_title : $blog->title)
@section('canonical', $blog->canonical_url ?? url()->current())

@section('meta_description', $blog->meta_description ?? ($blog->excerpt ?? Str::limit(strip_tags($blog->content), 160)))
@section('og_image', $blog->image ? asset('assets/images/' . $blog->image) : asset('assets/images/blogs/konveksi-kemeja-seragam-perusahaan-zipzap.webp'))

@push('meta')
    @if ($blog->meta_keywords)
        <meta name="keywords" content="{{ $blog->meta_keywords }}">
    @endif

    @php
        $currentUrl = url()->current();
        
        $schemaBlogDetail = json_encode([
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
                            'name' => 'Blog',
                            'item' => 'https://konveksijakarta.co.id/blog'
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 3,
                            'name' => strip_tags($blog->title ?? 'Artikel')
                        ]
                    ]
                ],
                [
                    '@type' => 'BlogPosting',
                    '@id' => $currentUrl . '#article',
                    'headline' => strip_tags($blog->title ?? 'Judul Artikel'),
                    'image' => $blog->image ? asset('assets/images/' . $blog->image) : asset('assets/images/blogs/konveksi-kemeja-seragam-perusahaan-zipzap.webp'),
                    'datePublished' => $blog->published_at ? $blog->published_at->toIso8601String() : now()->toIso8601String(),
                    'dateModified' => isset($blog->updated_at) ? $blog->updated_at->toIso8601String() : now()->toIso8601String(),
                    'author' => [
                        '@type' => 'Person',
                        'name' => $blog->author->name ?? 'Admin'
                    ],
                    'publisher' => [
                        '@id' => 'https://konveksijakarta.co.id/#organization'
                    ],
                    'isPartOf' => [
                        '@id' => 'https://konveksijakarta.co.id/#website'
                    ],
                    'description' => strip_tags($blog->meta_description ?? ($blog->excerpt ?? Str::limit(strip_tags($blog->content), 160)))
                ]
            ]
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    @endphp
    <script type="application/ld+json">
    {!! $schemaBlogDetail !!}
    </script>
@endpush

@push('css')
    <style>
        .prose figure.image {
            margin: 2rem auto;
            display: table;
            clear: both;
            text-align: center;
        }

        .prose figure.image img {
            display: block;
            margin: 0 auto;
            max-width: 100%;
            height: auto;
            border-radius: 1rem;
        }

        .prose figure.image figcaption {
            font-size: 0.875rem;
            color: #64748b;
            margin-top: 0.5rem;
            font-style: italic;
        }

        .prose .image-style-side {
            float: right;
            margin-left: 1.5rem;
            max-width: 50%;
        }

        /* Manual Prose Styles */
        .prose h2 {
            font-size: 1.875rem !important;
            font-weight: 800 !important;
            margin-top: 2rem !important;
            margin-bottom: 1rem !important;
            color: #1e293b !important;
            line-height: 1.3 !important;
        }

        .prose h3 {
            font-size: 1.5rem !important;
            font-weight: 700 !important;
            margin-top: 1.5rem !important;
            margin-bottom: 0.75rem !important;
            color: #334155 !important;
            line-height: 1.3 !important;
        }

        .prose h4 {
            font-size: 1.25rem !important;
            font-weight: 600 !important;
            margin-top: 1rem !important;
            margin-bottom: 0.5rem !important;
            color: #475569 !important;
            line-height: 1.3 !important;
        }

        .prose p {
            margin-bottom: 1.25rem !important;
            line-height: 1.7 !important;
            color: #475569 !important;
        }

        .prose ul {
            list-style-type: disc !important;
            padding-left: 1.5rem !important;
            margin-bottom: 1.25rem !important;
            display: block !important;
        }

        .prose ol {
            list-style-type: decimal !important;
            padding-left: 1.5rem !important;
            margin-bottom: 1.25rem !important;
            display: block !important;
        }

        .prose li {
            margin-bottom: 0.5rem !important;
            display: list-item !important;
            color: #475569 !important;
        }

        .prose blockquote {
            border-left: 4px solid #EF4444 !important;
            padding-left: 1rem !important;
            font-style: italic !important;
            color: #64748b !important;
            margin: 2rem 0 !important;
        }

        .prose a {
            color: #EF4444 !important;
            text-decoration: underline !important;
            font-weight: 600 !important;
        }

        .prose strong {
            font-weight: 700 !important;
            color: #1e293b !important;
        }

        /* Article Table Styles */
        .prose table {
            width: 100% !important;
            border-collapse: collapse !important;
            margin: 2rem 0 !important;
        }

        .prose table th,
        .prose table td {
            border: 1px solid #e2e8f0 !important;
            padding: 1rem !important;
            text-align: left !important;
        }

        .prose table th {
            background-color: #f8fafc !important;
            font-weight: 700 !important;
            color: #1e293b !important;
        }

        @@keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
    </style>
@endpush

@section('content')
    <!-- Header Section -->
    <section class="relative pt-24 sm:pt-32 pb-12 sm:pb-16 bg-slate-50 overflow-hidden">
        <div class="absolute inset-0 bg-white pointer-events-none"></div>
        <div
            class="absolute -top-40 -right-20 w-[600px] h-[600px] bg-red-50 rounded-full blur-[80px] opacity-70 pointer-events-none">
        </div>
        <div
            class="absolute -bottom-40 -left-20 w-[500px] h-[500px] bg-blue-50/50 rounded-full blur-[80px] pointer-events-none">
        </div>
        <div class="absolute inset-0 opacity-[0.02] pointer-events-none mix-blend-multiply"
            style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M60 0v60H0V0h60zM59 1H1v58h58V1z\' fill=\'black\' fill-rule=\'evenodd\'/%3E%3C/svg%3E');">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div
                class="flex items-center gap-2 text-sm font-medium text-slate-500 mb-8 w-fit bg-white/60 backdrop-blur-sm px-4 py-2 rounded-full border border-slate-100 shadow-sm">
                <a href="/" class="hover:text-zipzap-red transition-colors flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                </a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('blog.index') }}" class="hover:text-zipzap-red transition-colors">Blog</a>
                <span class="text-slate-300">/</span>
                <span class="text-zipzap-red font-semibold truncate max-w-[150px] sm:max-w-xs">{{ $blog->title }}</span>
            </div>

            <div class="grid lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                <div class="lg:col-span-6 lg:pr-8">
                    <div class="flex flex-wrap items-center gap-3 mb-6">
                        <span
                            class="px-4 py-1.5 bg-gradient-to-r from-zipzap-red to-[#FF4B4B] text-white text-xs font-bold uppercase tracking-widest rounded-full shadow-[0_4px_10px_-2px_rgba(220,38,38,0.4)]">
                            {{ $blog->category }}
                        </span>
                        <div
                            class="flex items-center gap-2 text-sm font-medium text-slate-500 bg-white/50 backdrop-blur-sm px-3 py-1.5 rounded-full border border-slate-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            {{ $blog->published_at ? $blog->published_at->format('d M, Y') : 'Just Now' }}
                        </div>
                    </div>

                    <h1
                        class="text-4xl sm:text-5xl lg:text-[3.5rem] font-black text-slate-900 leading-[1.1] tracking-tight mb-8">
                        {{ $blog->title }}
                    </h1>

                    <div
                        class="inline-flex items-center gap-4 bg-white/80 backdrop-blur-md p-2 pr-6 rounded-full border border-white shadow-xl shadow-slate-200/50">
                        <div
                            class="relative w-14 h-14 rounded-full bg-gradient-to-tr from-zipzap-red to-red-400 flex items-center justify-center shrink-0 border-2 border-white shadow-inner overflow-hidden group">
                            <span
                                class="text-lg font-bold text-white uppercase tracking-tighter group-hover:scale-110 transition-transform">
                                {{ substr($blog->author->name ?? 'A', 0, 2) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-0.5">Penulis Artikel</p>
                            <h4 class="text-base font-bold text-slate-900 leading-tight">
                                {{ $blog->author->name ?? 'Admin' }} <span
                                    class="inline-flex items-center justify-center ml-1 text-blue-500"><svg class="w-4 h-4"
                                        viewBox="0 0 24 24" fill="currentColor">
                                        <path
                                            d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm-1.9 14.7L6 12.6l1.5-1.5 2.6 2.6 6.4-6.4 1.5 1.5-7.9 7.9z" />
                                    </svg></span></h4>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 relative mt-10 lg:mt-0">
                    <div
                        class="relative z-20 rounded-[2.5rem] xl:rounded-[3rem] overflow-hidden shadow-2xl border-[6px] xl:border-8 border-white bg-white w-full aspect-[4/3] lg:aspect-auto lg:h-[450px] transform lg:rotate-2 hover:rotate-0 transition-all duration-700 ease-in-out group">
                        <img alt="" loading="lazy" src="{{ $blog->image ? asset('assets/images/' . $blog->image) : asset('assets/images/blogs/konveksi-kemeja-seragam-perusahaan-zipzap.webp') }}"
                            alt="{{ $blog->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000">
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                        </div>
                    </div>
                    <div
                        class="absolute inset-0 -z-10 bg-slate-200/50 rounded-[2.5rem] xl:rounded-[3rem] transform -rotate-3 scale-105 translate-x-2 translate-y-4 border border-slate-200">
                    </div>
                    <div
                        class="absolute -bottom-6 -left-6 lg:-left-10 z-30 bg-white p-4 rounded-2xl shadow-xl border border-slate-100 flex items-center gap-4 animate-float">
                        <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 capitalize">Pilihan Editor</p>
                            <p class="text-sm font-bold text-slate-900">Artikel Pilihan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-16 lg:py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-16 lg:gap-20">
                <div class="lg:w-2/3 lg:pr-8">
                    <div class="prose prose-lg prose-slate max-w-none text-left">
                        {!! $blog->content !!}
                    </div>

                    <div class="mt-12 pt-10 border-t border-slate-100 space-y-10">
                        <!-- Tags Section -->
                        <div class="flex flex-wrap items-center gap-4">
                            <span class="text-sm font-bold text-slate-900 uppercase tracking-wider">Tags:</span>
                            <div class="flex flex-wrap gap-2">
                                @if (isset($blog->tags))
                                    @foreach ($blog->tags as $tag_item)
                                        <a href="{{ route('blog.index', ['tag' => $tag_item]) }}"
                                            class="px-5 py-2 bg-slate-50 text-slate-600 rounded-xl text-sm font-bold hover:bg-zipzap-red hover:text-white transition-all">#{{ strtoupper($tag_item) }}</a>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                        <!-- Share Section (New Line) -->
                        <div class="pt-8 border-t border-slate-50 flex flex-wrap items-center gap-4">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-[0.2em]">Bagikan
                                Artikel:</span>
                            <div class="flex items-center gap-3">
                                <!-- WhatsApp -->
                                <a href="https://api.whatsapp.com/send?text={{ urlencode($blog->title . ' ' . url()->current()) }}"
                                    target="_blank"
                                    class="w-12 h-12 flex items-center justify-center bg-slate-50 text-slate-400 rounded-2xl hover:bg-green-600 hover:text-white transition-all shadow-sm group">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.485 8.413-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.305 1.655zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.438 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-2.652-.001-5.146 1.031-7.023 2.908-1.877 1.877-2.908 4.37-2.909 7.022.001 2.107.541 3.738 1.531 5.405l-.98 3.58 3.712-.974-.342-.206z">
                                        </path>
                                    </svg>
                                </a>
                                <!-- Facebook -->
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                    target="_blank"
                                    class="w-12 h-12 flex items-center justify-center bg-slate-50 text-slate-400 rounded-2xl hover:bg-blue-700 hover:text-white transition-all shadow-sm group">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z">
                                        </path>
                                    </svg>
                                </a>
                                <!-- X -->
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($blog->title) }}"
                                    target="_blank"
                                    class="w-12 h-12 flex items-center justify-center bg-slate-50 text-slate-400 rounded-2xl hover:bg-black hover:text-white transition-all shadow-sm group">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z">
                                        </path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="mt-16 grid grid-cols-1 md:grid-cols-2 gap-8">
                        @php
                            $prev_b = \App\Models\Blog::where('published_at', '<', $blog->published_at)
                                ->orWhere(function ($query) use ($blog) {
                                    $query->where('published_at', $blog->published_at)->where('id', '<', $blog->id);
                                })
                                ->latest('published_at')
                                ->latest('id')
                                ->first();

                            $next_b = \App\Models\Blog::where('published_at', '>', $blog->published_at)
                                ->orWhere(function ($query) use ($blog) {
                                    $query->where('published_at', $blog->published_at)->where('id', '>', $blog->id);
                                })
                                ->oldest('published_at')
                                ->oldest('id')
                                ->first();
                        @endphp
                        @if ($prev_b)
                            <a href="{{ route('blog.detail', $prev_b->slug) }}"
                                class="p-8 bg-slate-50 rounded-3xl group border border-slate-100 hover:bg-white hover:shadow-2xl hover:shadow-slate-200/50 transition-all text-left">
                                <span
                                    class="flex items-center gap-2 text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                    </svg>
                                    Previous
                                </span>
                                <h4
                                    class="text-base font-bold text-slate-900 group-hover:text-zipzap-red transition-colors line-clamp-2">
                                    {{ $prev_b->title }}</h4>
                            </a>
                        @endif
                        @if ($next_b)
                            <a href="{{ route('blog.detail', $next_b->slug) }}"
                                class="p-8 bg-slate-50 rounded-3xl group border border-slate-100 hover:bg-white hover:shadow-2xl hover:shadow-slate-200/50 transition-all text-right md:col-start-2">
                                <span
                                    class="flex items-center justify-end gap-2 text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">
                                    Next
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </span>
                                <h4
                                    class="text-base font-bold text-slate-900 group-hover:text-zipzap-red transition-colors line-clamp-2">
                                    {{ $next_b->title }}</h4>
                            </a>
                        @endif
                    </div>
                </div>

                <aside class="lg:w-1/3">
                    <div class="space-y-12 sticky top-32">
                        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">
                            <h3 class="text-xl font-bold text-slate-900 mb-8 flex items-center gap-3">
                                Artikel Terkait
                                <div class="h-1 flex-1 bg-red-50 rounded-full">
                                    <div class="h-full w-12 bg-zipzap-red rounded-full"></div>
                                </div>
                            </h3>
                            <div class="space-y-8">
                                @forelse($relatedPosts as $r_p)
                                    <a href="{{ route('blog.detail', $r_p->slug) }}"
                                        class="flex gap-4 group cursor-pointer text-left">
                                        <div class="w-20 h-20 rounded-2xl overflow-hidden shrink-0">
                                            <img alt="" loading="lazy" src="{{ $r_p->image ? asset('assets/images/' . $r_p->image) : asset('assets/images/blogs/konveksi-kaos-custom-zipzap-garment.webp') }}"
                                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                        </div>
                                        <div>
                                            <h4
                                                class="font-bold text-slate-900 group-hover:text-zipzap-red transition-colors line-clamp-2 leading-snug mb-1">
                                                {{ $r_p->title }}</h4>
                                            <span
                                                class="text-xs font-bold text-slate-400">{{ $r_p->published_at ? $r_p->published_at->format('d M, Y') : 'Just Now' }}</span>
                                        </div>
                                    </a>
                                @empty
                                    <p class="text-sm text-slate-500 italic">Belum ada artikel terkait.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">
                            <h3 class="text-xl font-bold text-slate-900 mb-8 flex items-center gap-3">
                                Latest Posts
                                <div class="h-1 flex-1 bg-red-50 rounded-full">
                                    <div class="h-full w-12 bg-zipzap-red rounded-full"></div>
                                </div>
                            </h3>
                            <div class="space-y-8">
                                @foreach ($latestPosts as $l_p)
                                    <a href="{{ route('blog.detail', $l_p->slug) }}"
                                        class="flex gap-4 group cursor-pointer text-left">
                                        <div class="w-20 h-20 rounded-2xl overflow-hidden shrink-0">
                                            <img alt="" loading="lazy" src="{{ $l_p->image ? asset('assets/images/' . $l_p->image) : asset('assets/images/blogs/konveksi-kaos-custom-zipzap-garment.webp') }}"
                                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                        </div>
                                        <div>
                                            <h4
                                                class="font-bold text-slate-900 group-hover:text-zipzap-red transition-colors line-clamp-2 leading-snug mb-1">
                                                {{ $l_p->title }}</h4>
                                            <span
                                                class="text-xs font-bold text-slate-400">{{ $l_p->published_at ? $l_p->published_at->format('d M, Y') : 'Just Now' }}</span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">
                            <h3 class="text-xl font-bold text-slate-900 mb-8 flex items-center gap-3">
                                Popular Tags
                                <div class="h-1 flex-1 bg-red-50 rounded-full">
                                    <div class="h-full w-12 bg-zipzap-red rounded-full"></div>
                                </div>
                            </h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($popularTags as $p_t)
                                    <a href="{{ route('blog.index', ['tag' => $p_t]) }}"
                                        class="px-4 py-2 bg-slate-50 text-slate-500 rounded-xl text-xs font-bold hover:bg-zipzap-red hover:text-white transition-all">{{ $p_t }}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    @include('components.shared.consultation-cta')
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const article_p = document.querySelector('.prose');
            if (article_p) {
                article_p.querySelectorAll('a').forEach(link => {
                    link.setAttribute('target', '_blank');
                    link.setAttribute('rel', 'noopener noreferrer');
                });
            }
        });
    </script>
@endpush
