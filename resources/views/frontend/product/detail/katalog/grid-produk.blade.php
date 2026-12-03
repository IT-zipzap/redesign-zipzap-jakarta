@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waConsult = 'https://wa.me/' . $waNumber . '?text=' . urlencode('Halo Zip Zap Konveksi, saya ingin konsultasi pembuatan seragam custom untuk tim/kantor saya.');
@endphp

<section id="katalog-produk" class="relative bg-white py-14 sm:py-16 lg:py-20 border-t border-gray-100"
    x-data="{ filter: 'all', setFilter(key) { this.filter = key; } }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#b91c1c]">Semua Hasil Produksi</p>
            <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold text-[#0a0a0a] tracking-tight">Galeri Referensi Seragam &amp; Produk ZIPZAP</h2>
            <p class="mt-3 text-sm sm:text-base text-gray-600 leading-relaxed">
                Jelajahi berbagai referensi seragam dan hasil produksi ZIPZAP, mulai dari kaos, polo shirt, kemeja, hingga seragam instansi. Temukan model yang sesuai dengan kebutuhan Anda.
            </p>
        </div>

        <div class="mt-8 lg:mt-10 grid grid-cols-1 lg:grid-cols-[240px_1fr] gap-8 lg:gap-10 items-start">
            <aside class="space-y-6">
                <div>
                    <p class="mb-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-gray-400">Kategori Produk</p>
                    <div class="rounded-xl border border-gray-200 overflow-hidden divide-y divide-gray-100">
                        @foreach ($categories as $key => $label)
                            <button type="button" @click="setFilter('{{ $key }}')"
                                :class="filter === '{{ $key }}' ? 'bg-[#b91c1c] text-white' : 'bg-white text-[#0a0a0a] hover:bg-gray-50'"
                                class="flex w-full items-center justify-between gap-2 px-4 py-3 text-left text-sm font-semibold transition-colors cursor-pointer">
                                <span>{{ $label }}</span>
                                <i class="fa-solid fa-chevron-right text-[10px] transition-opacity"
                                    :class="filter === '{{ $key }}' ? 'opacity-100' : 'opacity-0'"></i>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-5">
                    <h3 class="text-sm font-extrabold text-[#0a0a0a]">Butuh Seragam Custom?</h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-gray-500">Kami siap mewujudkan desain yang kamu butuhkan.</p>
                    <a href="{{ $waConsult }}" target="_blank" rel="noopener noreferrer"
                        class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-[#b91c1c] px-4 py-2.5 text-xs font-bold text-white hover:bg-[#0a0a0a] transition-colors">
                        Konsultasi Seragam
                    </a>
                </div>

                <div class="flex items-center gap-2">
                    <a href="https://www.instagram.com/zipzap.cloth/" target="_blank" rel="noopener noreferrer"
                        aria-label="Instagram Zip Zap"
                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:border-[#b91c1c] hover:text-[#b91c1c] transition-colors">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="https://www.tiktok.com/@zipzapcloth" target="_blank" rel="noopener noreferrer"
                        aria-label="TikTok Zip Zap"
                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:border-[#b91c1c] hover:text-[#b91c1c] transition-colors">
                        <i class="fa-brands fa-tiktok"></i>
                    </a>
                    <a href="{{ $waConsult }}" target="_blank" rel="noopener noreferrer"
                        aria-label="WhatsApp Zip Zap"
                        class="flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:border-[#b91c1c] hover:text-[#b91c1c] transition-colors">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>
            </aside>

            <div>
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($categories as $key => $label)
                        <button type="button" @click="setFilter('{{ $key }}')"
                            :class="filter === '{{ $key }}'
                                ? 'bg-[#b91c1c] text-white shadow-[0_10px_30px_-8px_rgba(185,28,28,0.4)]'
                                : 'bg-white text-[#0a0a0a] border border-gray-200 hover:border-[#b91c1c] hover:text-[#b91c1c]'"
                            class="px-4 py-2 rounded-full text-xs font-bold transition-all cursor-pointer">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 gap-3.5 sm:gap-4">
                    @foreach ($products as $product)
                        <a href="{{ route('produk.show', $product['slug']) }}"
                            x-show="filter === 'all' || filter === '{{ $product['kategori'] }}'"
                            class="group flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                            <div class="aspect-[4/3] overflow-hidden bg-gray-100">
                                <img src="{{ $product['gambar'] }}"
                                    onerror="this.onerror=null;this.src='https://placehold.co/600x450/0a0a0a/ffffff?text=Zip+Zap';"
                                    alt="{{ $product['nama'] }}"
                                    class="h-full w-full object-cover object-top transition-transform duration-500 group-hover:scale-105"
                                    loading="lazy" draggable="false">
                            </div>
                            <div class="flex flex-1 flex-col p-3.5">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-[#b91c1c]">{{ $product['kategori_label'] }}</p>
                                <h3 class="mt-0.5 text-sm font-extrabold text-[#0a0a0a] leading-snug line-clamp-2">{{ $product['nama'] }}</h3>
                                <span class="btn-detail-produk mt-auto inline-flex w-full items-center justify-center gap-1.5 rounded-lg border border-gray-200 px-3 py-2 text-[11px] font-bold text-[#0a0a0a] transition-colors"
                                      onmouseenter="this.style.backgroundColor='#b91c1c';this.style.borderColor='#b91c1c';this.style.color='#ffffff';"
                                      onmouseleave="this.style.backgroundColor='';this.style.borderColor='';this.style.color='';">
                                    Lihat Detail Produk
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="relative mt-14 overflow-hidden rounded-3xl bg-gradient-to-br from-[#9E0D13] via-[#610509] to-[#2E0204] px-6 py-10 sm:px-12 sm:py-12 text-center border border-white/15 shadow-2xl">
            <div class="pointer-events-none absolute -top-24 -right-24 h-64 w-64 rounded-full bg-brand-red/35 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-24 h-64 w-64 rounded-full bg-[#5C0609]/60 blur-3xl"></div>
            <div class="relative">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-red-200">Siap Produksi Bersama Kami?</p>
                <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Temukan Referensi Seragam yang Tepat untuk Tim Anda</h2>
                <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-red-100/90">
                    Punya referensi desain sendiri atau masih mencari inspirasi? Konsultasikan kebutuhan model, bahan, dan spesifikasi seragam bersama tim ZIPZAP.
                </p>
                <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="{{ $waConsult }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-brand-red hover:bg-red-50 transition-colors shadow-lg">
                        <i class="fa-brands fa-whatsapp text-base text-green-600"></i> Konsultasi via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
