@php
    $fallbackImages = [
        'career-hero.webp',
        'career-culture.webp',
        'about-hero-team.webp',
        'target-market-team.webp',
        'growth-self.webp',
    ];
@endphp

<section id="openings" class="bg-slate-50/70 py-16 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-lightRed border border-red-200/80 text-brand-red text-xs font-extrabold tracking-[0.16em] uppercase mb-3.5 shadow-xs">
                <span class="w-1.5 h-1.5 rounded-full bg-brand-red"></span>
                PELUANG KARIR ZIPZAP
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#0a0a0a]">Temukan Lowongan Pekerjaan yang Sesuai dengan Potensimu</h2>
            <div class="h-1.5 w-24 mx-auto bg-gradient-to-r from-transparent via-brand-red to-transparent rounded-full mt-4"></div>
            <p class="mx-auto mt-4 max-w-2xl text-sm sm:text-base leading-relaxed text-gray-600">
                Jelajahi berbagai lowongan pekerjaan di ZIPZAP dan temukan posisi yang sesuai dengan keahlian, pengalaman, serta minat karirmu. Jadilah bagian dari tim yang terus berkembang.
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 lg:grid-cols-[1fr_230px] gap-6 lg:gap-8 items-start"
            x-data="{ status: 'open' }">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                @forelse ($careers as $career)
                    @php
                        $image = $career->image
                            ? asset('assets/images/' . $career->image)
                            : asset('assets/images/site-assets/' . $fallbackImages[$loop->index % count($fallbackImages)]);
                        $location = explode(',', $career->location ?? '')[0];
                    @endphp
                    <a href="{{ route('career.show', $career->slug) }}"
                        x-show="status === 'all' || status === '{{ $career->status ?? 'open' }}'"
                        class="group overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
                        <div class="relative h-52 overflow-hidden bg-gray-100">
                            <img loading="lazy" src="{{ $image }}" alt="{{ $career->title }}"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                loading="lazy">
                            <div class="absolute inset-x-0 bottom-0 flex flex-wrap gap-1.5 bg-gradient-to-t from-black/70 to-transparent p-3">
                                <span class="inline-flex items-center gap-1 rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-bold text-[#0a0a0a]">
                                    <i class="fa-solid fa-location-dot text-[#b91c1c]"></i> {{ $location }}
                                </span>
                                <span class="rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-bold text-[#0a0a0a]">
                                    {{ $career->employment_type ?: 'Full-time' }}
                                </span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="min-h-[3rem] text-base font-extrabold leading-snug text-[#0a0a0a] group-hover:text-[#b91c1c] transition-colors">
                                {{ $career->title }}
                            </h3>
                            <span class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-[#b91c1c]">
                                Lihat Detail
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full rounded-2xl border border-gray-200 bg-white py-16 text-center">
                        <h3 class="text-xl font-extrabold text-[#0a0a0a]">Belum Ada Lowongan</h3>
                        <p class="mt-2 text-sm text-gray-500">Saat ini belum ada posisi yang dibuka. Silakan cek kembali nanti.</p>
                    </div>
                @endforelse
            </div>

            <aside class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm lg:sticky lg:top-28">
                <h3 class="text-sm font-extrabold text-[#0a0a0a]">Quick Filter</h3>
                <div class="mt-4 space-y-3">
                    @foreach ([['open', 'Sedang Dibuka'], ['all', 'Semua Lowongan'], ['closed', 'Ditutup']] as $option)
                        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-gray-600 hover:text-[#0a0a0a]">
                            <input type="radio" name="career-status" class="sr-only" value="{{ $option[0] }}"
                                @click="status = '{{ $option[0] }}'"
                                :checked="status === '{{ $option[0] }}'">
                            <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full border-2 border-gray-300 transition-colors"
                                :class="status === '{{ $option[0] }}' ? 'border-[#b91c1c]' : ''">
                                <span class="h-2 w-2 rounded-full bg-[#b91c1c] transition-opacity"
                                    :class="status === '{{ $option[0] }}' ? 'opacity-100' : 'opacity-0'"></span>
                            </span>
                            {{ $option[1] }}
                        </label>
                    @endforeach
                </div>
            </aside>
        </div>
    </div>
</section>
