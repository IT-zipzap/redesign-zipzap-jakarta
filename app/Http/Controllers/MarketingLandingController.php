<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Feature;
use App\Models\HomeGallery;
use App\Models\Category;
use App\Models\Product;
use App\Models\Faq;
use App\Models\LandingSetting;

class MarketingLandingController extends Controller
{
    /**
     * Display the Kaos campaign landing page.
     */
    public function kaos()
    {
        $settings = LandingSetting::pluck('value', 'key')->all();
        $clients = Client::where('is_active', true)->orderBy('sort_order')->get();
        $features = Feature::orderBy('sort_order')->get();
        $galleries = HomeGallery::orderBy('sort_order')->get();
        
        $category = Category::where('slug', 'kaos')->firstOrFail();
        $products = Product::where('category_id', $category->id)
            ->where('is_active', true)
            ->latest()
            ->take(9)
            ->get();

        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get();

        $contentData = \App\Models\LandingPageContent::where('landing_type', 'kaos')->get()->keyBy('section')->map(function ($item) {
            return $item->content;
        })->toArray();

        return view('frontend.landingpage.kaos', compact(
            'settings', 
            'clients', 
            'features', 
            'galleries', 
            'category', 
            'products', 
            'faqs',
            'contentData'
        ));
    }

    /**
     * Display the Polo campaign landing page.
     */
    public function polo()
    {
        $settings = LandingSetting::pluck('value', 'key')->all();
        $clients = Client::where('is_active', true)->orderBy('sort_order')->get();
        $features = Feature::orderBy('sort_order')->get();
        $galleries = HomeGallery::orderBy('sort_order')->get();
        
        $category = Category::where('slug', 'polo-shirt')->first(); // Fallback if polo-shirt slug
        if (!$category) $category = Category::where('slug', 'polo')->first();
        
        $products = $category ? Product::where('category_id', $category->id)->where('is_active', true)->latest()->take(9)->get() : collect();

        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get();

        $contentData = \App\Models\LandingPageContent::where('landing_type', 'polo')->get()->keyBy('section')->map(function ($item) {
            return $item->content;
        })->toArray();

        return view('frontend.landingpage.polo', compact(
            'settings', 
            'clients', 
            'features', 
            'galleries', 
            'category', 
            'products', 
            'faqs',
            'contentData'
        ));
    }
}
