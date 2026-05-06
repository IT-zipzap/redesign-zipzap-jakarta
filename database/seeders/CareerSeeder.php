<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CareerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jobs = [
            [
                'title' => 'Social Media Creative Executive',
                'slug' => 'social-media-creative-executive',
                'location' => 'Kab. Bantul, DI Yogyakarta',
                'salary' => 'Rp 2 jt-2,5 jt',
                'employment_type' => 'Penuh Waktu',
                'experience' => '1-3 tahun',
                'education' => 'Minimal Diploma (D3)',
                'skills' => ['Content Marketing', 'Copywriting', 'Social Media Management'],
                'company_name' => 'ZipZap Corporation',
                'is_active' => true,
                'status' => 'open',
                'description' => 'Kami mencari individu kreatif untuk mengelola konten media sosial ZipZap.'
            ],
            [
                'title' => 'Desainer Grafis',
                'slug' => 'desainer-grafis',
                'location' => 'Kab. Bantul, DI Yogyakarta',
                'salary' => 'Rp 2,2 jt-2,5 jt',
                'employment_type' => 'Penuh Waktu',
                'experience' => '1-3 tahun',
                'education' => 'Minimal Diploma (D3)',
                'skills' => ['Adobe XD', 'Photoshop', 'Illustrator', 'UI/UX Design'],
                'company_name' => 'ZipZap Corporation',
                'is_active' => true,
                'status' => 'open',
                'description' => 'Membangun identitas visual yang kuat untuk produk-produk ZipZap.'
            ],
            [
                'title' => 'Staff Customer Relationship Executive (CRE)',
                'slug' => 'staff-cre',
                'location' => 'Kab. Bantul, DI Yogyakarta',
                'salary' => 'Rp 2 jt-3 jt',
                'employment_type' => 'Penuh Waktu',
                'experience' => '1-3 tahun',
                'education' => 'Minimal Diploma (D3)',
                'skills' => ['Customer Relationship', 'Communication', 'CRM'],
                'company_name' => 'ZipZap Corporation',
                'is_active' => true,
                'status' => 'open',
                'description' => 'Menjalin hubungan baik dengan pelanggan dan memastikan kepuasan mereka.'
            ],
            [
                'title' => 'Customer Service Executive',
                'slug' => 'customer-service-executive',
                'location' => 'Kab. Bantul, DI Yogyakarta',
                'salary' => 'Rp 2 jt-3 jt',
                'employment_type' => 'Penuh Waktu',
                'experience' => '1-3 tahun',
                'education' => 'Minimal Sarjana (S1)',
                'skills' => ['Teamwork', 'Patience', 'Problem Solving'],
                'company_name' => 'ZipZap Corporation',
                'is_active' => true,
                'status' => 'open',
                'description' => 'Memberikan layanan terbaik bagi pelanggan setia ZipZap.'
            ],
            [
                'title' => 'Supervisor Marketing & Sales',
                'slug' => 'supervisor-marketing-sales',
                'location' => 'Kab. Bantul, DI Yogyakarta',
                'salary' => 'Rp 3 jt-4 jt',
                'employment_type' => 'Penuh Waktu',
                'experience' => '1-3 tahun',
                'education' => 'Minimal Sarjana (S1)',
                'skills' => ['Google Ads', 'Market Analysis', 'Leadership'],
                'company_name' => 'ZipZap Corporation',
                'is_active' => true,
                'status' => 'open',
                'description' => 'Memimpin tim pemasaran untuk mencapai target penjualan perusahaan.'
            ],
        ];

        foreach ($jobs as $job) {
            \App\Models\Career::updateOrCreate(['slug' => $job['slug']], $job);
        }
    }
}
