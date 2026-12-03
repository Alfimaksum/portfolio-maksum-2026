<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Terapkan header keamanan HTTP standar pada seluruh respons aplikasi.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        if ($request->isSecure() || app()->isProduction()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // Terapkan CSP ketat pada halaman publik (panel Filament /admin & Livewire memakai aset internal sendiri)
        if (! $request->is('admin', 'admin/*', 'livewire/*')) {
            $connectSrc = app()->isLocal()
                ? "connect-src 'self' ws: wss: http://localhost:* http://127.0.0.1:*"
                : "connect-src 'self'";

            $scriptSrc = app()->isLocal()
                ? "script-src 'self' 'unsafe-inline' 'unsafe-eval' http://localhost:* http://127.0.0.1:*"
                : "script-src 'self' 'unsafe-inline' 'unsafe-eval'";

            $styleSrc = app()->isLocal()
                ? "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com http://localhost:* http://127.0.0.1:*"
                : "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com";

            $csp = implode('; ', [
                "default-src 'self'",
                "base-uri 'self'",
                "object-src 'none'",
                "frame-ancestors 'self'",
                "form-action 'self'",
                "img-src 'self' data: blob: https:",
                "font-src 'self' https://fonts.gstatic.com data:",
                $styleSrc,
                $scriptSrc,
                $connectSrc,
            ]);

            $response->headers->set('Content-Security-Policy', $csp);
        } else {
            $response->headers->set('Content-Security-Policy', "frame-ancestors 'self'");
        }

        return $response;
    }
}

