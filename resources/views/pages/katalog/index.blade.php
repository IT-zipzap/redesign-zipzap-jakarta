@extends('components.layouts.frontend')

@section('title', 'Referensi Seragam Kerja, Kantor & Perusahaan | ZIPZAP')
@section('meta_description', 'Temukan referensi seragam kerja, kantor, kaos, dan polo shirt untuk perusahaan. Lihat berbagai model dan hasil produksi ZIPZAP sebagai inspirasi seragam Anda.')
@section('light_hero', '1')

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
