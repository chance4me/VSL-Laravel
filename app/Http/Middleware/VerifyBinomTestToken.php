<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyBinomTestToken
{
    /**
     */
    public function handle(Request $request, Closure $next)
    {

        $expected = config('binom.test_token');
        $provided = $request->query('token', '');

        if ($expected === '' || !hash_equals($expected, $provided)) {
            return response()->json([
                'error' => 'Unauthorized: invalid or missing token',
            ], 401);
        }

        return $next($request);
    }
}
