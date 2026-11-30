@php
    $img = fn (string $file) => asset('storage/site-assets/' . rawurlencode($file));

    $marqueeTop = [
        $img('produk-kaos1.jpeg'),
        $img('kaos event jict.webp'),
        $img('produk-kaos2.jpeg'),
        $img('kaos gathering labiru tour.webp'),
        $img('produk-kaos3.jpeg'),
        $img('kaos merchandise rapid tyres.webp'),
    ];

    $marqueeBottom = [
        $img('kaos1.webp'),
        $img('kaos acara matari.webp'),
        $img('kaos2.webp'),
        $img('kaos3.webp'),
        $img('kaos4.webp'),
        $img('kaos5.webp'),
    ];
@endphp

@include('partials.marquee-hero', [
    'badge' => 'Produk Kaos Custom',
    'heading' => 'Wujudkan Kaos Oblong',
    'headingAccent' => 'Impian untuk Bisnis Anda',
    'lines' => ['Bahan premium Cotton Combed 24s/30s.', 'Sablon DTF & Plastisol presisi, tepat waktu.'],
    'ctaLabel' => 'Lihat Model Kaos',
    'ctaHref' => '#model-kaos',
    'waUrl' => $waUrl ?? 'https://wa.me/6281911377827',
    'topImages' => $marqueeTop,
    'bottomImages' => $marqueeBottom,
    'imageAlt' => 'Produk kaos custom Zip Zap',
])
