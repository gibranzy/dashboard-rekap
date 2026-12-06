<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRekapApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $expectedToken = config('services.rekap_api.token');

        if (! is_string($expectedToken) || $expectedToken === '') {
            return response()->json(['message' => 'API token is not configured.'], 503);
        }

        $providedToken = $request->bearerToken();

        if (! is_string($providedToken) || ! hash_equals($expectedToken, $providedToken)) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return $next($request);
    }
}
