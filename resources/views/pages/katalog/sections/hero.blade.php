@php
    $waNumber = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '6281911377827');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
    $waMessage = urlencode('Halo Zip Zap Konveksi, saya ingin konsultasi kebutuhan produk konveksi custom.');

    $img = fn (string $file) => asset('assets/images/katalog/' . rawurlencode($file));

    $marqueeTop = [
        $img('konveksi-jaket-custom-perusahaan-zipzap.webp'),
        $img('poloshirt-seragam-bank-bca.webp'),
        $img('konveksi-jersey-custom-zipzap.webp'),
        $img('poloshirt-seragam-kantor-ormat.webp'),
        $img('produksi-kaos-custom-perusahaan-zipzap.webp'),
        $img('poloshirt-seragam-kantor-sicer.webp'),
    ];

    $marqueeBottom = [
        $img('poloshirt-seragam-perusahaan-lintec.webp'),
        $img('konveksi-kemeja-seragam-kantor-zipzap.webp'),
        $img('poloshirt-seragam-bank-bca.webp'),
        $img('polo-shirt-custom-seragam-zipzap.webp'),
        $img('poloshirt-seragam-kantor-ormat.webp'),
        $img('konveksi-rompi-seragam-kerja-zipzap.webp'),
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
