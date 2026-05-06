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
        $kemeja = Category::where('slug', 'kemeja')->first();

        // Kaos
        Product::updateOrCreate(['slug' => 'kaos-cotton-combed-30s'], [
            'category_id' => $kaos->id,
            'title' => 'Kaos Cotton Combed 30s',
            'slug' => 'kaos-cotton-combed-30s',
            'short_description' => 'Bahan katun 100% yang adem and nyaman digunakan sehari-hari.',
            'description' => '<p>Kaos premium dengan bahan katun combed 30s kualitas terbaik.</p>',
            'price' => '55.000',
            'image' => null,
            'specs' => ['Cotton Combed 30s', 'Jahitan Rantai', 'Overdeck 3 Jarum', 'Kualitas Distro'],
        ]);

        // Polo
        Product::updateOrCreate(['slug' => 'polo-cvc-lacoste'], [
            'category_id' => $polo->id,
            'title' => 'Polo CVC Lacoste',
            'slug' => 'polo-cvc-lacoste',
            'short_description' => 'Bahan lembut, menyerap keringat, and tahan lama.',
            'description' => '<p>Polo shirt dengan bahan CVC Lacoste yang sangat nyaman.</p>',
            'price' => '93.000',
            'image' => null,
            'specs' => ['Bahan CVC Lacoste', 'Kerah Rib Premium', 'Bordir Komputer', 'Min. Order 36 pcs'],
        ]);

        // Kemeja
        Product::updateOrCreate(['slug' => 'kemeja-pdh-nagatta-drill'], [
            'category_id' => $kemeja->id,
            'title' => 'Kemeja PDH Nagatta Drill',
            'slug' => 'kemeja-pdh-nagatta-drill',
            'short_description' => 'Bahan Nagatta Drill, awet and warna tidak mudah pudar.',
            'description' => '<p>Kemeja PDH dengan bahan Nagatta Drill standar instansi.</p>',
            'price' => '155.000',
            'image' => null,
            'specs' => ['Nagatta Drill', 'Jahitan Double Stitch', 'Bordir Komputer', 'Min. Order 36 pcs'],
        ]);
    }
}
