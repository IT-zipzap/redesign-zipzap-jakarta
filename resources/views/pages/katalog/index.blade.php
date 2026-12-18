@extends('components.layouts.frontend')

@section('title', 'Referensi Seragam Kerja, Kantor & Perusahaan | ZIPZAP')
@section('og_image', asset('assets/images/og/og-katalog-seragam-zipzap.webp'))
@section('meta_description', 'Temukan referensi seragam kerja, kantor, kaos, dan polo shirt untuk perusahaan. Lihat berbagai model dan hasil produksi ZIPZAP sebagai inspirasi seragam Anda.')
@section('light_hero', '1')

@push('meta')
@php
    $itemListElements = [];
    if (!empty($products)) {
        foreach (collect($products)->take(12)->values() as $idx => $prod) {
            $itemListElements[] = [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'name' => $prod['nama'] ?? ($prod->title ?? 'Produk'),
                'url' => !empty($prod['slug']) ? url('/katalog/' . $prod['slug']) : url()->current(),
            ];
        }
    }

    $schemas = [
        [
            '@type' => 'CollectionPage',
            '@id' => url()->current() . '#collection',
            'name' => 'Katalog Produk & Referensi Seragam ZIPZAP',
            'description' => 'Temukan referensi seragam kerja, kantor, kaos, dan polo shirt untuk perusahaan. Lihat berbagai model dan hasil produksi ZIPZAP sebagai inspirasi seragam Anda.',
            'url' => url()->current(),
            'isPartOf' => ['@id' => 'https://konveksijakarta.co.id/#website'],
        ],
        [
            '@type' => 'ItemList',
            '@id' => url()->current() . '#itemlist',
            'itemListElement' => $itemListElements,
        ],
    ];
    $breadcrumbs = [
        ['name' => 'Beranda', 'url' => url('/')],
        ['name' => 'Katalog Produk', 'url' => url()->current()],
    ];
@endphp
@include('schemas.page', ['schemas' => $schemas, 'breadcrumbs' => $breadcrumbs])
@endpush

@section('content')
    @if(!empty($useHero1))
        @include('pages.katalog.sections.hero-1')
    @elseif(!empty($useHeroAlt))
        @include('pages.katalog.sections.hero-alt')
    @else
        @include('pages.katalog.sections.hero')
    @endif
    @include('pages.katalog.sections.grid-produk', ['products' => $products, 'categories' => $categories])
    @include('components.shared.ready-production')
@endsection
