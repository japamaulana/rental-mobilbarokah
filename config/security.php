<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Rate limiting (requests per minute, per IP)
    |--------------------------------------------------------------------------
    */
    'rate_limiting' => [
        'login' => (int) env('RATE_LIMIT_LOGIN', 5),
        'review' => (int) env('RATE_LIMIT_REVIEW', 5),
        'search' => (int) env('RATE_LIMIT_SEARCH', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Input validation
    |--------------------------------------------------------------------------
    */
    'input_validation' => [
        'max_text_length' => 1000,
        'allowed_transmissions' => ['Manual', 'Matik'],
        'min_year' => 1980,
        'max_price_per_day' => 100_000_000,
    ],
];
