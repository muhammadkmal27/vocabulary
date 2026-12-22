<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Jeda Penghantaran Emel Siaran (Broadcast)
    |--------------------------------------------------------------------------
    |
    | Setiap emel siaran dihantar satu per satu melalui queue dengan jeda
    | supaya corak penghantaran tidak seragam (elak disangka spam oleh Gmail).
    |
    */

    // Jeda asas minimum (saat) antara satu emel dengan emel seterusnya.
    'delay_seconds' => (int) env('MAIL_BROADCAST_DELAY_SECONDS', 10),

    // Jitter rawak (saat) ditambah pada setiap jeda supaya corak tidak tetap.
    'jitter_seconds' => (int) env('MAIL_BROADCAST_JITTER_SECONDS', 5),

    // Semak domain emel (MX/A record) sebelum hantar supaya tidak menghantar ke
    // alamat yang tidak wujud — kurangkan bounce yang menyebabkan Gmail tanda spam.
    'verify_domain' => (bool) env('MAIL_BROADCAST_VERIFY_DOMAIN', true),
];
