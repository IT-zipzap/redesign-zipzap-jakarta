@extends('components.layouts.frontend')

@section('title', !empty($product['meta_title']) ? $product['meta_title'] : $product['nama'] . ' — Zip Zap Konveksi Jakarta')
@section('meta_description', !empty($product['meta_description']) ? $product['meta_description'] : $product['deskripsi'])
@section('light_hero', '1')

@push('meta')
@php
    $schemaProduct = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Product',
                '@id' => url()->current() . '#product',
                'name' => $product['nama'] ?? 'Produk Konveksi ZIPZAP',
                'description' => strip_tags($product['deskripsi'] ?? ''),
                'image' => !empty($product['gambar']) ? [$product['gambar']] : [],
                'category' => $product['kategori_label'] ?? 'Konveksi',
                'brand' => [
                    '@type' => 'Brand',
                    'name' => 'CV Zipzap Corporation',
                ],
                'url' => url()->current(),
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Katalog Produk', 'item' => route('katalog')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $product['nama'] ?? 'Detail Produk', 'item' => url()->current()],
                ],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($schemaProduct, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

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
                        <img loading="lazy" :src="activeImage"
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
                                    <img loading="lazy" src="{{ $foto }}"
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
                                <i class="fa-solid fa-shirt text-[#b91c1c]"></i> Jenis Bahan
                            </span>
                            <p class="mt-2 text-xs sm:text-sm font-semibold text-[#0a0a0a] leading-relaxed">{{ $product['bahan'] }}</p>
                        </div>
                        <div class="rounded-xl border border-gray-200 bg-gray-50/60 p-4">
                            <span class="flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-wider text-gray-500">
                                <i class="fa-solid fa-palette text-[#b91c1c]"></i> Jenis Printing / Sablon
                            </span>
                            <p class="mt-2 text-xs sm:text-sm font-semibold text-[#0a0a0a] leading-relaxed">{{ $product['sablon'] }}</p>
                        </div>
                        <div class="rounded-xl border border-gray-200 bg-gray-50/60 p-4">
                            <span class="flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-wider text-gray-500">
                                <i class="fa-solid fa-droplet text-[#b91c1c]"></i> Warna
                            </span>
                            <p class="mt-2 text-xs sm:text-sm font-semibold text-[#0a0a0a] leading-relaxed">{{ $product['warna'] ?? 'Custom Sesuai Identitas Brand' }}</p>
                        </div>
                        <div class="rounded-xl border border-gray-200 bg-gray-50/60 p-4">
                            <span class="flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-wider text-gray-500">
                                <i class="fa-solid fa-building text-[#b91c1c]"></i> Nama Klien
                            </span>
                            <p class="mt-2 text-xs sm:text-sm font-semibold text-[#0a0a0a] leading-relaxed">{{ $product['klien'] ?? 'Perusahaan & Instansi' }}</p>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 rounded-xl border border-red-100 bg-red-50/60 p-4">
                        <div>
                            <p class="text-[10px] font-extrabold uppercase tracking-wider text-brand-red">Estimasi Pemesanan</p>
                            <p class="text-sm font-bold text-brand-dark">Cocok untuk kebutuhan seragam tim atau perusahaan Anda?</p>
                        </div>
                        <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode($waText) }}"
                            target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-brand-red hover:bg-brand-darkRed text-white text-sm font-bold shadow-red-glow hover:shadow-lg transition-all">
                            <i class="fa-brands fa-whatsapp text-base"></i> Pesan Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
            <div class="border-t border-gray-200 pt-10">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0a0a0a] tracking-tight">Produk Lainnya</h2>
                        <div class="w-14 h-1 bg-[#b91c1c] rounded-full mt-2"></div>
                    </div>
                    <a href="{{ route('katalog.index') }}" class="inline-flex items-center gap-1.5 rounded-full border border-[#b91c1c] px-4 py-1.5 text-xs font-bold text-[#b91c1c] hover:bg-[#b91c1c] hover:text-white transition-colors shrink-0">
                        Lihat Semua Produk <i class="fa-solid fa-arrow-right text-[11px]"></i>
                    </a>
                </div>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($relatedProducts as $related)
                        <a href="{{ route('produk.show', $related['slug']) }}"
                            class="group flex flex-col justify-between rounded-2xl border border-gray-200/90 bg-white p-4 shadow-sm hover:border-[#b91c1c]/40 hover:shadow-xl transition-all">
                            <div>
                                <div class="relative aspect-[4/3] w-full rounded-xl overflow-hidden bg-gray-100">
                                    <img src="{{ $related['gambar'] }}"
                                        onerror="this.onerror=null;this.src='https://placehold.co/400x300/0a0a0a/ffffff?text=Zip+Zap';"
                                        alt="{{ $related['nama'] }}"
                                        class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500" loading="lazy">
                                    @if(!empty($related['kategori']))
                                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#b91c1c] text-white text-[11px] font-bold shadow-xs">
                                            {{ $related['kategori'] }}
                                        </span>
                                    @endif
                                </div>
                                <h3 class="mt-4 text-lg font-extrabold text-[#0a0a0a] leading-snug group-hover:text-[#b91c1c] transition-colors">{{ $related['nama'] }}</h3>
                                <p class="mt-1.5 text-xs sm:text-sm text-gray-500 leading-relaxed line-clamp-2">{{ $related['deskripsi'] }}</p>
                            </div>
                            <span class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-[#b91c1c] bg-white px-4 py-2.5 text-xs font-bold text-[#0a0a0a] group-hover:bg-red-50 group-hover:text-[#b91c1c] transition-colors">
                                Lihat Detail Produk <i class="fa-solid fa-arrow-right text-[#b91c1c] transition-colors"></i>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    @include('components.shared.ready-production')
@endsection
