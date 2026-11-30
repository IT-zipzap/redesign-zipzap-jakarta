@php
    $img = fn (string $file) => asset('storage/site-assets/' . rawurlencode($file));

    $marqueeTop = [
        $img('produk-polo1.jpeg'),
        $img('poloshirt seragam perusahaan lintec.webp'),
        $img('produk-polo2.jpeg'),
        $img('poloshirt seragam bank bca.webp'),
        $img('produk-polo3.jpeg'),
        $img('poloshirt seragam kantor ormat.webp'),
    ];

    $marqueeBottom = [
        $img('model-polo-klasik.jpg'),
        $img('model-polo-kombinasi.jpg'),
        $img('model-polo-raglan.jpg'),
        $img('model-polo-sport.jpg'),
        $img('model-polo-panjang.jpg'),
        $img('polo1.webp'),
    ];
@endphp

@include('partials.marquee-hero', [
    'badge' => 'Produk Polo Shirt Custom',
    'heading' => 'Wujudkan Kaos Polo',
    'headingAccent' => 'Impian untuk Bisnis Anda',
    'lines' => ['Bahan Lacoste CVC/Pique premium.', 'Bordir komputer presisi, tepat waktu.'],
    'ctaLabel' => 'Lihat Model Polo',
    'ctaHref' => '#model-polo',
    'waUrl' => $waUrl ?? 'https://wa.me/6281911377827',
    'topImages' => $marqueeTop,
    'bottomImages' => $marqueeBottom,
    'imageAlt' => 'Produk polo shirt custom Zip Zap',
])
