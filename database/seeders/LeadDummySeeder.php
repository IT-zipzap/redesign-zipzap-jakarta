<?php

namespace Database\Seeders;

use App\Models\Lead;
use Illuminate\Database\Seeder;

class LeadDummySeeder extends Seeder
{
    public function run(): void
    {
        $sources = ['company_profile', 'proposal', 'contact_form', 'ads_kaos', 'ads_polo', 'contact_form_ads'];
        $names = [
            'Budi Santoso', 'Siti Rahayu', 'Ahmad Fauzi', 'Dewi Lestari', 'Rizky Pratama',
            'Nurul Hidayah', 'Fajar Kurniawan', 'Maya Putri', 'Hendra Wijaya', 'Rina Susanti',
            'Doni Setiawan', 'Fitri Handayani', 'Agus Purnomo', 'Lina Marlina', 'Bayu Aditya',
            'Nanda Permata', 'Wahyu Saputra', 'Intan Sari', 'Reza Firmansyah', 'Yuni Astuti',
            'Taufik Hidayat', 'Sari Wulandari', 'Erik Prasetyo', 'Anisa Rahmawati', 'Gilang Ramadhan',
            'Dina Fitriani', 'Arif Rahman', 'Novi Anggraini', 'Hadi Susanto', 'Windi Pratiwi',
        ];
        $institutions = [
            'PT Maju Bersama', 'CV Karya Mandiri', 'Universitas Negeri Jakarta', 'SMA Negeri 5 Jakarta',
            'PT Teknologi Nusantara', 'Yayasan Peduli Bangsa', 'Koperasi Sejahtera', 'PT Global Solusi',
            'SMAN 1 Bekasi', 'Distro Kaos Bandung', 'PT Textile Indonesia', 'Komunitas UMKM',
            'Klub Futsal Persada', 'Pemuda RT 03', 'PT Apparel Express', null, null,
        ];

        foreach ($names as $i => $name) {
            $source = $sources[$i % count($sources)];
            Lead::create([
                'name'        => $name,
                'institution' => $institutions[$i % count($institutions)],
                'whatsapp'    => '08' . rand(10000000, 99999999),
                'email'       => strtolower(str_replace(' ', '.', $name)) . '@gmail.com',
                'source'      => $source,
                'metadata'    => $source === 'proposal' ? ['jumlah_pcs' => rand(50, 500), 'jenis_produk' => 'Kaos Cotton', 'catatan' => 'Butuh sample dulu'] : null,
                'created_at'  => now()->subDays(rand(1, 120))->subHours(rand(0, 23)),
                'updated_at'  => now(),
            ]);
        }
    }
}
