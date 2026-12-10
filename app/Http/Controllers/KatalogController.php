<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Str;

class KatalogController extends Controller
{
    public function index()
    {
        return view('frontend.product.detail.katalog', [
            'products' => $this->products(),
            'categories' => $this->categories(),
        ]);
    }

    public function show($slug)
    {
        $all = collect($this->products());
        $product = $all->firstWhere('slug', $slug);

        abort_if(! $product, 404);

        $relatedProducts = $all
            ->where('kategori', $product['kategori'])
            ->where('slug', '!=', $slug)
            ->concat($all->where('kategori', '!=', $product['kategori']))
            ->take(3)
            ->values()
            ->all();

        return view('frontend.product.detail.produk-detail', compact('product', 'relatedProducts'));
    }

    private function categories(): array
    {
        return [
            'all' => 'Semua Produk',
            'kaos' => 'Kaos',
            'polo' => 'Polo Shirt',
            'kemeja' => 'Kemeja',
            'seragam' => 'Seragam',
        ];
    }

    private function products(): array
    {
        $dbProducts = Product::with('category')
            ->where('is_active', true)
            ->latest()
            ->get();

        if ($dbProducts->isNotEmpty()) {
            return $dbProducts->map(function (Product $product, int $index) {
                $categorySlug = $product->category->slug ?? 'kaos';
                $kategoriKey = match ($categorySlug) {
                    'polo-shirt' => 'polo',
                    'kemeja' => 'kemeja',
                    'seragam' => 'seragam',
                    default => 'kaos',
                };
                $specs = is_array($product->specs) ? $product->specs : [];
                $mainImage = $product->image
                    ? asset('storage/' . $product->image)
                    : asset('storage/site-assets/' . rawurlencode('poloshirt seragam perusahaan lintec.webp'));
                $gallery = is_array($product->gallery) && count($product->gallery) > 0
                    ? array_map(fn ($img) => asset('storage/' . $img), $product->gallery)
                    : [$mainImage];

                return [
                    'nama' => $product->title,
                    'slug' => $product->slug,
                    'kategori' => $kategoriKey,
                    'kategori_label' => $product->category->name ?? 'Kaos',
                    'badge' => $index === 0 ? 'Best Seller' : 'Custom',
                    'gambar' => $mainImage,
                    'galeri' => $gallery,
                    'deskripsi' => $product->short_description ?: Str::limit(strip_tags($product->description ?? ''), 140),
                    'meta_title' => $product->meta_title,
                    'meta_description' => $product->meta_description,
                    'bahan' => $specs[0] ?? 'Bahan premium sesuai kebutuhan produksi.',
                    'sablon' => $specs[1] ?? 'Sablon / bordir komputer presisi.',
                    'jahitan' => $specs[2] ?? 'Jahitan rapi standar konveksi profesional.',
                    'ukuran' => ['S', 'M', 'L', 'XL', 'XXL', 'Custom'],
                    'min_order' => '50 pcs',
                    'estimasi' => '7–14 hari kerja',
                ];
            })->all();
        }

        $img = fn (string $file) => asset('storage/site-assets/' . rawurlencode($file));

        return [
            [
                'nama' => 'Polo Shirt Lacoste Pique',
                'slug' => 'polo-shirt-lacoste-pique',
                'kategori' => 'polo',
                'kategori_label' => 'Polo Shirt',
                'badge' => 'Best Seller',
                'gambar' => $img('poloshirt seragam perusahaan lintec.webp'),
                'galeri' => [
                    $img('poloshirt seragam perusahaan lintec.webp'),
                    $img('folded-polo-stack.jpg'),
                    $img('produk-polo2.jpeg'),
                    $img('polo-hero-studio.jpg'),
                ],
                'deskripsi' => 'Polo shirt korporat berbahan Lacoste CVC berpori, kerah rib kokoh, dan bordir logo presisi untuk seragam perusahaan.',
                'bahan' => 'Lacoste CVC / Cotton Pique 100% cotton combed, gramasi 200–220 gsm.',
                'sablon' => 'Bordir komputer presisi untuk logo dada & lengan; opsi sablon plastisol pada area tambahan.',
                'jahitan' => 'Jahitan rantai double-stitch pada bahu, kerah rib double-needle, dan manset anti melar.',
                'ukuran' => ['S', 'M', 'L', 'XL', 'XXL', '3XL'],
                'min_order' => 'Min. 24 pcs',
                'chip_bahan' => 'Lacoste CVC/Pique',
                'chip_sablon' => 'Bordir Komputer',
            ],
            [
                'nama' => 'Polo Custom Two-Tone',
                'slug' => 'polo-custom-two-tone',
                'kategori' => 'polo',
                'kategori_label' => 'Polo Shirt',
                'badge' => 'Custom Warna',
                'gambar' => $img('produk-polo2.jpeg'),
                'deskripsi' => 'Polo kombinasi 2–3 warna identitas perusahaan dengan bahan cotton pique lembut dan tidak mudah pudar.',
                'bahan' => 'Lacoste Cotton Pique premium, adem dan menyerap keringat.',
                'sablon' => 'Bordir logo dada kiri; sablon rubber atau DTF untuk nama & divisi.',
                'jahitan' => 'Overlock rapi, kerah & manset reinforced, serta bukaan samping anti sobek.',
                'ukuran' => ['S', 'M', 'L', 'XL', 'XXL', '3XL'],
                'min_order' => 'Min. 24 pcs',
                'chip_bahan' => 'Cotton Pique',
                'chip_sablon' => 'Custom Warna',
            ],
            [
                'nama' => 'Kaos Gathering Combed 24s/30s',
                'slug' => 'kaos-gathering-combed-24s-30s',
                'kategori' => 'kaos',
                'kategori_label' => 'Kaos',
                'badge' => 'Favorit Gathering',
                'gambar' => $img('kaos gathering labiru tour.webp'),
                'deskripsi' => 'Kaos event dan gathering berbahan cotton combed super adem dengan sablon tajam yang tahan cuci.',
                'bahan' => 'Cotton Combed 24s / 30s, soft dan breathable untuk pemakaian seharian.',
                'sablon' => 'Sablon plastisol, rubber, atau DTF full color presisi tinggi.',
                'jahitan' => 'Jahitan rantai pada kerah, pundak double-stitch, dan jahitan sisi rapi.',
                'ukuran' => ['S', 'M', 'L', 'XL', 'XXL', '3XL'],
                'min_order' => 'Min. 24 pcs',
                'chip_bahan' => 'Combed 24s/30s',
                'chip_sablon' => 'Plastisol / DTF',
            ],
            [
                'nama' => 'Kaos Merchandise & Promosi',
                'slug' => 'kaos-merchandise-promosi',
                'kategori' => 'kaos',
                'kategori_label' => 'Kaos',
                'badge' => 'Sablon Presisi',
                'gambar' => $img('kaos merchandise rapid tyres.webp'),
                'deskripsi' => 'Kaos merchandise promosi dengan opsi kemasan polybag individual dan hangtag custom brand Anda.',
                'bahan' => 'Cotton Combed 30s atau CVC, ringan dan nyaman untuk souvenir.',
                'sablon' => 'Sablon discharge, plastisol, atau DTF full color sesuai desain.',
                'jahitan' => 'Jahitan standar ekspor, kerah rib, dan finishing tanpa benang sisa.',
                'ukuran' => ['S', 'M', 'L', 'XL', 'XXL', '3XL'],
                'min_order' => 'Min. 24 pcs',
                'chip_bahan' => 'Combed 30s / CVC',
                'chip_sablon' => 'Discharge / DTF',
            ],
            [
                'nama' => 'Kemeja Seragam Korporat',
                'slug' => 'kemeja-seragam-korporat',
                'kategori' => 'kemeja',
                'kategori_label' => 'Kemeja',
                'badge' => 'Formal & Rapi',
                'gambar' => $img('produk-kemeja1.jpeg'),
                'deskripsi' => 'Kemeja seragam kantor dengan potongan formal, bahan adem, dan opsi bordir logo perusahaan.',
                'bahan' => 'Cotton Twill / TC premium, tidak mudah kusut dan nyaman dipakai seharian.',
                'sablon' => 'Bordir komputer logo dada, sablon label care & size.',
                'jahitan' => 'Jahitan kancing double, lipatan kerah press, dan jahitan sisi rapi.',
                'ukuran' => ['S', 'M', 'L', 'XL', 'XXL', '3XL'],
                'min_order' => 'Min. 24 pcs',
                'chip_bahan' => 'Cotton Twill / TC',
                'chip_sablon' => 'Bordir Komputer',
            ],
            [
                'nama' => 'Kemeja PDL Lapangan',
                'slug' => 'kemeja-pdl-lapangan',
                'kategori' => 'kemeja',
                'kategori_label' => 'Kemeja',
                'badge' => 'Lapangan',
                'gambar' => $img('produk-kemeja2.jpeg'),
                'deskripsi' => 'Kemeja PDL lapangan yang tangguh untuk tim operasional, proyek, dan instansi.',
                'bahan' => 'Drill / American Drill gramasi tebal, kuat, dan tahan gesekan.',
                'sablon' => 'Bordir nama & logo; sablon karet untuk tanda divisi.',
                'jahitan' => 'Double-stitch pada area tekanan, kantong fungsional, dan bar-tack penguat.',
                'ukuran' => ['S', 'M', 'L', 'XL', 'XXL', '3XL'],
                'min_order' => 'Min. 24 pcs',
                'chip_bahan' => 'American Drill',
                'chip_sablon' => 'Bordir / Sablon Karet',
            ],
            [
                'nama' => 'Seragam Bank & Instansi',
                'slug' => 'seragam-bank-instansi',
                'kategori' => 'seragam',
                'kategori_label' => 'Seragam',
                'badge' => 'Korporat',
                'gambar' => $img('poloshirt seragam bank bca.webp'),
                'deskripsi' => 'Seragam polo instansi dengan standar warna korporat, bordir logo, dan kualitas jahitan rapi.',
                'bahan' => 'Lacoste CVC pilihan, warna solid dan tahan pudar.',
                'sablon' => 'Bordir logo instansi; sablon nama & jabatan.',
                'jahitan' => 'Kerah rib kokoh, jahitan rantai pundak, dan manset reinforced.',
                'ukuran' => ['S', 'M', 'L', 'XL', 'XXL', '3XL'],
                'min_order' => 'Min. 50 pcs',
                'chip_bahan' => 'Lacoste CVC',
                'chip_sablon' => 'Bordir Logo',
            ],
            [
                'nama' => 'Seragam Kantor Custom',
                'slug' => 'seragam-kantor-custom',
                'kategori' => 'seragam',
                'kategori_label' => 'Seragam',
                'badge' => 'Custom Desain',
                'gambar' => $img('poloshirt seragam kantor ormat.webp'),
                'deskripsi' => 'Seragam kantor custom sesuai identitas brand, dari pemilihan bahan hingga bordir logo.',
                'bahan' => 'Lacoste Soft / PE Soft, ringan dan nyaman untuk aktivitas kantor.',
                'sablon' => 'Bordir logo; sablon DTF untuk detail desain modern.',
                'jahitan' => 'Jahitan double-needle, kerah & manset rapi, dan finishing QC ketat.',
                'ukuran' => ['S', 'M', 'L', 'XL', 'XXL', '3XL'],
                'min_order' => 'Min. 50 pcs',
                'chip_bahan' => 'Lacoste Soft / PE Soft',
                'chip_sablon' => 'Bordir / DTF',
            ],
        ];
    }
}
