<!-- Features/Keunggulan Section -->
<section class="py-20 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-base text-zipzap-red font-semibold tracking-wide uppercase">Nilai Lebih Kami</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Mengapa Memilih Zipzap?
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($features as $feature)
                <!-- Card: {{ $feature->title }} -->
                <div class="group bg-white rounded-[2.5rem] p-10 shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 relative flex flex-col items-center text-center">
                    <span aria-hidden="true" class="absolute top-6 right-8 text-5xl font-black text-slate-200 group-hover:text-red-50 transition-colors duration-500 select-none">{{ sprintf('%02d', $loop->iteration) }}</span>
                    
                    <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center mb-8 ring-8 ring-slate-50 group-hover:ring-red-50 transition-all duration-500 shadow-sm relative z-10">
                        @if($feature->image)
                            <img src="{{ asset($feature->image) }}" alt="{{ $feature->title }}" 
                                class="w-20 h-20 object-contain drop-shadow-md"
                                width="80" height="80"
                                loading="lazy" decoding="async">
                        @else
                            <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center text-zipzap-red">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                        @endif
                    </div>

                    <h3 class="text-xl font-black text-slate-900 mb-4 leading-tight uppercase tracking-tighter">
                        {!! nl2br(e($feature->title)) !!}
                    </h3>
                    
                    <p class="text-slate-500 font-medium text-sm leading-relaxed">
                        {{ $feature->description }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
