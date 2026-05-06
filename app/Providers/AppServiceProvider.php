<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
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
        \Illuminate\Support\Facades\View::composer(['frontend.*', 'components.section.*'], function ($view) {
            try {
                $view->with([
                    'settings' => \App\Models\LandingSetting::pluck('value', 'key')->all(),
                    'clients' => \App\Models\Client::where('is_active', true)->orderBy('sort_order')->get(),
                    'features' => \App\Models\Feature::orderBy('sort_order')->get(),
                    'galleries' => \App\Models\HomeGallery::orderBy('sort_order')->get(),
                    'featuredProducts' => \App\Models\FeaturedProduct::orderBy('order')->get(),
                    'latestBlogs' => \App\Models\Blog::with('author')->where('published_at', '<=', now())->latest('published_at')->take(3)->get(),
                    'faqs' => \App\Models\Faq::where('is_active', true)->orderBy('sort_order')->get(),
                    'testimonials' => \App\Models\Testimonial::where('is_active', true)->orderBy('sort_order')->get(),
                ]);
            } catch (\Exception $e) {
                // Prevent crash if DB is not ready or missing tables
                $view->with([
                    'settings' => [],
                    'clients' => collect(),
                    'features' => collect(),
                    'galleries' => collect(),
                    'featuredProducts' => collect(),
                    'latestBlogs' => collect(),
                    'faqs' => collect(),
                    'testimonials' => collect(),
                ]);
            }
        });
    }
}
