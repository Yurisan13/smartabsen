<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Cache;

class AttendanceRateLimit
{
    /**
     * Handle an incoming request.
     * Rate limit: 30 attendance attempts per minute per IP.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();
        $key = 'attendance_rate_limit:' . $ip;
        $maxAttempts = 30;
        $decaySeconds = 60;

        $attempts = Cache::get($key, 0);

        if ($attempts >= $maxAttempts) {
            return response()->json([
                'success' => false,
                'message' => 'Terlalu banyak percobaan. Silakan tunggu beberapa saat.',
            ], 429);
        }

        Cache::put($key, $attempts + 1, $decaySeconds);

        return $next($request);
    }
}
