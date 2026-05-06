<!-- Product Category Section -->
<section id="product" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-base text-zipzap-red font-semibold tracking-wide uppercase">Pilihan Produk</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Jelajahi Beragam Kategori Produk Kami
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-10">
            @foreach($featuredProducts as $category)
                @php
                    $images = $category->images ?? [];
                    $totalImages = count($images);
                @endphp
                <div x-data="{ slide: 1, total: {{ $totalImages }} }"
                    class="group bg-white border border-slate-200 rounded-[2rem] p-4 lg:p-5 transition-all duration-500 hover:shadow-[0_20px_50px_-12px_rgba(0,0,0,0.08)] hover:border-slate-300 flex flex-col h-full cursor-pointer hover:-translate-y-1">
                    
                    <!-- Slide Images Background -->
                    <div class="relative w-full aspect-square bg-slate-50/80 rounded-[1.5rem] overflow-hidden mb-6 group-hover:bg-slate-100 transition-colors duration-500">
                        <div class="flex w-full h-full transition-transform duration-500 ease-in-out"
                            :style="`transform: translateX(-${(slide - 1) * 100}%)`">
                            @forelse($images as $img)
                                <!-- Container for each image with scale effect on hover -->
                                <div class="w-full h-full shrink-0 relative flex items-center justify-center p-4">
                                    <img src="{{ asset('storage/' . $img) }}" alt="{{ $category->name }}" 
                                        class="max-w-full max-h-full object-contain drop-shadow-sm group-hover:scale-105 transition-transform duration-700 ease-[cubic-bezier(0.25,0.46,0.45,0.94)]"
                                        loading="lazy" decoding="async">
                                </div>
                            @empty
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endforelse
                        </div>

                        @if($totalImages > 1)
                        <!-- Clean Minimalist Navigation Arrows -->
                        <div class="absolute bottom-4 right-4 flex gap-2 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0 z-20">
                            <button @click.prevent="slide = slide === 1 ? total : slide - 1" aria-label="Previous image"
                                class="w-10 h-10 rounded-full bg-white shadow-md border border-slate-100 flex items-center justify-center text-slate-600 hover:bg-zipzap-red hover:text-white hover:border-transparent transition-colors duration-300">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <button @click.prevent="slide = slide === total ? 1 : slide + 1" aria-label="Next image"
                                class="w-10 h-10 rounded-full bg-white shadow-md border border-slate-100 flex items-center justify-center text-slate-600 hover:bg-zipzap-red hover:text-white hover:border-transparent transition-colors duration-300">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>

                        @endif

                        <!-- Progress Bar (e.g. 1 / 5) -->
                        <div class="absolute bottom-4 left-4 z-20 flex items-center gap-3 bg-white/90 backdrop-blur-md px-3 py-1.5 rounded-full shadow-sm border border-slate-100 opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0">
                            <span class="text-[10px] font-black text-slate-800 w-6 text-center tracking-widest" x-text="slide + '/' + total"></span>
                            
                            <!-- Progress Line -->
                            <div class="w-12 h-1 bg-slate-200 rounded-full overflow-hidden relative">
                                <div class="absolute top-0 left-0 h-full bg-zipzap-red transition-all duration-500 ease-out" :style="`width: ${(slide / total) * 100}%`"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Below Image -->
                    <div class="px-3 pb-3 flex items-center justify-between mt-auto">
                        <div>
                            <p class="text-xs font-bold text-slate-400 tracking-widest uppercase mb-1.5 group-hover:text-zipzap-red transition-colors duration-300">Produk</p>
                            <h3 class="text-2xl font-black text-slate-900 tracking-tight">{{ $category->name }}</h3>
                        </div>
                        
                        <!-- Action Button -->
                        <div class="w-12 h-12 rounded-full bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-400 group-hover:bg-zipzap-red group-hover:border-transparent group-hover:text-white transition-all duration-500 shadow-sm group-hover:shadow-md -rotate-45 group-hover:rotate-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>