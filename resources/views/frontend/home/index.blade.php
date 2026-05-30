@extends('layout.frontend')

@section('title', $settings['seo_home_title'] ?? 'Zipzap - Konveksi Kaos, Polo & Seragam Kantor Premium Yogyakarta')
@section('meta_description', $settings['seo_home_description'] ?? 'Zipzap Corporation adalah vendor konveksi & sablon terbaik di Yogyakarta. Spesialis produksi kaos custom, polo shirt, kemeja, dan seragam kualitas premium dengan pengerjaan cepat.')


@section('content')
    @include('components.section.hero')
    @include('components.section.trusted-by')
    @include('components.section.features')
    @include('components.section.product')
    @include('components.section.pricing')
    @include('components.section.contact-cs1')
    @include('components.section.testimonials')
    @include('components.section.faq')
    @include('components.section.blog')
@endsection
