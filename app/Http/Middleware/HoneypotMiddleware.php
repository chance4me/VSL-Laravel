<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class HoneypotMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $host = preg_replace('/^www\./', '', $request->getHost());
        $allowedHosts = array_map(fn($h) => preg_replace('/^www\./', '', $h), config('security.honeypot_hosts', ['celestial-connection.com']));
        if (!in_array($host, $allowedHosts, true)) {
            return $next($request);
        }
        if ($request->filled('website') || $request->filled('homepage')) {
            return response()->noContent();
        }
        $ts = (int) $request->input('_form_ts', 0);
        $minSeconds = (int) config('security.honeypot_min_seconds', 3);
        if ($ts === 0 || (time() - $ts) < $minSeconds) {
            return response()->noContent();
        }

        return $next($request);
    }
}
