<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Visitor;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    /**
     * Track visitor after the response has been sent to the browser.
     */
    public function terminate(Request $request, Response $response): void
    {
        // Don't track admin panel or non-GET requests
        // Also skip binary/static files if they ever hit the app
        if ($request->isMethod('GET') && 
            !$request->is('admin*') && 
            !$request->is('up') && 
            !$request->is('api/*')) {
            
            try {
                $ip = $request->ip();
                $country = null;
                $countryCode = null;

                // Use cache to prevent hammering the DB for the same session and path within 5 minutes
                $cacheKey = 'visitor_' . md5($request->session()->getId() . '_' . $request->path());
                
                if (!\Illuminate\Support\Facades\Cache::has($cacheKey)) {
                    // Check if we already know this IP's country
                    $cached = Visitor::where('ip_address', $ip)
                                    ->whereNotNull('country')
                                    ->latest()
                                    ->first();

                    if ($cached) {
                        $country = $cached->country;
                        $countryCode = $cached->country_code;
                    } elseif ($ip !== '127.0.0.1' && $ip !== '::1') {
                        // Fetch from API (with short timeout)
                        $apiResponse = \Illuminate\Support\Facades\Http::timeout(2)
                                    ->get("http://ip-api.com/json/{$ip}?fields=status,country,countryCode");
                        
                        if ($apiResponse->successful() && $apiResponse->json('status') === 'success') {
                            $country = $apiResponse->json('country');
                            $countryCode = $apiResponse->json('countryCode');
                        }
                    }

                    Visitor::updateOrCreate(
                        [
                            'session_id' => $request->session()->getId(),
                            'ip_address' => $ip,
                        ],
                        [
                            'country' => $country,
                            'country_code' => $countryCode,
                            'user_agent' => $request->userAgent(),
                            'path' => $request->path(),
                            'updated_at' => now(),
                        ]
                    );

                    \Illuminate\Support\Facades\Cache::put($cacheKey, true, now()->addMinutes(5));
                }
            } catch (\Exception $e) {
                // Silently fail to not interrupt user experience if DB is locked or session not ready
                \Log::warning('TrackVisitor failed: ' . $e->getMessage());
            }
        }
    }
}
