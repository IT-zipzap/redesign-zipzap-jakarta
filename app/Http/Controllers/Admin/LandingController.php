<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\LandingSetting;
use App\Models\Category;
use App\Models\Feature;
use App\Models\Client;
use App\Models\HomeGallery;
use App\Models\Testimonial;
use App\Providers\AppServiceProvider;

class LandingController extends Controller
{
    public function index()
    {
        $settings = LandingSetting::pluck('value', 'key')->all();
        $clients = Client::orderBy('sort_order')->get();
        $features = Feature::orderBy('sort_order')->get();
        $galleries = HomeGallery::orderBy('sort_order')->get();
        $featuredProducts = \App\Models\FeaturedProduct::orderBy('order')->get();
        $faqs = \App\Models\Faq::orderBy('sort_order')->get();
        $testimonials = Testimonial::orderBy('sort_order')->get();

        return view('admin.home.index', compact('settings', 'clients', 'features', 'featuredProducts', 'galleries', 'faqs', 'testimonials'));
    }

    public function updateSettings(Request $request)
    {
        $data = $request->except('_token');
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'];

        foreach ($data as $key => $value) {
            if ($request->hasFile($key)) {
                $file = $request->file($key);

                // BUG-05 FIX: Validate MIME type for all uploaded files
                if (!in_array($file->getMimeType(), $allowedMimes)) {
                    return back()->with('error', "File '{$file->getClientOriginalName()}' ditolak. Hanya format gambar (JPG, PNG, WebP, GIF, SVG) yang diperbolehkan.");
                }

                $oldSetting = LandingSetting::where('key', $key)->first();
                if ($oldSetting && $oldSetting->value) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($oldSetting->value);
                }
                $value = $file->store('landing', 'public');
            }
            LandingSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // Clear frontend cache so changes are reflected immediately
        Cache::forget(AppServiceProvider::FRONTEND_CACHE_KEY);

        return redirect()->back()->with('success', 'Pengaturan beranda berhasil diperbarui.');
    }

    public function updateFeaturedCategories(Request $request)
    {
        $selectedIds = $request->input('featured_categories', []);

        // Reset all
        Category::query()->update(['show_on_landing' => false]);

        // Set selected
        Category::whereIn('id', $selectedIds)->update(['show_on_landing' => true]);

        // Clear frontend cache
        Cache::forget(AppServiceProvider::FRONTEND_CACHE_KEY);

        return redirect()->back()->with('success', 'Kategori unggulan berhasil diperbarui.');
    }
}
