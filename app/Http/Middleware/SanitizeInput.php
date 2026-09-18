<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeInput
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Sanitize GET parameters
        if ($request->isMethod('GET')) {
            $request->merge($this->sanitizeArray($request->query->all()));
        }

        // Sanitize POST data (excluding file uploads)
        if ($request->isMethod('POST') || $request->isMethod('PUT') || $request->isMethod('PATCH')) {
            $requestData = $request->request->all();
            $sanitizedData = $this->sanitizeArray($requestData);
            $request->merge($sanitizedData);
        }

        return $next($request);
    }

    /**
     * Sanitize an array of input data
     */
    private function sanitizeArray(array $data): array
    {
        return array_map(function ($value) {
            if (is_array($value)) {
                return $this->sanitizeArray($value);
            }

            if (is_string($value)) {
                // Remove HTML tags and trim whitespace
                $value = strip_tags($value);
                $value = trim($value);

                // Remove potentially dangerous characters
                $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $value);
            }

            return $value;
        }, $data);
    }
}