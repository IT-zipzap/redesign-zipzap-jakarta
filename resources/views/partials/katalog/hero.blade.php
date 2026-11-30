@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waMessage = urlencode('Halo Zip Zap Konveksi, saya ingin konsultasi kebutuhan produk konveksi custom.');

    $img = fn (string $file) => asset('storage/site-assets/' . rawurlencode($file));

    $marqueeTop = [
        $img('poloshirt seragam perusahaan lintec.webp'),
        $img('produk-polo2.jpeg'),
        $img('kaos gathering labiru tour.webp'),
        $img('kaos merchandise rapid tyres.webp'),
        $img('model-polo-klasik.jpg'),
        $img('kaos event jict.webp'),
    ];

    $marqueeBottom = [
        $img('produk-kemeja1.jpeg'),
        $img('produk-kemeja2.jpeg'),
        $img('poloshirt seragam bank bca.webp'),
        $img('poloshirt seragam kantor ormat.webp'),
        $img('model-polo-raglan.jpg'),
        $img('kaos acara matari.webp'),
    ];
@endphp

@include('partials.marquee-hero', [
    'badge' => 'Katalog Produk',
    'heading' => 'Produk Konveksi Custom yang',
    'headingAccent' => 'Rapi & Tepat Waktu',
    'lines' => ['Satu pesanan. Satu standar kualitas.', 'Harga jelas, dikerjakan sesuai brief.'],
    'ctaLabel' => 'Jelajahi Katalog',
    'ctaHref' => '#katalog-produk',
    'waUrl' => 'https://wa.me/' . $waNumber . '?text=' . $waMessage,
    'topImages' => $marqueeTop,
    'bottomImages' => $marqueeBottom,
    'imageAlt' => 'Produk konveksi Zip Zap',
])
