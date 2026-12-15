<?php

namespace App\Models\Concerns;

use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\Cache;

trait ClearsFrontendCache
{
    protected static function bootClearsFrontendCache(): void
    {
        $clear = fn () => Cache::forget(AppServiceProvider::FRONTEND_CACHE_KEY);

        static::saved($clear);
        static::deleted($clear);
    }
}
