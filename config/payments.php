<?php

return [
    'bkash' => [
        'sandbox' => env('BKASH_SANDBOX', true),
        'app_key' => env('BKASH_APP_KEY'),
        'app_secret' => env('BKASH_APP_SECRET'),
        'username' => env('BKASH_USERNAME'),
        'password' => env('BKASH_PASSWORD'),
        'base_url' => env('BKASH_SANDBOX', true) ? 'https://tokenized.sandbox.bka.sh/v1.2.0-beta' : 'https://tokenized.pay.bka.sh/v1.2.0-beta',
        'callback_url' => env('APP_URL') . '/payment/bkash/callback',
        'merchant_id' => env('BKASH_MERCHANT_ID'),
    ],
    
    'nagad' => [
        'sandbox' => env('NAGAD_SANDBOX', true),
        'merchant_id' => env('NAGAD_MERCHANT_ID'),
        'merchant_private_key' => env('NAGAD_MERCHANT_PRIVATE_KEY'),
        'nagad_public_key' => env('NAGAD_PUBLIC_KEY'),
        'base_url' => env('NAGAD_SANDBOX', true) ? 'https://api-sandbox.nagad.com.bd' : 'https://api.nagad.com.bd',
        'callback_url' => env('APP_URL') . '/payment/nagad/callback',
        'merchant_number' => env('NAGAD_MERCHANT_NUMBER'),
    ],
];
