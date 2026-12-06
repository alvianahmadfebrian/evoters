<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    /**
     * Attach strict HTTP security headers to every response.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Prevent clickjacking by disallowing third-party iframe embedding
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN', false);

        // Prevent MIME-type sniffing attacks
        $response->headers->set('X-Content-Type-Options', 'nosniff', false);

        // Limit referrer leakage to external payment/third-party origins
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin', false);

        // Restrict browser hardware/sensor features not used by the app
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(self)', false);

        // Modern best practice: disable legacy buggy XSS auditor in favor of proper escaping
        $response->headers->set('X-XSS-Protection', '0', false);

        // Enforce HSTS when served over HTTPS
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains', false);
        }

        // Prevent caching sensitive admin & payment checkout pages in shared/browser caches
        if ($request->is('admin/*', 'vote/*/pay', 'vote/*/status', 'cms-admin/*', 'login', 'register')) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private', true);
            $response->headers->set('Pragma', 'no-cache', true);
        }

        // Hide framework/PHP version headers
        $response->headers->remove('X-Powered-By');
        $response->headers->remove('Server');

        return $response;
    }
}
