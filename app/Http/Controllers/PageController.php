<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function caraPemesanan()
    {
        $steps = [
            [
                'num' => '01',
                'icon' => 'fa-comments',
                'title' => 'Konsultasi',
                'desc' => 'Diskusi spesifikasi model, jumlah pesanan, pemilihan kain, dan estimasi timeline pengiriman.',
                'image' => 'assets/images/cara-pemesanan/konsultasi.png',
                'image_alt' => 'Laptop dengan logo ZIPZAP untuk konsultasi pesanan seragam',
                'highlight' => false,
            ],
            [
                'num' => '02',
                'icon' => 'fa-swatchbook',
                'title' => 'Sampel & Penawaran',
                'desc' => 'Pemberian mockup digital atau proofing sampel kain dan invoice penawaran resmi transparan.',
                'image' => 'assets/images/cara-pemesanan/sampel.png',
                'image_alt' => 'Gulungan kain sampel warna navy, merah, dan abu-abu',
                'highlight' => false,
            ],
            [
                'num' => '03',
                'icon' => 'fa-gears',
                'title' => 'Produksi & QC',
                'desc' => 'Proses potong kain presisi, sablon atau bordir, jahit rapi, serta quality control berlapis setiap helai.',
                'image' => 'assets/images/cara-pemesanan/produksi.png',
                'image_alt' => 'Proses menjahit seragam merah dengan mesin jahit',
                'highlight' => false,
            ],
            [
                'num' => '04',
                'icon' => 'fa-box-open',
                'title' => 'Packing & Distribusi',
                'desc' => 'Penyetrikaan uap, pelipatan rapi, polybag individual tebal, dan pengelompokan ukuran tertata.',
                'image' => 'assets/images/cara-pemesanan/packing.png',
                'image_alt' => 'Kardus kemasan ZIPZAP siap dikirim',
                'highlight' => false,
            ],
            [
                'num' => '05',
                'icon' => 'fa-truck-fast',
                'title' => 'Pengiriman',
                'desc' => 'Ekspedisi rekanan terpercaya menjamin pesanan tiba tepat waktu di lokasi Anda se-Indonesia.',
                'image' => 'assets/images/cara-pemesanan/pengiriman.png',
                'image_alt' => 'Truk ZIPZAP Express siap mengirim pesanan',
                'highlight' => true,
            ],
        ];

        $preparations = [
            [
                'icon' => 'fa-shirt',
                'title' => 'Kebutuhan & Jumlah',
                'desc' => 'Tentukan jenis produk, jumlah pcs, dan tanggal kebutuhan agar tim dapat menyusun estimasi produksi.',
            ],
            [
                'icon' => 'fa-palette',
                'title' => 'Desain & Logo',
                'desc' => 'Siapkan file logo vektor atau referensi desain. Tim kami membantu membuat mockup sebelum produksi.',
            ],
            [
                'icon' => 'fa-ruler-combined',
                'title' => 'Ukuran',
                'desc' => 'Gunakan panduan ukuran resmi ZIPZAP untuk menentukan size chart kaos, polo, atau kemeja.',
            ],
            [
                'icon' => 'fa-layer-group',
                'title' => 'Bahan & Budget',
                'desc' => 'Pilih bahan, warna, dan teknik sablon atau bordir sesuai kebutuhan dan budget perusahaan.',
            ],
        ];

        return view('pages.cara-pemesanan.index', compact('steps', 'preparations'));
    }

    public function panduanUkuran(Request $request)
    {
        $charts = config('size-charts.categories');
        $active = $request->query('kategori', 'kaos');

        if (! isset($charts[$active])) {
            $active = 'kaos';
        }

        return view('pages.panduan-ukuran.index', [
            'charts' => $charts,
            'active' => $active,
            'tolerance' => config('size-charts.tolerance'),
            'note' => config('size-charts.note'),
        ]);
    }

    public function faq()
    {
        return view('pages.faq.index', [
            'faqCategories' => config('faqs.categories'),
            'faqItems' => config('faqs.items'),
        ]);
    }

    public function kontak()
    {
        return view('pages.kontak.index');
    }
}
