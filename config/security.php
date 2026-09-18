<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Security Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains security-related configuration for your application.
    |
    */

    'rate_limiting' => [
        // API requests per minute
        'api' => env('RATE_LIMIT_API', 60),

        // Web requests per minute
        'web' => env('RATE_LIMIT_WEB', 120),

        // Review submissions per minute
        'review' => env('RATE_LIMIT_REVIEW', 5),

        // Search requests per minute
        'search' => env('RATE_LIMIT_SEARCH', 30),
    ],

    'input_validation' => [
        // Maximum length for text inputs
        'max_text_length' => 1000,

        // Allowlist for transmission types
        'allowed_transmissions' => ['Manual', 'Matik'],

        // Year range validation
        'min_year' => 1900,
        'max_year' => 2100,
    ],

    'session' => [
        // Session lifetime in minutes
        'lifetime' => env('SESSION_LIFETIME', 120),

        // Expire on close
        'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),
    ],
];