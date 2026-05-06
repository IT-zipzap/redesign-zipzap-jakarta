<!-- Testimonial Section -->
<section class="py-24 bg-white overflow-hidden relative">
    <!-- Decoration -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-zipzap-red opacity-10 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-zipzap-red opacity-10 blur-3xl">
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="lg:grid lg:grid-cols-12 lg:gap-16 items-center">
            <!-- Text Intro -->
            <div class="lg:col-span-4 mb-12 lg:mb-0">
                <h2 class="text-3xl font-extrabold text-slate-900 sm:text-4xl">
                    Apa Kata <br>Pelanggan Kami?
                </h2>
                <p class="mt-4 text-lg text-slate-500">
                    Dari perusahaan besar hingga komunitas lokal, inilah pengalaman mereka mempercayakan produksi
                    seragamnya kepada Zipzap.
                </p>
                <div class="mt-8 flex gap-4" x-data="{}">
                    <button
                        @click="document.getElementById('testimonial-slider').scrollBy({left: -350, behavior: 'smooth'})"
                        aria-label="Previous testimonial"
                        class="w-12 h-12 rounded-full border border-slate-200 bg-white text-slate-600 flex items-center justify-center hover:bg-zipzap-red hover:text-white hover:border-transparent shadow-sm transition-all duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </button>
                    <button
                        @click="document.getElementById('testimonial-slider').scrollBy({left: 350, behavior: 'smooth'})"
                        aria-label="Next testimonial"
                        class="w-12 h-12 rounded-full border border-slate-200 bg-white text-slate-600 flex items-center justify-center hover:bg-zipzap-red hover:text-white hover:border-transparent shadow-sm transition-all duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Cards -->
            <div id="testimonial-slider"
                class="lg:col-span-8 flex gap-6 overflow-x-auto scroll-smooth pb-8 snap-x hide-scrollbar">

                @forelse($testimonials as $testimonial)
                <!-- Dynamic Card -->
                <div
                    class="snap-center shrink-0 w-80 sm:w-96 bg-white rounded-3xl p-8 border border-slate-100 shadow-xl">
                    <div class="flex items-center mb-6 text-zipzap-red">
                        <!-- Rating Stars -->
                        @for($i = 0; $i < ($testimonial->rating ?? 5); $i++)
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        @endfor
                    </div>
                    <p class="text-slate-600 mb-8 leading-relaxed">
                        {{ $testimonial->content }}
                    </p>
                    <div class="flex items-center gap-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($testimonial->name) }}&background=random" alt="Avatar"
                            class="w-12 h-12 rounded-full border-2 border-white shadow-sm"
                            width="48" height="48"
                            loading="lazy" decoding="async">
                        <div>
                            <p class="text-slate-900 font-bold">{{ $testimonial->name }}</p>
                            @if($testimonial->position)
                                <p class="text-slate-500 text-xs">{{ $testimonial->position }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <!-- Fallback if empty -->
                <div class="snap-center shrink-0 w-80 sm:w-96 bg-white rounded-3xl p-8 border border-slate-100 shadow-xl flex items-center justify-center italic text-slate-400">
                    Belum ada testimonial.
                </div>
                @endforelse
                

            </div>
        </div>
    </div>

    <!-- Dynamic Customer Gallery -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 pt-20">
        <div class="relative w-full pb-12" x-data="{
            isDown: false,
            lastX: 0,
            isHovered: false,
            autoScrollInterval: null,
            init() { this.startAutoScroll(); },
            startAutoScroll() {
                if (this.autoScrollInterval) cancelAnimationFrame(this.autoScrollInterval);
                const scrollStep = () => {
                    if (!this.isDown && !this.isHovered && this.$refs.slider) {
                        this.$refs.slider.scrollLeft += 0.8;
                        this.checkLoop();
                    }
                    this.autoScrollInterval = requestAnimationFrame(scrollStep);
                };
                this.autoScrollInterval = requestAnimationFrame(scrollStep);
            },
            checkLoop() {
                const slider = this.$refs.slider;
                if (!slider || slider.children.length < 2) return;
                const setWidth = slider.scrollWidth / 2;
                if (slider.scrollLeft >= setWidth) { slider.scrollLeft = 0; }
            },
            startDragging(e) {
                this.isDown = true;
                cancelAnimationFrame(this.autoScrollInterval);
                const pageX = e.pageX || (e.touches && e.touches[0].pageX);
                this.lastX = pageX;
                this.$refs.slider.classList.add('cursor-grabbing');
            },
            stopDragging() {
                this.isDown = false;
                this.$refs.slider.classList.remove('cursor-grabbing');
                this.startAutoScroll();
            },
            drag(e) {
                if (!this.isDown) return;
                e.preventDefault();
                const pageX = e.pageX || (e.touches && e.touches[0].pageX);
                const deltaX = pageX - this.lastX;
                this.$refs.slider.scrollLeft -= deltaX * 1.5;
                this.lastX = pageX;
            }
        }">
            <div x-ref="slider" @mouseenter="isHovered = true" @mouseleave="isHovered = false; stopDragging()"
                @mousedown="startDragging" @mouseup="stopDragging" @mousemove="drag" @touchstart="startDragging"
                @touchend="stopDragging" @touchmove="drag"
                class="flex gap-6 overflow-x-auto pb-4 hide-scrollbar [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none] relative z-0 cursor-grab select-none">
                
                @foreach($galleries as $item)
                    <div class="shrink-0 w-[22rem] bg-white p-4 rounded-3xl border border-slate-100 group">
                        <div class="aspect-[4/3] rounded-2xl overflow-hidden mb-4 bg-slate-100 relative">
                            <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" 
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                width="352" height="264"
                                loading="lazy" decoding="async">
                        </div>
                        <div class="flex items-center gap-3 px-2">
                            <div class="w-8 h-8 rounded-full bg-red-50 text-zipzap-red flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                            </div>
                            <p class="font-bold text-slate-900">{{ $item->title }}</p>
                        </div>
                    </div>
                @endforeach

                {{-- Clone for loop --}}
                @foreach($galleries as $item)
                    <div class="shrink-0 w-[22rem] bg-white p-4 rounded-3xl border border-slate-100 group" aria-hidden="true">
                        <div class="aspect-[4/3] rounded-2xl overflow-hidden mb-4 bg-slate-100 relative pointer-events-none">
                            <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" 
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                width="352" height="264"
                                loading="lazy" decoding="async">
                        </div>
                        <div class="flex items-center gap-3 px-2">
                            <div class="w-8 h-8 rounded-full bg-red-50 text-zipzap-red flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                            </div>
                            <p class="font-bold text-slate-900">{{ $item->title }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
