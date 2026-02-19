<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Log;

class ForceChromeBrowser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // For now we will implement this to all domains
        $forcedUrls = explode(',', config('forcechrome.url'));
        $url = str_replace(['http://', 'https://'], '', $request->url());
        Log::info('Middleware: Forced Chrome Entry', [
            'forcedUrls' => $forcedUrls,
            'url'        => $url
        ]);

        // When the domains is not in the config, just go to the next middleware
        if (in_array($url, $forcedUrls) === false) {
            return $next($request);
        }

        if ((int) $request->get('adp_redirected', 0) === 1) {
            return $next($request);
        }

        $userAgent = $request->userAgent();
        $isMobile = $this->isMobile($userAgent);
        Log::info('Middleware: Forced Chrome Details', [
            'userAgent' => $userAgent,
            'isMobile'  => $isMobile
        ]);
        
        if ($isMobile === true) {
            $fullUrl = $request->fullUrl();
            $separator = (parse_url($fullUrl, PHP_URL_QUERY)) ? '&' : '?';
            $fullUrl = $fullUrl . $separator . 'adp_redirected=1';
            $urlWithoutScheme = str_replace(['http://', 'https://'], '', $fullUrl);
            $isAndroid = $this->isAndroid($request);
            Log::info('Middleware: Forced Chrome', [
                'user-agent' => $userAgent, 
                'full-url'   => $fullUrl,
                'isAndroid'  => $isAndroid,
                'url'        => $urlWithoutScheme,
                'headers'    => $request->headers->all()
            ]);

            if ($isAndroid === true) {
                return redirect()->away("intent://{$urlWithoutScheme}#Intent;scheme=https;package=com.android.chrome;end");
            }

            // For forcing chrome in ios
            return redirect()->away("googlechrome://{$urlWithoutScheme}");
        }

        return $next($request);
    }

     /**
     * Determine if the request is coming from android device
     *
     * @param  mixed $request
     * @return bool
     */
    private function isAndroid(Request $request): bool
    {
        $userAgent = $request->userAgent();
        return strpos($userAgent, 'Android') !== false;
    }

    /**
     * Determine if the request is coming from mobile
     *
     * @param string $userAgent
     * @return boolean
     */
    private function isMobile(string $userAgent): bool
    {
        return strpos($userAgent, 'Mobile') !== false;
    }
}
