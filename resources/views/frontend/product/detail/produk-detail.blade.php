@extends('layout.frontend')

@section('title', $product['nama'] . ' — Zip Zap Konveksi Jakarta')
@section('meta_description', $product['deskripsi'])
@section('light_hero', '1')

@section('content')
    @php
        $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62' . substr($waNumber, 1);
        }
        $waText = 'Halo Zip Zap Konveksi, saya ingin konsultasi produk ' . $product['nama'] . ' (' . $product['kategori_label'] . '). Mohon info harga, bahan, dan estimasi produksi.';
        $sizeCategory = in_array($product['kategori'], ['kaos', 'polo', 'kemeja'], true) ? $product['kategori'] : null;
        $sizeChartUrl = $sizeCategory
            ? route('pages.panduan-ukuran', ['kategori' => $sizeCategory])
            : route('pages.panduan-ukuran');
    @endphp

    <div class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 sm:pt-32">
            <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
                <ol class="flex flex-wrap items-center gap-1.5">
                    <li><a href="{{ url('/') }}" class="hover:text-brand-red transition-colors">Beranda</a></li>
                    <li aria-hidden="true" class="text-gray-300">/</li>
                    <li><a href="{{ route('katalog.index') }}" class="hover:text-brand-red transition-colors">{{ $product['kategori_label'] }}</a></li>
                    <li aria-hidden="true" class="text-gray-300">/</li>
                    <li class="font-semibold text-brand-dark" aria-current="page">{{ $product['nama'] }}</li>
                </ol>
            </nav>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-10">
            <div class="grid lg:grid-cols-2 gap-6 lg:gap-10 items-start">
                @php
                    $gallery = !empty($product['galeri']) && is_array($product['galeri'])
                        ? $product['galeri']
                        : [$product['gambar']];
                @endphp
                <div x-data="{ activeImage: '{{ $gallery[0] }}' }">
                    <div class="relative overflow-hidden rounded-2xl border border-gray-200 bg-gray-100 aspect-[4/3] lg:aspect-square">
                        <img :src="activeImage"
                            src="{{ $gallery[0] }}"
                            onerror="this.onerror=null;this.src='https://placehold.co/900x900/0a0a0a/ffffff?text=Zip+Zap';"
                            alt="{{ $product['nama'] }}"
                            class="w-full h-full object-cover object-top transition-opacity duration-200">
                        <span class="absolute top-4 left-4 bg-[#b91c1c] text-white text-[11px] font-extrabold uppercase tracking-wider px-3.5 py-1.5 rounded-full shadow-md">
                            {{ $product['kategori_label'] }}
                        </span>
                    </div>

                    @if (count($gallery) > 1)
                        <div class="mt-3 grid grid-cols-4 sm:grid-cols-5 gap-2.5">
                            @foreach ($gallery as $idx => $foto)
                                <button type="button"
                                    @click="activeImage = '{{ $foto }}'"
                                    :class="activeImage === '{{ $foto }}' ? 'ring-2 ring-brand-red border-brand-red opacity-100' : 'border-gray-200 opacity-75 hover:opacity-100'"
                                    class="relative overflow-hidden rounded-xl border bg-gray-100 aspect-square transition-all focus:outline-none">
                                    <img src="{{ $foto }}"
                                        onerror="this.onerror=null;this.src='https://placehold.co/300x300/0a0a0a/ffffff?text=Zip+Zap';"
                                        alt="{{ $product['nama'] }} - Foto {{ $idx + 1 }}"
                                        class="w-full h-full object-cover object-top">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div>
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#0a0a0a] tracking-tight leading-tight">
                        {{ $product['nama'] }}
                    </h1>
                    <p class="mt-3 text-sm sm:text-base text-gray-600 leading-relaxed">
                        {{ $product['deskripsi'] }}
                    </p>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="rounded-xl border border-gray-200 bg-gray-50/60 p-4">
                            <span class="flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-wider text-gray-500">
                                <i class="fa-solid fa-shirt text-[#b91c1c]"></i> Spesifikasi Bahan
                            </span>
                            <p class="mt-2 text-xs sm:text-sm font-semibold text-[#0a0a0a] leading-relaxed">{{ $product['bahan'] }}</p>
                        </div>
                        <div class="rounded-xl border border-gray-200 bg-gray-50/60 p-4">
                            <span class="flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-wider text-gray-500">
                                <i class="fa-solid fa-palette text-[#b91c1c]"></i> Aplikasi Sablon / Bordir
                            </span>
                            <p class="mt-2 text-xs sm:text-sm font-semibold text-[#0a0a0a] leading-relaxed">{{ $product['sablon'] }}</p>
                        </div>
                        <div class="rounded-xl border border-gray-200 bg-gray-50/60 p-4">
                            <span class="flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-wider text-gray-500">
                                <i class="fa-solid fa-scissors text-[#b91c1c]"></i> Detail Jahitan
                            </span>
                            <p class="mt-2 text-xs sm:text-sm font-semibold text-[#0a0a0a] leading-relaxed">{{ $product['jahitan'] }}</p>
                        </div>
                        <div class="rounded-xl border border-gray-200 bg-gray-50/60 p-4">
                            <span class="flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-wider text-gray-500">
                                <i class="fa-solid fa-ruler-combined text-[#b91c1c]"></i> Opsi Ukuran
                            </span>
                            <div class="mt-2 flex flex-wrap gap-1.5">
                                @foreach ($product['ukuran'] as $size)
                                    <span class="text-[11px] font-bold text-[#0a0a0a] bg-white border border-gray-200 px-2.5 py-1 rounded-lg">{{ $size }}</span>
                                @endforeach
                            </div>
                            <a href="{{ $sizeChartUrl }}" class="mt-2.5 inline-flex items-center gap-1.5 text-[11px] font-bold text-[#b91c1c] hover:text-[#0a0a0a] transition-colors">
                                <i class="fa-solid fa-ruler-combined"></i>
                                Panduan Ukuran
                                <i class="fa-solid fa-arrow-right text-[9px]"></i>
                            </a>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 rounded-xl border border-red-100 bg-red-50/60 p-4">
                        <div>
                            <p class="text-[10px] font-extrabold uppercase tracking-wider text-brand-red">Mulai dari</p>
                            <p class="text-sm font-bold text-brand-dark">{{ $product['min_order'] }} • harga menyesuaikan spesifikasi</p>
                        </div>
                        <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode($waText) }}"
                            target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-brand-red hover:bg-brand-darkRed text-white text-sm font-bold shadow-red-glow hover:shadow-lg transition-all">
                            <i class="fa-brands fa-whatsapp text-base"></i> Konsultasi Produk Ini
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
            <div class="border-t border-gray-200 pt-8">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-[#0a0a0a] tracking-tight">Produk Lainnya</h2>
                    <a href="{{ route('katalog.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#b91c1c] hover:text-[#0a0a0a] transition-colors">
                        Lihat Semua <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>

                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($relatedProducts as $related)
                        <a href="{{ route('produk.show', $related['slug']) }}"
                            class="group flex flex-col rounded-xl border border-gray-200 bg-white p-3 hover:border-[#b91c1c]/40 hover:shadow-md transition-all">
                            <div class="flex gap-3">
                                <img src="{{ $related['gambar'] }}"
                                    onerror="this.onerror=null;this.src='https://placehold.co/200x200/0a0a0a/ffffff?text=Zip+Zap';"
                                    alt="{{ $related['nama'] }}"
                                    class="h-20 w-20 shrink-0 rounded-lg object-cover object-top bg-gray-100" loading="lazy">
                                <div class="min-w-0">
                                    <h3 class="text-sm font-extrabold text-[#0a0a0a] leading-snug">{{ $related['nama'] }}</h3>
                                    <p class="mt-1 text-xs text-gray-500 leading-relaxed line-clamp-3">{{ $related['deskripsi'] }}</p>
                                </div>
                            </div>
                            <span class="mt-3 inline-flex w-full items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-xs font-bold text-[#0a0a0a] group-hover:border-[#b91c1c] group-hover:text-[#b91c1c] transition-colors">
                                Lihat Detail Produk
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
