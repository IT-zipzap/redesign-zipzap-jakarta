<?php

namespace App\View\Composers;

use App\Models\LandingSetting;
use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;

class SeoComposer
{
    protected array $seoSettings;

    public function __construct()
    {
        // Cache for 5 minutes to avoid repeated DB queries per page load
        $this->seoSettings = Cache::remember('seo_settings', 300, function () {
            return LandingSetting::where('key', 'like', 'seo_%')
                ->orWhere('key', 'like', 'gtm_%')
                ->pluck('value', 'key')
                ->all();
        });
    }

    public function compose(View $view): void
    {
        $view->with('seoSettings', $this->seoSettings);
    }
}
