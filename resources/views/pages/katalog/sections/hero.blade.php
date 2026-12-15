@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waMessage = urlencode('Halo Zip Zap Konveksi, saya ingin konsultasi kebutuhan produk konveksi custom.');

    $img = fn (string $file) => asset('assets/images/site-assets/' . rawurlencode($file));

    $marqueeTop = [
        $img('poloshirt seragam perusahaan lintec.webp'),
        $img('produk-polo2.webp'),
        $img('kaos gathering labiru tour.webp'),
        $img('kaos merchandise rapid tyres.webp'),
        $img('model-polo-klasik.webp'),
        $img('kaos event jict.webp'),
    ];

    $marqueeBottom = [
        $img('produk-kemeja1.webp'),
        $img('produk-kemeja2.webp'),
        $img('poloshirt seragam bank bca.webp'),
        $img('poloshirt seragam kantor ormat.webp'),
        $img('model-polo-raglan.webp'),
        $img('kaos acara matari.webp'),
    ];
@endphp

@include('components.shared.marquee-hero', [
    'badge' => 'REFERENSI SERAGAM & APPAREL',
    'heading' => 'Referensi Seragam Custom untuk',
    'headingAccent' => 'Berbagai Kebutuhan Perusahaan',
    'lines' => ['Temukan inspirasi model seragam, kaos, polo shirt, dan kemeja dengan berbagai pilihan desain untuk kebutuhan perusahaan, instansi, maupun komunitas.'],
    'ctaLabel' => 'Jelajahi Katalog',
    'ctaHref' => '#katalog-produk',
    'waUrl' => 'https://wa.me/' . $waNumber . '?text=' . $waMessage,
    'topImages' => $marqueeTop,
    'bottomImages' => $marqueeBottom,
    'imageAlt' => 'Produk konveksi Zip Zap',
])
