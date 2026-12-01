<!-- FAQ Section -->
<section class="py-24 bg-white relative overflow-hidden">
    <!-- Dot Pattern Ornament -->
    <div class="absolute top-10 left-10 opacity-20 pointer-events-none"
        style="background-image: radial-gradient(#CA0000 2px, transparent 2px); background-size: 20px 20px; width: 200px; height: 200px;">
    </div>
    <div class="absolute bottom-10 right-10 opacity-20 pointer-events-none"
        style="background-image: radial-gradient(#CA0000 2px, transparent 2px); background-size: 20px 20px; width: 200px; height: 200px;">
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-base text-zipzap-red font-semibold tracking-wide uppercase">Pertanyaan Populer</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                Frequently Asked Questions
            </p>
        </div>

        <!-- FAQ Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start">

           @php
               $chunkSize = ceil($faqs->count() / 2);
               $chunks = $chunkSize > 0 ? $faqs->chunk($chunkSize) : collect();
           @endphp

            <!-- Left Column -->
            <div class="space-y-4" x-data="{ active: null }">
               @if(isset($chunks[0]))
                   @foreach($chunks[0] as $faq)
                    <div class="rounded-xl overflow-hidden transition-all duration-300 border-l-4"
                        :class="active === {{ $faq->id }} ? 'bg-white shadow-lg border-zipzap-red' : 'bg-[#f4f7fa] border-transparent'">
                        <button @click="active !== {{ $faq->id }} ? active = {{ $faq->id }} : active = null"
                            class="w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none ring-offset-0">
                            <span class="font-bold transition-colors duration-300"
                                :class="active === {{ $faq->id }} ? 'text-zipzap-red' : 'text-[#425466]'">{{ $faq->question }}</span>
                            <svg class="w-5 h-5 transition-all duration-300"
                                :class="{ 'transform rotate-180 text-zipzap-red': active === {{ $faq->id }}, 'text-slate-400': active !== {{ $faq->id }} }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </button>
                        <div x-show="active === {{ $faq->id }}" x-collapse>
                            <div
                                class="px-6 pb-5 text-[#425466]/80 text-sm leading-relaxed border-t border-slate-200/50 pt-4 mt-1">
                                {!! nl2br(e($faq->answer)) !!}
                            </div>
                        </div>
                    </div>
                   @endforeach
               @endif
            </div>

            <!-- Right Column -->
            <div class="space-y-4" x-data="{ active: null }">
               @if(isset($chunks[1]))
                   @foreach($chunks[1] as $faq)
                    <div class="rounded-xl overflow-hidden transition-all duration-300 border-l-4"
                        :class="active === {{ $faq->id }} ? 'bg-white shadow-lg border-zipzap-red' : 'bg-[#f4f7fa] border-transparent'">
                        <button @click="active !== {{ $faq->id }} ? active = {{ $faq->id }} : active = null"
                            class="w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none ring-offset-0">
                            <span class="font-bold transition-colors duration-300"
                                :class="active === {{ $faq->id }} ? 'text-zipzap-red' : 'text-[#425466]'">{{ $faq->question }}</span>
                            <svg class="w-5 h-5 transition-all duration-300"
                                :class="{ 'transform rotate-180 text-zipzap-red': active === {{ $faq->id }}, 'text-slate-400': active !== {{ $faq->id }} }"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </button>
                        <div x-show="active === {{ $faq->id }}" x-collapse>
                            <div
                                class="px-6 pb-5 text-[#425466]/80 text-sm leading-relaxed border-t border-slate-200/50 pt-4 mt-1">
                                {!! nl2br(e($faq->answer)) !!}
                            </div>
                        </div>
                    </div>
                   @endforeach
               @endif
            </div>
        </div>
    </div>
</section>
