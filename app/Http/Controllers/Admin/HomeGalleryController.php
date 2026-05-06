<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HomeGallery;
use Illuminate\Support\Facades\Storage;

class HomeGalleryController extends Controller
{
    public function index()
    {
        $galleries = HomeGallery::orderBy('sort_order')->get();
        return view('admin.home-galleries.index', compact('galleries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:4096',
        ]);

        $path = 'storage/' . $request->file('image')->store('galleries', 'public');

        HomeGallery::create([
            'title' => $request->title,
            'image' => $path,
            'sort_order' => HomeGallery::max('sort_order') + 1,
        ]);

        return redirect()->route('admin.home')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function update(Request $request, HomeGallery $homeGallery)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:4096',
        ]);

        $data = ['title' => $request->title];

        if ($request->hasFile('image')) {
            $oldImage = str_replace('storage/', '', $homeGallery->image);
            if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
            $data['image'] = 'storage/' . $request->file('image')->store('galleries', 'public');
        }

        $homeGallery->update($data);

        return redirect()->route('admin.home')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(HomeGallery $homeGallery)
    {
        $oldImage = str_replace('storage/', '', $homeGallery->image);
        if ($oldImage && Storage::disk('public')->exists($oldImage)) {
            Storage::disk('public')->delete($oldImage);
        }

        $homeGallery->delete();
        return redirect()->back()->with('success', 'Foto galeri berhasil dihapus.');
    }
}
