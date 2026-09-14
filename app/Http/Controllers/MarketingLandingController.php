<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\LandingPageContent;

class MarketingLandingController extends Controller
{
    /**
     * Display the Konveksi Jakarta campaign landing page.
     */
    public function konveksiJakarta()
    {
        $categoryIds = Category::whereIn('slug', ['kaos', 'polo-shirt', 'polo'])->pluck('id');

        $products = Product::whereIn('category_id', $categoryIds)
            ->where('is_active', true)
            ->latest()
            ->take(12)
            ->get();

        $contentData = $this->getLandingContent('konveksi');

        // Pass a dummy category object to avoid errors in the view if it relies on $category
        $category = (object) [
            'slug' => 'konveksi',
            'name' => 'Kaos & Polo'
        ];

        return view('frontend.landingpage.konveksi-jakarta', compact('category', 'products', 'contentData'));
    }

    /**
     * Display the Kaos campaign landing page.
     */
    public function kaos()
    {
        // Shared data (settings, clients, features, galleries, faqs, etc.)
        // is already injected via AppServiceProvider View Composer (cached).
        // Only fetch page-specific data here.

        $category = Category::where('slug', 'kaos')->firstOrFail();
        $products  = $this->getActiveProducts($category->id);
        $contentData = $this->getLandingContent('kaos');

        return view('frontend.landingpage.kaos', compact('category', 'products', 'contentData'));
    }

    /**
     * Display the Kaos Custom Jakarta campaign landing page.
     */
    public function kaosCustomJakarta()
    {
        $category = Category::where('slug', 'kaos')->firstOrFail();
        $products  = $this->getActiveProducts($category->id);
        $contentData = $this->getLandingContent('kaos');

        return view('frontend.landingpage.kaos-custom-jakarta', compact('category', 'products', 'contentData'));
    }

    /**
     * Display the Polo Shirt Custom Jakarta campaign landing page.
     */
    public function poloshirtCustomJakarta()
    {
        $category = Category::where('slug', 'polo-shirt')->first()
                    ?? Category::where('slug', 'polo')->first();

        $products    = $category ? $this->getActiveProducts($category->id) : collect();
        $contentData = $this->getLandingContent('polo');

        return view('frontend.landingpage.poloshirt-custom-jakarta', compact('category', 'products', 'contentData'));
    }

    /**
     * Display the Polo campaign landing page.
     */
    public function polo()
    {
        // Shared data is injected via AppServiceProvider View Composer (cached).
        // Only fetch page-specific data here.

        $category = Category::where('slug', 'polo-shirt')->first()
                    ?? Category::where('slug', 'polo')->first();

        $products    = $category ? $this->getActiveProducts($category->id) : collect();
        $contentData = $this->getLandingContent('polo');

        return view('frontend.landingpage.polo', compact('category', 'products', 'contentData'));
    }

    /**
     * Get active products for a given category, limited to 9 latest.
     */
    private function getActiveProducts(int $categoryId)
    {
        return Product::where('category_id', $categoryId)
            ->where('is_active', true)
            ->latest()
            ->take(9)
            ->get();
    }

    /**
     * Get landing page content data keyed by section.
     */
    private function getLandingContent(string $type): array
    {
        return LandingPageContent::where('landing_type', $type)
            ->get()
            ->keyBy('section')
            ->map(fn($item) => $item->content)
            ->toArray();
    }

    /**
     * Display the Kaos layanan page (uses frontend layout).
     */
    public function layananKaos()
    {
        $category = Category::where('slug', 'kaos')->firstOrFail();
        $products  = $this->getActiveProducts($category->id);
        $contentData = $this->getLandingContent('kaos');
        $isLayanan = true;

        return view('frontend.landingpage.kaos', compact('category', 'products', 'contentData', 'isLayanan'));
    }

    /**
     * Display the Polo layanan page (uses frontend layout).
     */
    public function layananPolo()
    {
        $category = Category::where('slug', 'polo-shirt')->first()
                    ?? Category::where('slug', 'polo')->first();

        $products    = $category ? $this->getActiveProducts($category->id) : collect();
        $contentData = $this->getLandingContent('polo');
        $isLayanan = true;

        return view('frontend.landingpage.polo', compact('category', 'products', 'contentData', 'isLayanan'));
    }
}
