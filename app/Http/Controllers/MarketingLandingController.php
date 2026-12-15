<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class MarketingLandingController extends Controller
{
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

        return view('pages.produksi-poloshirt-custom.index', compact('category', 'products'));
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
     * Display the Kaos layanan page (redirects to product kaos).
     */
    public function layananKaos()
    {
        return redirect()->to('/produksi-kaos-custom');
    }

    /**
     * Display the Polo layanan page (redirects to product polo-shirt).
     */
    public function layananPolo()
    {
        return redirect()->to('/produksi-kaos-polo');
    }
}
