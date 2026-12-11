<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogHeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogHeroSlideController extends Controller
{
    public function index()
    {
        $slides = BlogHeroSlide::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.blog.hero', compact('slides'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'alt' => 'nullable|string|max:255',
        ]);

        BlogHeroSlide::create([
            'image' => $request->file('image')->store('blog/hero', 'public'),
            'alt' => $request->input('alt'),
            'sort_order' => (BlogHeroSlide::max('sort_order') ?? 0) + 1,
            'is_active' => true,
        ]);

        return back()->with('success', 'Gambar hero berhasil ditambahkan.');
    }

    public function update(Request $request, BlogHeroSlide $blogHeroSlide)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'alt' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data = [
            'alt' => $request->input('alt'),
            'sort_order' => (int) $request->input('sort_order', $blogHeroSlide->sort_order),
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($blogHeroSlide->image);
            $data['image'] = $request->file('image')->store('blog/hero', 'public');
        }

        $blogHeroSlide->update($data);

        return back()->with('success', 'Gambar hero berhasil diperbarui.');
    }

    public function destroy(BlogHeroSlide $blogHeroSlide)
    {
        Storage::disk('public')->delete($blogHeroSlide->image);
        $blogHeroSlide->delete();

        return back()->with('success', 'Gambar hero berhasil dihapus.');
    }
}
