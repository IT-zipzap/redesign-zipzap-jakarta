<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\LandingPageContent;

class LandingPageSeeder extends Seeder
{
    public function run()
    {
        $types = ['kaos', 'polo'];
        
        foreach ($types as $type) {
            $isPolo = ($type === 'polo');
            
            $contents = [
                'hero' => [
                    'badge' => 'Vendor Seragam Perusahaan',
                    'title' => $isPolo ? 'Pusat Konveksi Polo Shirt <span class="text-zipzap-red"><br>Premium Corporate</span>' : 'Pusat Konveksi Kaos <span class="text-zipzap-red"><br>Seragam Corporate</span>',
                    'subtitle' => 'Jasa Konveksi berpengalaman lebih dari 10 tahun. Siap melayani kebutuhan seragam kantor, instansi, dan komunitas Anda.',
                    'cta_text' => 'Konsultasi Sekarang',
                    'cta_link' => '#contact',
                ],
                'about' => [
                    'badge' => 'Tentang Kami',
                    'title' => 'Zipzap <span class="text-zipzap-red italic">Corporation</span>',
                    'description' => 'Zipzap Corporation dirintis sejak tahun 2008 sebagai vendor konveksi ' . ($isPolo ? 'poloshirt (kaos polo)' : 'kaos & poloshirt (kaos polo)') . ' custom. Kami hadir untuk membantu perusahaan, instansi, dan lembaga untuk mendapatkan vendor yang dapat diandalkan dalam memproduksi seragam kantor dengan kualitas terbaik.',
                    'experience_number' => '13+',
                    'experience_unit' => 'Tahun',
                    'experience_text' => 'Pengalaman di industri konveksi & garment.',
                    'processes' => ['Cutting (Potong)', 'Printing (Sablon/Bordir)', 'Sewing (Jahit)', 'Finishing (QC/Packing)'],
                ],
                'features' => [
                    'badge' => 'Our Guarantees',
                    'title' => 'Mengapa Harus <span class="text-zipzap-red italic">Zipzap?</span>',
                    'list' => [
                        ['title' => 'Garansi Tepat <br> Waktu', 'desc' => 'Pesanan Anda terlambat 1 hari tanpa konfirmasi? <span class="text-zipzap-red font-bold">STOP bayar pelunasan</span>.'],
                        ['title' => 'Garansi Hasil <br> Produksi', 'desc' => 'Jika barang Anda tidak sesuai pesanan? <span class="text-zipzap-red font-bold">100% Kami ganti baru</span>.'],
                        ['title' => 'Gratis Sampel <br> Produk', 'desc' => 'Anda bosan janji manis? Kami kirim <span class="text-zipzap-red font-bold">sampel gratis</span> untuk pengujian.'],
                        ['title' => 'Proses Produksi <br> Cepat', 'desc' => 'Selamatkan event Anda. Bikin seragam dalam <span class="text-zipzap-red font-bold">hitungan hari</span> saja.'],
                    ],
                ],
                'solusi' => [
                    'badge' => 'Solusi Produksi',
                    'title' => 'Hasilkan Seragam Premium <span class="text-zipzap-red italic">Tanpa Drama</span>',
                    'problems_title' => 'Pernah Ngalamin Bikin Seragam Tapi Hasilnya...',
                    'solutions_title' => 'Bersama Zipzap, Semua Jadi Terjamin:',
                    'problems' => [
                        ['title' => 'Bahan Panas & Luntur', 'desc' => 'Kualitas kain rendah yang tidak nyaman dipakai seharian.', 'icon_svg' => '<svg class="w-6 h-6 text-slate-400 group-hover:text-zipzap-red" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>'],
                        ['title' => 'Admin Slow Respon', 'desc' => 'Bikin emosi karena tanya status pesanan sangat lambat.', 'icon_svg' => '<svg class="w-6 h-6 text-slate-400 group-hover:text-zipzap-red" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>'],
                        ['title' => 'Jahitan Tidak Rapi', 'desc' => 'Hasil akhir berantakan dan tidak layak untuk profesional.', 'icon_svg' => '<svg class="w-6 h-6 text-slate-400 group-hover:text-zipzap-red" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>'],
                    ],
                    'solutions' => [
                        ['title' => '100% Cotton Combed', 'desc' => 'Bahan adem, lembut, menyerap keringat, dan warna awet bertahun-tahun.', 'icon_svg' => '<svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>'],
                        ['title' => 'Fast Response 24/7', 'desc' => 'Update progres produksi rutin tanpa perlu Anda kejar-kejar.', 'icon_svg' => '<svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>'],
                        ['title' => 'Standar Garment', 'desc' => 'Jahitan rantai super rapi, overdeck 3 benang setara brand retail.', 'icon_svg' => '<svg class="w-6 h-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>'],
                    ]
                ],
                'portfolio' => [
                    'title' => 'Kualitas Tanpa Kompromi',
                    'items' => [
                        ['label' => 'Seragam PT Telkom'],
                        ['label' => 'Seragam Bank Mandiri'],
                        ['label' => 'Kaos Event Pertamina']
                    ]
                ],
                'pricing' => [
                    'packages' => [
                        ['name' => 'Basic Class', 'price' => '59.000', 'note' => 'Minimal Order 50 Pcs', 'features' => ['Bahan TC / PE', 'Sablon Rubber 2 Warna', 'Jahitan Rantai', 'Free Packing Plastik']],
                        ['name' => 'Premium Class', 'price' => '75.000', 'note' => 'Minimal Order 36 Pcs', 'features' => ['Cotton Combed 30s', 'Sablon Plastisol / Bordir', 'Jahitan Standar Distro', 'Free Desain & Sampel']]
                    ]
                ],
                'faq' => [
                    'items' => [
                        ['q' => 'Berapa minimal order (MOQ)?', 'a' => 'Minimal order kami adalah 36 pcs untuk desain yang sama.'],
                        ['q' => 'Berapa lama proses produksi?', 'a' => 'Waktu pengerjaan normal adalah 10-14 hari kerja setelah desain dan DP disetujui. Bisa lebih cepat dengan layanan kilat.']
                    ]
                ],
                'testimonial' => [
                    'items' => [
                        ['name' => 'Budi Santoso', 'role' => 'HRD Manager PT Maju Jaya', 'quote' => 'Luar biasa! Seragam kantor kami selesai lebih cepat dari target dengan kualitas jahitan yang sangat memuaskan.']
                    ]
                ]
            ];

            foreach ($contents as $section => $data) {
                LandingPageContent::updateOrCreate(
                    ['landing_type' => $type, 'section' => $section],
                    ['content' => $data]
                );
            }
        }
    }
}
