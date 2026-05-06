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

                // Check if we already know this IP's country
                $cached = Visitor::where('ip_address', $ip)
                                ->whereNotNull('country')
                                ->latest()
                                ->first();

                if ($cached) {
                    $country = $cached->country;
                    $countryCode = $cached->country_code;
                } elseif ($ip !== '127.0.0.1' && $ip !== '::1') {
                    // Fetch from API (with short timeout to not slow down user)
                    $response = \Illuminate\Support\Facades\Http::timeout(2)
                                ->get("http://ip-api.com/json/{$ip}?fields=status,country,countryCode");
                    
                    if ($response->successful() && $response->json('status') === 'success') {
                        $country = $response->json('country');
                        $countryCode = $response->json('countryCode');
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
            } catch (\Exception $e) {
                // Silently fail to not interrupt user experience if DB is locked or session not ready
                \Log::warning('TrackVisitor failed: ' . $e->getMessage());
            }
        }

        return $next($request);
    }
}
