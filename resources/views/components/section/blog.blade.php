<!-- Blog / Articles Section -->
<section class="py-24 bg-slate-50 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-base text-zipzap-red font-semibold tracking-wide uppercase">BLOG TERKINI</h2>
                <h2 class="text-3xl font-extrabold text-slate-900 sm:text-4xl">Tips dan Berbagai Informasi Terkini</h2>
            </div>
            <a href="{{ route('blog.index') }}"
                class="hidden sm:inline-flex items-center text-zipzap-red font-semibold hover:text-red-700 transition-colors">
                Lihat Semua
                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($latestBlogs as $blog)
            <!-- Blog Card -->
            <div
                class="bg-white rounded-[2rem] shadow-sm hover:shadow-xl transition-shadow duration-300 border border-slate-100 overflow-hidden flex flex-col">
                <div class="aspect-video bg-slate-100 relative overflow-hidden">
                    <img src="{{ Str::startsWith($blog->image, 'http') ? $blog->image : ($blog->image ? asset('storage/' . $blog->image) : asset('storage/site-assets/logo_ditabbrowser.png')) }}" 
                        alt="{{ $blog->title }}" 
                        class="w-full h-auto max-h-[420px] object-contain drop-shadow-[0_25px_40px_rgba(0,0,0,0.15)]"
                        width="640" height="360"
                        loading="lazy" decoding="async">
                    <span
                        class="absolute top-4 right-4 bg-white/90 backdrop-blur text-zipzap-red text-xs font-bold px-3 py-1.5 rounded-full">{{ $blog->category ?? 'Artikel' }}</span>
                </div>
                <div class="p-8 flex-1 flex flex-col">
                    <h3 class="text-xl font-bold text-slate-900 mb-3 line-clamp-2">
                        <a href="{{ route('blog.detail', $blog->slug) }}" class="hover:text-zipzap-red transition-colors">{{ $blog->title }}</a>
                    </h3>
                    <p class="text-slate-500 mb-6 line-clamp-2">{{ Str::limit(strip_tags($blog->content), 100) }}</p>

                    <div
                        class="mt-auto flex items-center gap-4 text-sm text-slate-400 font-medium border-t border-slate-50 pt-6">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <span>{{ $blog->published_at ? $blog->published_at->format('d M, Y') : $blog->created_at->format('d M, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-10 sm:hidden text-center">
            <a href="/blog"
                class="inline-flex items-center text-zipzap-red font-semibold hover:text-red-700 transition-colors">
                Lihat Semua
                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3">
                    </path>
                </svg>
            </a>
        </div>
    </div>
</section>
