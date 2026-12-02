@extends('layout.frontend')

@section('title', 'Katalog Produk — Zip Zap Konveksi Jakarta')
@section('meta_description', 'Jelajahi katalog produk konveksi Zip Zap: polo shirt, kaos custom, kemeja seragam, dan seragam instansi dengan bahan premium serta sablon/bordir presisi.')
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
