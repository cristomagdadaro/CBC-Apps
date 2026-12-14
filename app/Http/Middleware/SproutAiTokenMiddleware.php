<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SproutAiTokenMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = config('services.sproutai.internal_sync_token', env('SPROUTAI_INTERNAL_SYNC_TOKEN'));

        if (empty($expected)) {
            // Fail closed without disclosing that an internal endpoint exists.
            return response()->json(['message' => 'Not found.'], 404);
        }

        $provided = $request->bearerToken();

        if (! hash_equals($expected, (string) $provided)) {
            return response()->json(['error' => 'Unauthorized.'], 401);
        }

        return $next($request);
    }
}
