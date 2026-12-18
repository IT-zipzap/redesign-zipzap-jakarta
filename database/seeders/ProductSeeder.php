<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $kaos = Category::where('slug', 'kaos')->first();
        $polo = Category::where('slug', 'polo-shirt')->first();

        $kaosItems = [
            [
                'slug' => 'kaos-custom-perusahaan-cotton-combed-premium',
                'title' => 'Kaos Custom Perusahaan — Cotton Combed Premium',
                'short_description' => 'Kaos custom perusahaan berbahan Cotton Combed premium yang adem, halus, dan nyaman dipakai seharian.',
                'description' => '<p>Hasil produksi kaos custom perusahaan dengan bahan Cotton Combed kualitas terbaik dan sablon presisi.</p>',
                'price' => '55.000',
                'image' => 'produksi-kaos-custom/kaos-custom-perusahaan-cotton-combed-zipzap.webp',
                'specs' => ['Cotton Combed Premium', 'Jahitan Rantai', 'Overdeck 3 Jarum', 'Kualitas Distro'],
            ],
            [
                'slug' => 'kaos-custom-event-gathering-sablon-presisi',
                'title' => 'Kaos Custom Event & Gathering — Sablon Presisi',
                'short_description' => 'Kaos custom untuk acara event, gathering, dan komunitas dengan hasil sablon tajam dan tahan lama.',
                'description' => '<p>Produksi kaos event dan gathering dengan sablon DTF &amp; Plastisol presisi tinggi.</p>',
                'price' => '55.000',
                'image' => 'produksi-kaos-custom/kaos-custom-event-gathering-sablon-zipzap.webp',
                'specs' => ['Sablon DTF & Plastisol', 'Cotton Combed 30s', 'Warna Tajam', 'Min. Order 24 pcs'],
            ],
            [
                'slug' => 'kaos-seragam-tim-jahitan-rantai-standar-distro',
                'title' => 'Kaos Seragam Tim — Jahitan Rantai Standar Distro',
                'short_description' => 'Kaos seragam kantor dan tim dengan jahitan rantai rapi standar distro.',
                'description' => '<p>Kaos seragam tim perusahaan dengan finishing jahitan rantai dan bahan katun adem.</p>',
                'price' => '58.000',
                'image' => 'produksi-kaos-custom/kaos-seragam-tim-jahitan-rantai-zipzap.webp',
                'specs' => ['Jahitan Rantai', 'Standar Distro', 'Cotton Combed 24s/30s', 'QC Ketat'],
            ],
            [
                'slug' => 'kaos-merchandise-brand-bahan-adem-nyaman',
                'title' => 'Kaos Merchandise Brand — Bahan Adem & Nyaman',
                'short_description' => 'Kaos merchandise brand dengan tekstur lembut, menyerap keringat, dan nyaman digunakan.',
                'description' => '<p>Kaos merchandise custom untuk kebutuhan branding perusahaan maupun komunitas.</p>',
                'price' => '60.000',
                'image' => 'produksi-kaos-custom/kaos-merchandise-brand-cotton-combed-zipzap.webp',
                'specs' => ['100% Cotton Combed', 'Menyerap Keringat', 'Sablon Tahan Cuci', 'Custom Label'],
            ],
            [
                'slug' => 'seragam-kerja-lapangan-komunitas-zipzap',
                'title' => 'Seragam Kerja Lapangan & Komunitas ZIPZAP',
                'short_description' => 'Seragam kerja lapangan dan komunitas yang kuat, fungsional, dan nyaman dipakai di luar ruangan.',
                'description' => '<p>Produksi seragam kerja lapangan dan komunitas dengan material berkualitas tinggi.</p>',
                'price' => '85.000',
                'image' => 'produksi-kaos-custom/konveksi-rompi-seragam-kerja-zipzap.webp',
                'specs' => ['Bahan Kuat & Awet', 'Jahitan Bartack', 'Nyaman di Lapangan', 'Custom Logo'],
            ],
        ];

        foreach ($kaosItems as $item) {
            Product::updateOrCreate(['slug' => $item['slug']], array_merge($item, [
                'category_id' => $kaos?->id,
                'is_active' => true,
            ]));
        }

        $poloItems = [
            [
                'slug' => 'polo-pt-lintec-indonesia-lacoste-hitam-list-oranye',
                'title' => 'PT Lintec Indonesia — Polo Lacoste Hitam List Oranye',
                'short_description' => 'Polo shirt seragam perusahaan PT Lintec Indonesia berbahan Lacoste hitam dengan aksen list oranye.',
                'description' => '<p>Polo shirt seragam perusahaan PT Lintec Indonesia menggunakan bahan CVC Lacoste premium dan bordir komputer presisi.</p>',
                'price' => '93.000',
                'image' => 'katalog/poloshirt-seragam-perusahaan-lintec.webp',
                'specs' => ['Bahan CVC Lacoste', 'Kerah Rib List Oranye', 'Bordir Komputer', 'Min. Order 36 pcs'],
            ],
            [
                'slug' => 'polo-pt-ormat-navy-bordir-komputer',
                'title' => 'PT Ormat — Polo Navy Bordir Komputer',
                'short_description' => 'Polo shirt seragam kantor PT Ormat warna navy dengan bordir komputer rapi dan tahan lama.',
                'description' => '<p>Polo shirt seragam kantor PT Ormat berbahan Lacoste nyaman dengan detail bordir komputer.</p>',
                'price' => '93.000',
                'image' => 'katalog/poloshirt-seragam-kantor-ormat.webp',
                'specs' => ['Bahan CVC Lacoste', 'Warna Navy Elegan', 'Bordir Komputer', 'Kerah Rib Premium'],
            ],
            [
                'slug' => 'polo-sicer-indonesia-putih-list-kerah-merah',
                'title' => 'Sicer Indonesia — Polo Putih List Kerah Merah',
                'short_description' => 'Polo shirt seragam kantor Sicer Indonesia warna putih bersih dengan kombinasi list kerah merah.',
                'description' => '<p>Polo shirt seragam kantor Sicer Indonesia dengan potongan rapi dan kerah rib kombinasi merah.</p>',
                'price' => '93.000',
                'image' => 'katalog/poloshirt-seragam-kantor-sicer.webp',
                'specs' => ['Bahan CVC Lacoste', 'List Kerah Merah', 'Bordir Komputer', 'Nyaman Dipakai'],
            ],
            [
                'slug' => 'polo-bakti-bca-lengan-panjang-kombinasi-batik',
                'title' => 'Bakti BCA — Polo Lengan Panjang Kombinasi Batik',
                'short_description' => 'Polo shirt seragam Bakti BCA model lengan panjang dengan sentuhan kombinasi batik eksklusif.',
                'description' => '<p>Polo shirt seragam Bakti BCA lengan panjang dengan kombinasi motif batik dan bordir logo rapi.</p>',
                'price' => '110.000',
                'image' => 'katalog/konveksi-kemeja-seragam-kantor-zipzap.webp',
                'specs' => ['Lengan Panjang', 'Kombinasi Batik', 'Bordir Komputer', 'Kualitas Korporat'],
            ],
            [
                'slug' => 'polo-medical-clinic-pt-gpm-maroon-kerah-kontras',
                'title' => 'Medical Clinic PT GPM — Polo Maroon Kerah Kontras',
                'short_description' => 'Polo shirt seragam Medical Clinic PT GPM warna maroon dengan kerah kontras yang profesional.',
                'description' => '<p>Polo shirt seragam Medical Clinic PT GPM berbahan adem dan nyaman untuk aktivitas harian.</p>',
                'price' => '95.000',
                'image' => 'katalog/konveksi-jaket-custom-perusahaan-zipzap.webp',
                'specs' => ['Bahan CVC Lacoste', 'Kerah Kontras', 'Bordir Komputer', 'Adem & Rapi'],
            ],
            [
                'slug' => 'polo-pt-goodhope-custom-two-tone-diagonal',
                'title' => 'PT Goodhope — Polo Custom Two-Tone Diagonal',
                'short_description' => 'Polo shirt custom two-tone diagonal untuk PT Goodhope dengan jahitan presisi.',
                'description' => '<p>Polo shirt custom two-tone diagonal untuk PT Goodhope dengan kombinasi warna modern.</p>',
                'price' => '98.000',
                'image' => 'katalog/konveksi-jersey-custom-zipzap.webp',
                'specs' => ['Desain Two-Tone', 'Potongan Diagonal', 'Bordir Komputer', 'Bahan Premium'],
            ],
            [
                'slug' => 'polo-seragam-korporat-lengan-panjang-3-warna',
                'title' => 'Seragam Korporat — Polo Lengan Panjang 3 Warna',
                'short_description' => 'Polo shirt kombinasi 3 warna model lengan panjang untuk seragam korporat.',
                'description' => '<p>Polo shirt seragam korporat lengan panjang dengan kombinasi 3 warna yang elegan dan profesional.</p>',
                'price' => '105.000',
                'image' => 'katalog/poloshirt-seragam-bank-bca.webp',
                'specs' => ['Kombinasi 3 Warna', 'Lengan Panjang', 'Bordir Komputer', 'Standar Korporat'],
            ],
        ];

        foreach ($poloItems as $item) {
            Product::updateOrCreate(['slug' => $item['slug']], array_merge($item, [
                'category_id' => $polo?->id,
                'is_active' => true,
            ]));
        }
    }
}
