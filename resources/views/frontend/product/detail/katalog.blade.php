@extends('layout.frontend')

@section('title', 'Referensi Seragam Kerja, Kantor & Perusahaan | ZIPZAP')
@section('meta_description', 'Temukan referensi seragam kerja, kantor, kaos, dan polo shirt untuk perusahaan. Lihat berbagai model dan hasil produksi ZIPZAP sebagai inspirasi seragam Anda.')
@section('light_hero', '1')

@section('content')
    @if(!empty($useHero1))
        @include('frontend.product.detail.katalog.hero-1')
    @elseif(!empty($useHeroAlt))
        @include('frontend.product.detail.katalog.hero-alt')
    @else
        @include('frontend.product.detail.katalog.hero')
    @endif
    @include('frontend.product.detail.katalog.grid-produk', ['products' => $products, 'categories' => $categories])
    @include('frontend.about-us.partials.cta-banner')
@endsection
