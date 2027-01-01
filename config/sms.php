<?php

return [
    /*
    | SMS driver: "africastalking" for the Africa's Talking API,
    | "log" (default) simulates sends and writes them to the log + delivery table.
    */
    'driver' => env('SMS_DRIVER', 'log'),

    // Africa's Talking credentials (sandbox: username "sandbox" + sandbox API key).
    'username' => env('AT_USERNAME', 'sandbox'),
    'api_key' => env('AT_API_KEY', ''),
    'sender_id' => env('AT_SENDER_ID', 'BENEDICTA'),

    'messaging_url' => env('AT_MESSAGING_URL', 'https://api.africastalking.com/version1/messaging'),
    'sandbox_messaging_url' => 'https://api.sandbox.africastalking.com/version1/messaging',

    // Used for the pre-send cost estimate (KES per recipient per SMS segment).
    // Africa's Talking returns the actual per-recipient cost after a real send.
    'cost_per_segment' => (float) env('SMS_COST_PER_SEGMENT', 0.80),
    'currency' => 'KES',

    // Email sender for alert mail.
    'from_email' => env('MAIL_FROM_ADDRESS', 'noreply@benedicta.sc.ke'),
    'from_name' => env('MAIL_FROM_NAME', 'Benedicta School OS'),
];
