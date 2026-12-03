<?php

namespace App\Models;

use App\Providers\AppServiceProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class HomeGallery extends Model
{
    protected $fillable = ['title', 'image', 'sort_order'];

    protected static function booted(): void
    {
        $clearFrontendCache = fn () => Cache::forget(AppServiceProvider::FRONTEND_CACHE_KEY);

        static::saved($clearFrontendCache);
        static::deleted($clearFrontendCache);
    }
}
