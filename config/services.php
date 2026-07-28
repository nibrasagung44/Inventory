<?php

return [
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],

    'doku' => [
        'environment' => env('DOKU_ENV', 'sandbox'),
        'client_id' => env('DOKU_CLIENT_ID'),
        'secret_key' => env('DOKU_SECRET_KEY'),
        'base_url' => env('DOKU_ENV', 'sandbox') === 'production'
            ? 'https://api.doku.com'
            : 'https://api-sandbox.doku.com',
        'payment_due_date' => (int) env('DOKU_PAYMENT_DUE_DATE', 60),
    ],
];
