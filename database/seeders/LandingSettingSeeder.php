<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LandingSetting;

class LandingSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'hero_title' => 'Solusi Konveksi & Sablon <br> Kualitas <span class="text-slate-950">Tanpa Kompromi.</span>',
            'hero_subtitle' => 'Zipzap Corporation adalah vendor konveksi & sablon terbaik di Yogyakarta. Spesialis produksi kaos custom, polo shirt, kemeja, dan seragam kualitas premium dengan pengerjaan cepat.',
            'stat1_value' => '1000+',
            'stat1_label' => 'SKU Produk Per Tahun',
            'stat2_value' => '500+',
            'stat2_label' => 'Pelanggan Puas',
            'stat3_value' => '10+',
            'stat3_label' => 'Tahun Pengalaman',
            'stat4_value' => '100%',
            'stat4_label' => 'Garansi Kualitas',
        ];

        foreach ($settings as $key => $value) {
            LandingSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
