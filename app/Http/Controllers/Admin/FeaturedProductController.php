<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeaturedProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FeaturedProductController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required', 
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120'
        ]);
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                if (count($images) < 5) {
                    $images[] = $image->store('featured_products', 'public');
                }
            }
        }
        FeaturedProduct::create([
            'name' => $request->name,
            'images' => $images,
            'order' => FeaturedProduct::max('order') + 1
        ]);
        return back()->with('success', 'Produk pilihan berhasil ditambahkan.');
    }

    public function update(Request $request, FeaturedProduct $featuredProduct)
    {
        $request->validate([
            'name' => 'required', 
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120'
        ]);
        $images = $featuredProduct->images ?? [];
        $currentCount = count($images);

        if ($request->hasFile('images')) {
            $newFiles = $request->file('images');
            $availableSlots = 5 - $currentCount;

            // BUG-04 FIX: Explicitly reject upload if limit already reached
            if ($availableSlots <= 0) {
                return back()->with('error', 'Produk ini sudah memiliki 5 gambar (batas maksimum). Hapus salah satu gambar terlebih dahulu sebelum menambahkan yang baru.');
            }

            foreach ($newFiles as $image) {
                if (count($images) < 5) {
                    $images[] = $image->store('featured_products', 'public');
                }
            }
        }
        $featuredProduct->update([
            'name' => $request->name,
            'images' => $images
        ]);
        return back()->with('success', 'Produk pilihan berhasil diperbarui.');
    }

    public function destroy(FeaturedProduct $featuredProduct)
    {
        if ($featuredProduct->images) {
            foreach ($featuredProduct->images as $img) {
                Storage::disk('public')->delete($img);
            }
        }
        $featuredProduct->delete();
        return back()->with('success', 'Produk pilihan berhasil dihapus.');
    }

    public function deleteImage(FeaturedProduct $featuredProduct, $index)
    {
        $images = $featuredProduct->images ?? [];
        if (isset($images[$index])) {
            Storage::disk('public')->delete($images[$index]);
            unset($images[$index]);
            $featuredProduct->update(['images' => array_values($images)]);
        }
        return back()->with('success', 'Gambar berhasil dihapus.');
    }
}
