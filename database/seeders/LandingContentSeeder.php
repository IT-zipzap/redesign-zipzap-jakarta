<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Feature;
use App\Models\HomeGallery;
use App\Models\Client;
use App\Models\Category;

class LandingContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Features
        $features = [
            [
                'title' => 'Proses Produksi Cepat',
                'description' => 'Kapasitas produksi yang besar memungkinkan kami menyelesaikan pesanan Anda dengan cepat.',
                'image' => 'tesImage/garansiwaktu.png',
                'sort_order' => 1
            ],
            [
                'title' => 'Garansi Tepat Waktu',
                'description' => 'Kami berkomitmen menyelesaikan setiap pesanan sesuai jadwal yang telah disepakati.',
                'image' => 'tesImage/cepat.png',
                'sort_order' => 2
            ],
            [
                'title' => 'Gratis Sampel Produk',
                'description' => 'Kami menyediakan sampel produk agar Anda dapat melihat langsung kualitas produk sebelum memesan.',
                'image' => 'tesImage/sampel.png',
                'sort_order' => 3
            ],
            [
                'title' => 'Garansi Hasil Produksi',
                'description' => 'Setiap produk diproses dengan standar kualitas yang ketat, sehingga hasilnya memuaskan.',
                'image' => 'tesImage/garansiproduksi.png',
                'sort_order' => 4
            ],
        ];

        foreach ($features as $f) {
            Feature::updateOrCreate(['title' => $f['title']], $f);
        }

        // 2. Home Gallery (Customer Results)
        $galleries = [
            ['title' => 'Seragam Instansi', 'image' => 'Referensi Web Zipzap/fotoclient1.jpg', 'sort_order' => 1],
            ['title' => 'Merchandise Event Marathon', 'image' => 'Referensi Web Zipzap/fotoclient2.jpg', 'sort_order' => 2],
            ['title' => 'Polo Shirt Tech Startup', 'image' => 'Referensi Web Zipzap/fotoclient3.jpg', 'sort_order' => 3],
            ['title' => 'Safety Jacket Tambang', 'image' => 'Referensi Web Zipzap/fotoclient4.jpg', 'sort_order' => 4],
            ['title' => 'Seragam Lapangan', 'image' => 'Referensi Web Zipzap/fotoclient5.jpeg', 'sort_order' => 5],
            ['title' => 'Kaos Komunitas', 'image' => 'Referensi Web Zipzap/fotoclient6.jpg', 'sort_order' => 6],
        ];

        foreach ($galleries as $g) {
            HomeGallery::updateOrCreate(['image' => $g['image']], $g);
        }

        // 3. Clients (Trusted By)
        $clients = [
            ['name' => 'Google', 'logo' => 'https://www.vectorlogo.zone/logos/google/google-ar21.svg'],
            ['name' => 'Amazon', 'logo' => 'https://www.vectorlogo.zone/logos/amazon/amazon-ar21.svg'],
            ['name' => 'Microsoft', 'logo' => 'https://www.vectorlogo.zone/logos/microsoft/microsoft-ar21.svg'],
            ['name' => 'Spotify', 'logo' => 'https://www.vectorlogo.zone/logos/spotify/spotify-ar21.svg'],
            ['name' => 'IBM', 'logo' => 'https://www.vectorlogo.zone/logos/ibm/ibm-ar21.svg'],
        ];

        foreach ($clients as $c) {
            Client::updateOrCreate(['name' => $c['name']], $c);
        }

        // 4. Featured Categories
        // Find existing categories and mark them as featured with some dummy gallery
        $cats = Category::whereIn('slug', ['kaos', 'polo-shirt', 'kemeja'])->get();
        foreach ($cats as $cat) {
            $cat->update([
                'show_on_landing' => true,
                'landing_gallery' => [
                    "tesImage/{$cat->slug}1.png",
                    "tesImage/{$cat->slug}2.png",
                    "tesImage/{$cat->slug}3.png",
                    "tesImage/{$cat->slug}4.png",
                    "tesImage/{$cat->slug}5.png",
                ]
            ]);
        }
    }
}
