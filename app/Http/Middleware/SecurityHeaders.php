<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Mencegah website di-embed di dalam iframe situs lain (Anti-Clickjacking)
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Mencegah browser menebak-nebak MIME type file (Anti-MIME Sniffing)
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Membatasi pengiriman informasi Referrer saat berpindah domain
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        return $response;
    }
}