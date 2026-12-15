<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\BlogHeroSlideController as AdminBlogHeroSlideController;
use App\Http\Controllers\Admin\CareerController as AdminCareerController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::get('/tentang-kami', function () {
    return view('pages.tentang-kami.index');
});

Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog-1', function () {
    return app(KatalogController::class)->index()->with('useHeroAlt', true);
})->name('katalog.alt');
Route::get('/katalog-2', function () {
    return app(KatalogController::class)->index()->with('useHero1', true);
})->name('katalog.hero1');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog-1', function (\Illuminate\Http\Request $request) {
    $response = app(BlogController::class)->index($request);
    if ($response instanceof \Illuminate\View\View) {
        $data = $response->getData();
        $popularPosts = \App\Models\Blog::where('published_at', '<=', now())
            ->latest('published_at')
            ->take(3)
            ->get();
        $featuredId = ($data['featuredPost'] ?? null)?->id;
        $sidePosts = \App\Models\Blog::where('published_at', '<=', now())
            ->when($featuredId, fn($q) => $q->where('id', '!=', $featuredId))
            ->latest('published_at')
            ->take(3)
            ->get();
        $allCategories = \App\Models\Blog::where('published_at', '<=', now())
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');
        $topTags = \App\Models\Blog::where('published_at', '<=', now())
            ->whereNotNull('tags')
            ->latest('published_at')
            ->take(30)
            ->pluck('tags')
            ->flatten()
            ->filter(fn($t) => is_string($t) && !empty(trim($t)))
            ->map(fn($t) => trim((string)$t))
            ->unique()
            ->values()
            ->take(8);
        return view('pages.blog.index-1', array_merge($data, compact('popularPosts', 'sidePosts', 'allCategories', 'topTags')));
    }
    return $response;
})->name('blog.alt');

Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.detail');

Route::get('/karir', [CareerController::class, 'index'])->name('career.index');
Route::get('/karir/lamar', [CareerController::class, 'apply'])->name('career.apply');
Route::post('/karir/lamar', [CareerController::class, 'submitApplication'])->name('career.apply.submit')->middleware('throttle:5,1');
Route::get('/karir/{slug}', [CareerController::class, 'show'])->name('career.show');

Route::get('/cara-pemesanan', [PageController::class, 'caraPemesanan'])->name('pages.cara-pemesanan');
Route::get('/panduan-ukuran', [PageController::class, 'panduanUkuran'])->name('pages.panduan-ukuran');
Route::get('/faq', [PageController::class, 'faq'])->name('pages.faq');
Route::get('/kontak', [PageController::class, 'kontak'])->name('pages.kontak');





Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/leads', [\App\Http\Controllers\LeadController::class, 'store'])
    ->name('leads.store')
    ->middleware('throttle:10,1'); // Max 10 submissions per minute per IP

// Admin Panel Routes
Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'hr') {
            return redirect()->route('admin.career.index');
        }

        $stats = [
            'total_blog' => \App\Models\Blog::count(),
            'total_career' => \App\Models\Career::count(),
            'total_gallery' => 0,
            'total_products' => \App\Models\Product::count(),
            'total_leads' => \App\Models\Lead::count(),
            'online_now' => \App\Models\Visitor::where('updated_at', '>=', now()->subMinutes(5))->count(),
            'today_visitors' => \App\Models\Visitor::whereDate('created_at', today())->count(),
            'top_countries' => \App\Models\Visitor::whereDate('created_at', today())
                ->whereNotNull('country')
                ->select('country', 'country_code', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
                ->groupBy('country', 'country_code')
                ->orderByDesc('total')
                ->take(5)
                ->get(),
            'top_pages' => \App\Models\Visitor::whereDate('created_at', today())
                ->select('path', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
                ->groupBy('path')
                ->orderByDesc('total')
                ->take(5)
                ->get(),
            'device_stats' => [
                'mobile' => \App\Models\Visitor::whereDate('created_at', today())
                    ->where(function($q) {
                        $q->where('user_agent', 'like', '%Mobile%')
                          ->orWhere('user_agent', 'like', '%Android%')
                          ->orWhere('user_agent', 'like', '%iPhone%');
                    })->count(),
                'total' => \App\Models\Visitor::whereDate('created_at', today())->count(),
            ],
            'weekly_trend' => \App\Models\Visitor::where('created_at', '>=', now()->subDays(6))
                ->select(\Illuminate\Support\Facades\DB::raw("DATE(created_at) as date"), \Illuminate\Support\Facades\DB::raw('count(*) as total'))
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->pluck('total', 'date')
                ->toArray(),
        ];
        $recentBlogs = \App\Models\Blog::latest('created_at')->take(5)->get();
        
        $leadsQuery = \App\Models\Lead::latest('created_at');
        if (auth()->user()->role === 'editor') {
            $leadsQuery->where('source', 'like', '%contact%');
        }
        $recentLeads = $leadsQuery->take(5)->get();
        
        return view('admin.dashboard.index', compact('stats', 'recentBlogs', 'recentLeads'));
    })->name('admin.dashboard');

    Route::middleware('role:admin')->group(function () {


        Route::post('/product/upload', [AdminProductController::class, 'upload'])->name('admin.product.upload');
        Route::resource('products', AdminProductController::class)->names([
            'index' => 'admin.product.index',
            'create' => 'admin.product.create',
            'store' => 'admin.product.store',
            'edit' => 'admin.product.edit',
            'update' => 'admin.product.update',
            'destroy' => 'admin.product.destroy',
        ]);
    });

    Route::middleware('role:admin,editor')->group(function () {
        Route::post('/blog/upload', [AdminBlogController::class, 'upload'])->name('admin.blog.upload');
        Route::resource('blog', AdminBlogController::class)->except(['show'])->names([
            'index' => 'admin.blog.index',
            'create' => 'admin.blog.create',
            'store' => 'admin.blog.store',
            'edit' => 'admin.blog.edit',
            'update' => 'admin.blog.update',
            'destroy' => 'admin.blog.destroy',
        ]);

        Route::get('blog-hero', [AdminBlogHeroSlideController::class, 'index'])->name('admin.blog-hero.index');
        Route::post('blog-hero', [AdminBlogHeroSlideController::class, 'store'])->name('admin.blog-hero.store');
        Route::put('blog-hero/{blogHeroSlide}', [AdminBlogHeroSlideController::class, 'update'])->name('admin.blog-hero.update');
        Route::delete('blog-hero/{blogHeroSlide}', [AdminBlogHeroSlideController::class, 'destroy'])->name('admin.blog-hero.destroy');
    });

    Route::middleware('role:admin,hr')->group(function () {
        Route::post('/career/upload', [AdminCareerController::class, 'upload'])->name('admin.career.upload');
        Route::resource('career', AdminCareerController::class)->except(['show'])->names([
            'index' => 'admin.career.index',
            'create' => 'admin.career.create',
            'store' => 'admin.career.store',
            'edit' => 'admin.career.edit',
            'update' => 'admin.career.update',
            'destroy' => 'admin.career.destroy',
        ]);

        Route::get('/career-applications', [\App\Http\Controllers\Admin\CareerApplicationController::class, 'index'])->name('admin.career-applications.index');
        Route::get('/career-applications/{careerApplication}', [\App\Http\Controllers\Admin\CareerApplicationController::class, 'show'])->name('admin.career-applications.show');
        Route::get('/career-applications/{careerApplication}/file/{field}', [\App\Http\Controllers\Admin\CareerApplicationController::class, 'download'])->name('admin.career-applications.file');
        Route::patch('/career-applications/{careerApplication}/status', [\App\Http\Controllers\Admin\CareerApplicationController::class, 'updateStatus'])->name('admin.career-applications.status');
        Route::delete('/career-applications/{careerApplication}', [\App\Http\Controllers\Admin\CareerApplicationController::class, 'destroy'])->name('admin.career-applications.destroy');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->names([
            'index' => 'admin.users.index',
            'create' => 'admin.users.create',
            'store' => 'admin.users.store',
            'edit' => 'admin.users.edit',
            'update' => 'admin.users.update',
            'destroy' => 'admin.users.destroy',
        ]);

        Route::resource('clients', \App\Http\Controllers\Admin\ClientController::class)->names('admin.clients');
        Route::resource('features', \App\Http\Controllers\Admin\FeatureController::class)->names('admin.features');
        Route::resource('home-galleries', \App\Http\Controllers\Admin\HomeGalleryController::class)->names('admin.home-galleries');
        Route::resource('faqs', \App\Http\Controllers\Admin\FaqController::class)->names('admin.faqs');
        Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class)->names('admin.testimonials');
    });
    Route::middleware('role:admin,admin_sales')->group(function () {
        Route::get('leads', [\App\Http\Controllers\Admin\LeadController::class, 'index'])->name('admin.leads.index');
    });
    Route::middleware('role:admin')->group(function () {
        Route::delete('featured-products/{featuredProduct}/image/{index}', [\App\Http\Controllers\Admin\FeaturedProductController::class, 'deleteImage'])->name('admin.featured-products.deleteImage');
        Route::resource('featured-products', \App\Http\Controllers\Admin\FeaturedProductController::class)->names('admin.featured-products');

        // SEO & Tracking Management
    });
    
    Route::middleware('role:admin')->group(function () {
        Route::get('seo', [\App\Http\Controllers\Admin\SeoController::class, 'index'])->name('admin.seo.index');
        Route::post('seo', [\App\Http\Controllers\Admin\SeoController::class, 'update'])->name('admin.seo.update');
    });

    Route::middleware('role:admin')->group(function () {

        // Landing Page Content Management
        Route::get('landing-page/{type}', [\App\Http\Controllers\Admin\LandingPageContentController::class, 'edit'])->name('admin.landing-page.edit');
        Route::post('landing-page/{type}', [\App\Http\Controllers\Admin\LandingPageContentController::class, 'update'])->name('admin.landing-page.update');

        // Server Utility Routes (Admin Only)
        Route::get('/clear-config', function() {
            \Illuminate\Support\Facades\Artisan::call('config:clear');
            \Illuminate\Support\Facades\Artisan::call('cache:clear');
            \Illuminate\Support\Facades\Artisan::call('view:clear');
            \Illuminate\Support\Facades\Artisan::call('model:prune', ['--model' => [\App\Models\Visitor::class]]);
            return "All cache cleared and old visitor data pruned successfully!";
        });
    });
});

require __DIR__ . '/auth.php';

// Marketing Landing Pages (SEO Optimized)
use App\Http\Controllers\MarketingLandingController;
Route::name('landing.')->group(function () {
    Route::get('/konveksi-jakarta', [MarketingLandingController::class, 'konveksiJakarta'])->name('konveksi-jakarta');
    Route::get('/konveksi-kaos-jakarta', [MarketingLandingController::class, 'kaos'])->name('kaos');
    Route::get('/konveksi-polo-jakarta', [MarketingLandingController::class, 'polo'])->name('polo');
    Route::get('/kaos-custom-jakarta', [MarketingLandingController::class, 'kaosCustomJakarta'])->name('kaos-custom-jakarta');
    Route::get('/poloshirt-custom-jakarta', [MarketingLandingController::class, 'poloshirtCustomJakarta'])->name('poloshirt-custom-jakarta');
    Route::get('/polos-hirt-custom-jakarta', [MarketingLandingController::class, 'poloshirtCustomJakarta']);
});

// Layanan Pages
Route::name('layanan.')->prefix('layanan')->group(function () {
    Route::get('/produksi-kaos', [MarketingLandingController::class, 'layananKaos'])->name('kaos');
    Route::get('/produksi-polo', [MarketingLandingController::class, 'layananPolo'])->name('polo');
});



// SEO & Sitemap
Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');

// Legal Pages
Route::get('/privacy-policy', function () {
    return view('pages.legal.privacy');
})->name('legal.privacy');

Route::get('/terms-of-service', function () {
    return view('pages.legal.terms');
})->name('legal.terms');

// Dynamic Product Routes (Placed at the bottom to avoid route conflicts)
Route::redirect('/kemeja', '/', 302);
Route::redirect('/about', '/tentang-kami', 301);
Route::redirect('/career', '/karir', 301);
Route::get('/career/{slug}', fn ($slug) => redirect('/karir/' . $slug, 301));
Route::redirect('/kaos', '/produksi-kaos-custom', 301);
Route::redirect('/polo-shirt', '/produksi-kaos-polo', 301);
Route::get('/kaos/{slug}', fn ($slug) => redirect('/produksi-kaos-custom/' . $slug, 301));
Route::get('/polo-shirt/{slug}', fn ($slug) => redirect('/produksi-kaos-polo/' . $slug, 301));
Route::redirect('/produk-kaos', '/produksi-kaos-custom', 301);
Route::redirect('/produk/kaos', '/produksi-kaos-custom', 301);
Route::redirect('/polo', '/produksi-kaos-polo', 301);
Route::redirect('/produk-polo', '/produksi-kaos-polo', 301);
Route::redirect('/produk/polo', '/produksi-kaos-polo', 301);
Route::redirect('/produk/polo-shirt', '/produksi-kaos-polo', 301);

Route::get('/produk/{slug}', [KatalogController::class, 'show'])->name('produk.show');

Route::get('/kaos-3', function () {
    request()->merge(['hero' => 'kaos-3']);
    return app(ProductController::class)->index('kaos');
})->name('product.kaos.3');

Route::get('/kaos-2', function () {
    request()->merge(['hero' => 'kaos-2']);
    return app(ProductController::class)->index('kaos');
})->name('product.kaos.2');

Route::get('/kaos-1', function () {
    request()->merge(['hero' => 'kaos-1']);
    return app(ProductController::class)->index('kaos');
})->name('product.kaos.1');

Route::get('/kaos-alt', function () {
    request()->merge(['hero' => 'alt']);
    return app(ProductController::class)->index('kaos');
})->name('product.kaos.alt');

Route::get('/{category}', [ProductController::class, 'index'])
    ->whereIn('category', ['produksi-kaos-custom', 'produksi-kaos-polo'])
    ->name('product.index');
Route::get('/{category}/{slug}', [ProductController::class, 'show'])
    ->whereIn('category', ['produksi-kaos-custom', 'produksi-kaos-polo'])
    ->name('product.show');
