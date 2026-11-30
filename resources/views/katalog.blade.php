@extends('layout.frontend')

@section('title', 'Katalog Produk — Zip Zap Konveksi Jakarta')
@section('meta_description', 'Jelajahi katalog produk konveksi Zip Zap: polo shirt, kaos custom, kemeja seragam, dan seragam instansi dengan bahan premium serta sablon/bordir presisi.')
@section('light_hero', '1')

@section('content')
    @include('partials.katalog.hero')
    @include('partials.katalog.grid-produk', ['products' => $products, 'categories' => $categories])
@endsection
