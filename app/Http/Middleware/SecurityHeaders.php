<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $headers = $response->headers;
        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        if ($request->secure()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        $headers->set('Content-Security-Policy', $this->contentSecurityPolicy());

        return $response;
    }

    private function contentSecurityPolicy(): string
    {
        // Font dan ikon di-bundle Vite, jadi tidak ada CDN pihak ketiga.
        // Vite dev server (npm run dev) memuat script, CSS (lewat tag <style>), dan HMR dari origin lain.
        $vite = '';
        $viteWs = '';
        $inlineStyle = '';
        if (Vite::isRunningHot()) {
            $hot = rtrim(trim((string) @file_get_contents(public_path('hot'))), '/');
            $vite = ' '.$hot;
            $viteWs = ' '.preg_replace('#^http#', 'ws', $hot);
            $inlineStyle = " 'unsafe-inline'";
        }

        return implode('; ', [
            "default-src 'self'",
            "script-src 'self'{$vite}",
            "style-src 'self'{$inlineStyle}{$vite}",
            "font-src 'self' data:{$vite}",
            "img-src 'self' data: blob:",
            "connect-src 'self'{$vite}{$viteWs}",
            'frame-src https://www.google.com https://maps.google.com',
            // wa.me: form "Cek mobil kosong" membuka WhatsApp kalau JavaScript tidak jalan.
            "form-action 'self' https://wa.me",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'self'",
        ]);
    }
}
