<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LandingSetting;
use App\Models\Category;
use App\Models\Feature;
use App\Models\Client;
use App\Models\HomeGallery;
use App\Models\Testimonial;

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

        foreach ($data as $key => $value) {
            if ($request->hasFile($key)) {
                $oldSetting = LandingSetting::where('key', $key)->first();
                if ($oldSetting && $oldSetting->value) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($oldSetting->value);
                }
                $value = $request->file($key)->store('landing', 'public');
            }
            LandingSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return redirect()->back()->with('success', 'Pengaturan beranda berhasil diperbarui.');
    }

    public function updateFeaturedCategories(Request $request)
    {
        $selectedIds = $request->input('featured_categories', []);

        // Reset all
        Category::query()->update(['show_on_landing' => false]);

        // Set selected
        Category::whereIn('id', $selectedIds)->update(['show_on_landing' => true]);

        return redirect()->back()->with('success', 'Kategori unggulan berhasil diperbarui.');
    }
}
