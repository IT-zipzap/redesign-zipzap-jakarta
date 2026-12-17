    <section class="bg-white pb-14 lg:pb-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-[1.45fr_1fr] lg:items-start">
                <div class="min-w-0">
                    <div class="mb-5 flex flex-wrap gap-2" data-size-tabs role="tablist" aria-label="Pilih kategori ukuran">
                        @foreach($charts as $key => $chart)
                            <button type="button" role="tab" id="size-tab-{{ $key }}" data-size-tab="{{ $key }}"
                                aria-controls="size-panel-{{ $key }}" aria-selected="{{ $active === $key ? 'true' : 'false' }}"
                                class="inline-flex items-center gap-2 rounded-xl border px-4 py-3 text-sm font-bold transition-all {{ $active === $key ? 'border-brand-red bg-brand-red text-white shadow-red-soft' : 'border-gray-200 bg-white text-gray-600 hover:border-red-200 hover:text-brand-red' }}">
                                <i class="fa-solid fa-shirt text-xs"></i>
                                {{ $chart['label'] }}
                            </button>
                        @endforeach
                    </div>

                    @foreach($charts as $key => $chart)
                        <div data-size-panel="{{ $key }}" id="size-panel-{{ $key }}" role="tabpanel"
                            aria-labelledby="size-tab-{{ $key }}" class="{{ $active === $key ? '' : 'hidden' }}">
                            <div class="overflow-hidden rounded-[2rem] border border-gray-200 bg-white shadow-card">
                                <div class="flex flex-col gap-3 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                                    <div>
                                        <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-brand-red">Size Chart Resmi</p>
                                        <h2 class="text-3xl sm:text-4xl font-extrabold mt-1 tracking-tight text-gray-900">{{ $chart['label'] }}</h2>
                <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex w-max items-center gap-1.5 rounded-full border border-red-100 bg-brand-lightRed px-3 py-1.5 text-[11px] font-bold text-brand-red">
                                            <i class="fa-solid fa-circle-info"></i>
                                            Toleransi {{ $tolerance }}
                                        </span>
                                        <a href="{{ asset($chart['image']) }}" target="_blank" rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 bg-white px-3 py-1.5 text-[11px] font-bold text-gray-600 transition-colors hover:border-red-200 hover:text-brand-red">
                                            <i class="fa-regular fa-image"></i>
                                            Poster
                                        </a>
                                    </div>
                                </div>

                                <div class="min-w-0 overflow-x-auto">
                                    <table class="w-full min-w-[640px] text-left">
                                        <caption class="sr-only">Tabel ukuran {{ $chart['label'] }} ZIPZAP dalam sentimeter</caption>
                                        <thead>
                                            <tr class="bg-gray-50 text-[10px] uppercase tracking-[0.14em] text-gray-500">
                                                <th scope="col" class="px-5 py-3.5 font-extrabold">Size</th>
                                                @foreach($chart['columns'] as $column)
                                                    <th scope="col" class="px-5 py-3.5 font-extrabold">{{ $column }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @foreach($chart['rows'] as $size => $values)
                                                <tr class="transition-colors hover:bg-red-50/50">
                                                    <th scope="row" class="px-5 py-3.5">
                                                        <span class="inline-flex min-w-[2.5rem] items-center justify-center rounded-lg bg-brand-red px-2.5 py-1 text-[11px] font-extrabold text-white shadow-sm">
                                                            {{ $size }}
                                                        </span>
                                                    </th>
                                                    @foreach($values as $value)
                                                        <td class="px-5 py-3.5 text-sm font-semibold text-gray-700">{{ $value }} cm</td>
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="flex items-start gap-2.5 border-t border-gray-100 bg-amber-50/70 px-5 py-4 sm:px-6">
                                    <i class="fa-solid fa-triangle-exclamation mt-0.5 text-amber-500"></i>
                                    <p class="text-xs leading-relaxed text-amber-800 sm:text-sm">
                                        Ukuran dapat berbeda {{ $tolerance }} karena proses produksi. {{ $note }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <aside class="lg:sticky lg:top-24">
                    <div class="overflow-hidden rounded-[2rem] border border-gray-200 bg-white shadow-card">
                        <div class="w-full bg-brand-red px-6 py-4 text-white shadow-sm">
                            <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">Cara Mengukur Ukuran</h2>
                        </div>

                        <div class="px-5 pt-4 pb-2 sm:px-6">
                            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-gray-50">
                                @foreach($charts as $key => $chart)
                                    <img src="{{ asset('assets/images/panduan-ukuran/size-chart-' . $key . '.webp') }}"
                                        alt="Panduan ukuran dan cara mengukur {{ $chart['label'] }} ZIPZAP"
                                        data-size-image="{{ $key }}"
                                        class="h-auto w-full object-contain {{ $active === $key ? '' : 'hidden' }}"
                                        loading="lazy" decoding="async">
                                @endforeach
                            </div>
                        </div>

                        <div class="space-y-4 p-5 pt-2 sm:p-6 sm:pt-3">
                            @foreach($measureSteps as $index => $step)
                                <div class="flex gap-3.5">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-red text-xs font-extrabold text-white shadow-sm">
                                        {{ $index + 1 }}
                                    </span>
                                    <div>
                                        <h3 class="text-sm font-extrabold text-gray-900">{{ $step['title'] }}</h3>
                                        <p class="mt-0.5 text-xs leading-relaxed text-gray-600">{{ $step['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
