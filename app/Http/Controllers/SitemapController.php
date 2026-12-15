<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Career;
use App\Models\Product;
use Illuminate\Http\Request;

class SitemapController extends Controller
{
    public function index()
    {
        // Narik semua data blog terbaru
        $blogs = Blog::where('published_at', '<=', now())->orderBy('created_at', 'desc')->get();
        
        // Narik semua data karir terbaru
        $careers = Career::where('is_active', true)->orderBy('created_at', 'desc')->get();

        // Narik semua produk aktif
        $products = Product::where('is_active', true)->orderBy('created_at', 'desc')->get();

        // Mengembalikan view sitemap.xml.blade.php dengan Content-Type text/xml
        return response()->view('sitemap.index', [
            'blogs' => $blogs,
            'careers' => $careers,
            'products' => $products,
        ])->header('Content-Type', 'text/xml');
    }
}
