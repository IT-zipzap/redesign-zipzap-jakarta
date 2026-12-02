<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index($category_slug)
    {
        $category_slug = $this->resolveCategorySlug($category_slug);
        $category = Category::where('slug', $category_slug)->firstOrFail();
        $products = Product::where('category_id', $category->id)
            ->where('is_active', true)
            ->latest()
            ->take(9)
            ->get();

        // Map category slugs to existing blade views for transition
        $viewMap = [
            'kaos' => 'frontend.product.kaos.index',
            'polo-shirt' => 'frontend.product.polo-shirt.index',
            'kemeja' => 'frontend.product.kemeja'
        ];

        $view = $viewMap[$category_slug] ?? 'frontend.product.kaos.index';

        return view($view, compact('category', 'products'));
    }

    public function show($category_slug, $slug)
    {
        $category_slug = $this->resolveCategorySlug($category_slug);
        $category = Category::where('slug', $category_slug)->firstOrFail();
        $product = Product::with('category')->where('slug', $slug)->where('category_id', $category->id)->firstOrFail();
        
        $relatedProducts = Product::where('category_id', $category->id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->limit(4)
            ->get();

        return view('frontend.product.show', compact('product', 'category', 'relatedProducts'));
    }

    private function resolveCategorySlug(string $slug): string
    {
        return array_search($slug, Category::URL_SLUGS, true) ?: $slug;
    }
}
