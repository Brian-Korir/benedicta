<?php

return [
    /*
    |--------------------------------------------------------------------------
    | M-Pesa Daraja configuration
    |--------------------------------------------------------------------------
    | Sandbox by default. For real sandbox STK/C2B calls set the consumer
    | key/secret from https://developer.safaricom.co.ke in .env.
    |
    | Localhost cannot receive Safaricom callbacks — expose the app through a
    | public HTTPS tunnel (ngrok / cloudflared) and set MPESA_CALLBACK_BASE
    | to that URL. The in-app "Simulate C2B callback" works locally without it.
    */

    'env' => env('MPESA_ENV', 'sandbox'), // sandbox | production

    'consumer_key' => env('MPESA_CONSUMER_KEY', ''),
    'consumer_secret' => env('MPESA_CONSUMER_SECRET', ''),

    // Public Daraja sandbox shortcode + passkey (safe sandbox defaults).
    'shortcode' => env('MPESA_SHORTCODE', '174379'),
    'passkey' => env('MPESA_PASSKEY', 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2df75'),

    // Paybill used for C2B registration (defaults to the same shortcode).
    'c2b_shortcode' => env('MPESA_C2B_SHORTCODE', ''),

    // Public base URL that Safaricom calls back (https tunnel in sandbox).
    'callback_base' => env('MPESA_CALLBACK_BASE', env('APP_URL')),

    'initiator_name' => env('MPESA_INITIATOR_NAME', 'testapi'),
];
