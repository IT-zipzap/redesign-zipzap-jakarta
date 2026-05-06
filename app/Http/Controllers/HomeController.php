<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LandingSetting;
use App\Models\Client;
use App\Models\Feature;
use App\Models\HomeGallery;
use App\Models\Category;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $settings = LandingSetting::pluck('value', 'key')->all();
        $clients = Client::where('is_active', true)->orderBy('sort_order')->get();
        $features = Feature::orderBy('sort_order')->get();
        $galleries = HomeGallery::orderBy('sort_order')->get();
        $featuredProducts = \App\Models\FeaturedProduct::orderBy('order')->get();
        $testimonials = \App\Models\Testimonial::where('is_active', true)->orderBy('sort_order')->get();

        return view('frontend.home.index', compact('settings', 'clients', 'features', 'galleries', 'featuredProducts', 'testimonials'));
    }
}
