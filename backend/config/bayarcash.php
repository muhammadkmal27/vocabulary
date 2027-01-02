<?php

return [
    // Kredential lalai (boleh ditetapkan melalui halaman Admin → Payment Gateway;
    // nilai dalam DB mengatasi nilai .env ini).
    'api_token' => env('BAYARCASH_API_TOKEN'),
    'api_secret' => env('BAYARCASH_API_SECRET'),
    'portal_key' => env('BAYARCASH_PORTAL_KEY'),
    'sandbox' => (bool) env('BAYARCASH_SANDBOX', true),

    // Kod channel Bayarcash (1 = FPX, 5 = DuitNow DOBW, 12 = Kad, 16 = TnG, ...).
    'payment_channels' => array_values(array_filter(array_map(
        'intval',
        explode(',', (string) env('BAYARCASH_PAYMENT_CHANNELS', '1'))
    ))),

    // Bayarcash API v3 (rujukan: https://api-reference.bayarcash.com/)
    'sandbox_url' => 'https://api.console.bayarcash-sandbox.com/v3',
    'production_url' => 'https://api.console.bayar.cash/v3',

    // Channel yang disokong oleh borang Admin → Payment Gateway.
    'channels' => [
        1 => 'FPX',
        5 => 'DuitNow Online Banking/Wallets',
        6 => 'DuitNow QR',
        12 => 'Kad Kredit/Debit',
        16 => "Touch 'n Go eWallet",
        17 => 'Boost Wallet',
        18 => 'GrabPay',
        21 => 'ShopeePay',
    ],
];
