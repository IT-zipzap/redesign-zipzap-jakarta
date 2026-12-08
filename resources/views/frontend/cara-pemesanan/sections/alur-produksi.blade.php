    <section id="alur-produksi" class="relative overflow-hidden border-t border-gray-100 bg-gradient-to-b from-[#FFF7F7] via-white to-[#FFF7F7] py-14 lg:py-20">
        <div class="pointer-events-none absolute inset-0 opacity-30" style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 26px 26px;"></div>
        <div class="pointer-events-none absolute -top-24 left-1/2 h-64 w-[620px] -translate-x-1/2 rounded-full bg-red-500/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <span class="mb-3.5 inline-flex items-center gap-2 rounded-full border border-red-200/80 bg-brand-lightRed px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider text-brand-red shadow-xs">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-red"></span>
                    ALUR PRODUKSI TERSTRUKTUR
                </span>
                <h2 class="text-3xl font-extrabold leading-tight tracking-tight text-gray-900 sm:text-4xl lg:text-5xl">
                    Alur Pemesanan &amp; Produksi yang <span class="text-brand-red">Transparan</span>
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-gray-600 sm:text-base">
                    Setiap pesanan diproses melalui tahapan yang terencana untuk memastikan kualitas produk dan ketepatan waktu pengerjaan.
                </p>
            </div>

            <div class="mt-10 flex snap-x snap-mandatory gap-3 overflow-x-auto pb-4 -mx-4 px-4 sm:mx-0 sm:px-0 lg:overflow-visible">
                @foreach($steps as $step)
                    <article class="group flex min-w-[82vw] max-w-[320px] shrink-0 snap-center flex-col overflow-hidden rounded-2xl border shadow-card transition-all duration-300 hover:-translate-y-1.5 sm:min-w-[45vw] lg:min-w-0 lg:max-w-none lg:flex-1 lg:shrink {{ $step['highlight'] ? 'border-red-400/40 bg-gradient-to-br from-brand-red via-brand-darkRed to-[#5C0609] shadow-red-glow' : 'border-gray-200 bg-white hover:border-red-200 hover:shadow-2xl' }}">
                        <div class="flex flex-1 flex-col p-5 pb-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-2xl {{ $step['highlight'] ? 'bg-white/15 text-white' : 'bg-brand-lightRed text-brand-red' }}">
                                <i class="fa-solid {{ $step['icon'] }}"></i>
                            </span>

                            <div class="mt-4 flex items-center gap-2.5">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border text-[10px] font-black {{ $step['highlight'] ? 'border-white/40 text-white' : 'border-brand-red/30 text-brand-red' }}">
                                    {{ $step['num'] }}
                                </span>
                                <h3 class="text-base font-extrabold leading-snug {{ $step['highlight'] ? 'text-white' : 'text-gray-900' }}">
                                    {{ $step['title'] }}
                                </h3>
                            </div>

                            <p class="mt-2.5 text-xs leading-relaxed {{ $step['highlight'] ? 'text-red-100' : 'text-gray-600' }}">
                                {{ $step['desc'] }}
                            </p>
                        </div>

                        <div class="relative mt-auto h-36 shrink-0 overflow-hidden {{ $step['highlight'] ? '' : 'bg-gradient-to-b from-white to-red-50/70' }}">
                            @if(!empty($step['image']))
                                <img src="{{ asset($step['image']) }}" alt="{{ $step['image_alt'] ?? $step['title'] }}"
                                    class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105"
                                    loading="lazy" decoding="async">
                            @endif
                        </div>
                    </article>

                    @if(!$loop->last)
                        <div class="hidden shrink-0 items-center text-brand-red/60 lg:flex" aria-hidden="true">
                            <i class="fa-solid fa-chevron-right text-lg"></i>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
