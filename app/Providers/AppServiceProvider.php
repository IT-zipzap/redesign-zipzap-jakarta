<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cache;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Cache key for shared frontend data.
     * Cleared automatically when admin updates content via /admin/clear-config.
     */
    const FRONTEND_CACHE_KEY = 'frontend_shared_data';
    const FRONTEND_CACHE_TTL = 600; // 10 minutes

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['frontend.*', 'components.section.*', 'katalog', 'pages.*'], function ($view) {
            try {
                // Cache all 8 shared queries — runs ONCE per 10 minutes instead of every request
                $sharedData = Cache::remember(self::FRONTEND_CACHE_KEY, self::FRONTEND_CACHE_TTL, function () {
                    return [
                        'settings'        => \App\Models\LandingSetting::pluck('value', 'key')->all(),
                        'clients'         => \App\Models\Client::where('is_active', true)->orderBy('sort_order')->get(),
                        'features'        => \App\Models\Feature::orderBy('sort_order')->get(),
                        'galleries'       => \App\Models\HomeGallery::orderBy('sort_order')->get(),
                        'featuredProducts'=> \App\Models\FeaturedProduct::orderBy('order')->get(),
                        'latestBlogs'     => \App\Models\Blog::with('author')->where('published_at', '<=', now())->latest('published_at')->take(3)->get(),
                        'faqs'            => \App\Models\Faq::where('is_active', true)->orderBy('sort_order')->get(),
                        'testimonials'    => \App\Models\Testimonial::where('is_active', true)->orderBy('sort_order')->get(),
                    ];
                });

                $view->with($sharedData);
            } catch (\Exception $e) {
                // Prevent crash if DB is not ready or missing tables
                $view->with([
                    'settings'        => [],
                    'clients'         => collect(),
                    'features'        => collect(),
                    'galleries'       => collect(),
                    'featuredProducts' => collect(),
                    'latestBlogs'     => collect(),
                    'faqs'            => collect(),
                    'testimonials'    => collect(),
                ]);
            }
        });
    }
}
