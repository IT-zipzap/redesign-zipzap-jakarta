@extends('layout.frontend')

@section('title', 'Referensi Seragam Kerja, Kantor & Perusahaan | ZIPZAP')
@section('meta_description', 'Temukan referensi seragam kerja, kantor, kaos, dan polo shirt untuk perusahaan. Lihat berbagai model dan hasil produksi ZIPZAP sebagai inspirasi seragam Anda.')
@section('light_hero', '1')

@section('content')
    @if(!empty($useHero1))
        @include('partials.katalog.hero-1')
    @elseif(!empty($useHeroAlt))
        @include('partials.katalog.hero-alt')
    @else
        @include('partials.katalog.hero')
    @endif
    @include('partials.katalog.grid-produk', ['products' => $products, 'categories' => $categories])
@endsection
