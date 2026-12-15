<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Product;
use Illuminate\Http\Response;

class LlmsController extends Controller
{
    private string $baseUrl = 'https://zipzap.co.id';

    public function index(): Response
    {
        return response()
            ->view('seo.llms', ['baseUrl' => $this->baseUrl])
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function full(): Response
    {
        $products = Product::where('is_active', true)
            ->with('category')
            ->orderByDesc('updated_at')
            ->get();

        $blogs = Blog::where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->get();

        return response()
            ->view('seo.llms-full', [
                'baseUrl' => $this->baseUrl,
                'products' => $products,
                'blogs' => $blogs,
            ])
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
