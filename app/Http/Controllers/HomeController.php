<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // All shared data (settings, clients, features, galleries, featuredProducts,
        // latestBlogs, faqs, testimonials) is already injected via AppServiceProvider
        // View Composer (cached for 10 minutes). No duplicate queries needed here.
        return view('pages.beranda.index');
    }
}
