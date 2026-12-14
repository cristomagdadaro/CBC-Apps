<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds baseline security headers to every response.
 *
 * Notes:
 * - HSTS is only sent over HTTPS and deliberately omits `includeSubDomains`
 *   because philrice.gov.ph is a shared government domain.
 * - X-Frame-Options SAMEORIGIN blocks clickjacking from other origins.
 *   If the portal is ever embedded by another philrice.gov.ph app via iframe,
 *   that origin must be added (or swap to a CSP frame-ancestors policy).
 * - Content-Security-Policy is intentionally NOT enforced here yet: the SPA
 *   loads external CDNs (jsdelivr, Google Fonts, Bunny Fonts) and inline
 *   scripts; a policy must be tuned against the real page before enforcing.
 */
class SecureHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Strip PHP version disclosure at the app layer (Apache `Server` banner
        // still needs ServerTokens/ServerSignature tuning at the vhost level).
        $response->headers->remove('X-Powered-By');

        $headers = $response->headers;

        if (! $headers->has('X-Content-Type-Options')) {
            $headers->set('X-Content-Type-Options', 'nosniff');
        }

        if (! $headers->has('X-Frame-Options')) {
            $headers->set('X-Frame-Options', 'SAMEORIGIN');
        }

        if (! $headers->has('Referrer-Policy')) {
            $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        }

        if (! $headers->has('Permissions-Policy')) {
            $headers->set('Permissions-Policy', 'geolocation=(), camera=(), microphone=(), browsing-topics=()');
        }

        if ($request->secure() && ! $headers->has('Strict-Transport-Security')) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        return $response;
    }
}