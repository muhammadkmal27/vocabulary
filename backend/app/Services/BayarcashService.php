<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Integrasi Bayarcash API v3 (rujukan: https://api-reference.bayarcash.com/).
 *
 * Aliran pembayaran sekali (promo lifetime):
 *   1. createPaymentIntent() -> POST {base}/payment-intents -> pulangkan `url` page Bayarcash.
 *   2. Bayarcash hantar callback server-to-server (POST) ke callback_url -> handleCallback().
 *   3. Bayarcash redirect pembayar (GET) ke return_url -> verifyReturnPayment() dipanggil frontend.
 *
 * Kedua-dua callback & return disahkan dengan checksum HMAC-SHA256 (API secret) dan
 * disemak semula melalui GET {base}/transactions/{id}.
 */
class BayarcashService
{
    public const STATUS_SUCCESS = 3;

    public function __construct(private PaymentGatewayManager $gateways) {}

    public function config(): array
    {
        return $this->gateways->configFor('bayarcash');
    }

    public function isConfigured(): bool
    {
        return $this->gateways->isConfigured('bayarcash');
    }

    public function isSandbox(): bool
    {
        return (bool) ($this->config()['sandbox'] ?? true);
    }

    public function apiBase(): string
    {
        return $this->isSandbox()
            ? (string) config('bayarcash.sandbox_url')
            : (string) config('bayarcash.production_url');
    }

    // ---------------------------------------------------------------------
    // 1) Cipta Payment Intent
    // ---------------------------------------------------------------------

    /**
     * Cipta rekod transaksi (status pending) + payment intent Bayarcash.
     *
     * @return array{url: string, order_number: string, payment_intent_id: ?string}
     */
    public function createPaymentIntent(User $user, SubscriptionPlan $plan, string $returnUrl): array
    {
        $cfg = $this->config();

        if (!$this->isConfigured()) {
            throw new \Exception('Gateway Bayarcash belum dikonfigurasi sepenuhnya. Sila hubungi sokongan.');
        }

        // Kuota promo (member_limit null = tanpa had)
        $limit = $plan->member_limit;
        if ($limit !== null) {
            $count = Subscription::whereIn('payment_gateway', ['toyyibpay', 'bayarcash'])
                ->where('stripe_status', 'active')
                ->count();

            if ($count >= $limit) {
                throw new \Exception("Kuota promosi ({$limit} pengguna) telah dicapai sepenuhnya.");
            }
        }

        $amount = (float) $plan->price_myr;
        if ($amount < 1.0) {
            // Bayarcash: jumlah minimum 1.00
            throw new \Exception('Ralat Keselamatan: Nilai bayaran tidak sah. Sila hubungi sokongan pelanggan.');
        }
        $amountStr = number_format($amount, 2, '.', '');

        $channels = $cfg['payment_channels'] ?? [1];
        $channels = array_values(array_map('intval', (array) $channels)) ?: [1];

        $orderNumber = $this->generateOrderNumber();

        // Rekod transaksi awal (dirujuk semasa callback / verify-return melalui order_number)
        Transaction::create([
            'user_id' => $user->id,
            'subscription_id' => null,
            'stripe_invoice_id' => $orderNumber,
            'payment_gateway' => 'bayarcash',
            'amount' => $amount,
            'currency' => 'myr',
            'status' => 'pending',
            'paid_at' => null,
        ]);

        $payload = [
            'payment_channel' => count($channels) === 1 ? $channels[0] : $channels,
            'portal_key' => $cfg['portal_key'],
            'order_number' => $orderNumber,
            'amount' => $amountStr,
            'payer_name' => $user->name,
            'payer_email' => $user->email,
            'return_url' => $returnUrl,
            'callback_url' => url('/api/subscription/bayarcash/callback'),
        ];
        $payload['checksum'] = $this->paymentIntentChecksum($payload);

        try {
            $response = Http::withToken((string) $cfg['api_token'])
                ->acceptJson()
                ->timeout(30)
                ->withHeaders(['Idempotency-Key' => (string) Str::uuid()])
                ->post($this->apiBase() . '/payment-intents', $payload);
        } catch (\Throwable $e) {
            Transaction::where('stripe_invoice_id', $orderNumber)->update(['status' => 'failed']);
            Log::error('Bayarcash createPaymentIntent exception', ['error' => $e->getMessage()]);
            throw new \Exception('Gagal menyambung ke Bayarcash. Sila cuba lagi.');
        }

        if (!$response->successful()) {
            Transaction::where('stripe_invoice_id', $orderNumber)->update(['status' => 'failed']);
            Log::error('Bayarcash createPaymentIntent error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            $message = $response->json('message') ?? $response->json('error.message');
            throw new \Exception(is_string($message) && $message !== '' ? $message : 'Gagal membuat pembayaran Bayarcash.');
        }

        $data = $response->json();
        if (empty($data['url'])) {
            Transaction::where('stripe_invoice_id', $orderNumber)->update(['status' => 'failed']);
            Log::error('Bayarcash createPaymentIntent missing url', ['response' => $data]);
            throw new \Exception('Bayarcash gagal menjana pautan pembayaran.');
        }

        return [
            'url' => (string) $data['url'],
            'order_number' => $orderNumber,
            'payment_intent_id' => $data['id'] ?? null,
        ];
    }

    private function generateOrderNumber(): string
    {
        // Bayarcash: max 30 aksara. Contoh: BC270102182035A1B2
        do {
            $order = 'BC' . now()->format('ymdHis') . strtoupper(Str::random(4));
        } while (Transaction::where('stripe_invoice_id', $order)->exists());

        return $order;
    }

    // ---------------------------------------------------------------------
    // 2) Callback (server-to-server POST)
    // ---------------------------------------------------------------------

    /**
     * Proses transaction callback daripada Bayarcash.
     *
     * @return bool true = ack (HTTP 200), false = checksum/verification gagal (HTTP 400 → Bayarcash cuba semula)
     */
    public function handleCallback(array $payload): bool
    {
        if (!$this->verifyTransactionCallback($payload)) {
            Log::warning('Bayarcash callback: checksum tidak sah', [
                'order_number' => $payload['order_number'] ?? null,
            ]);
            return false;
        }

        $orderNumber = (string) ($payload['order_number'] ?? '');
        $transactionId = (string) ($payload['transaction_id'] ?? '');
        $status = (int) ($payload['status'] ?? 0);

        $tx = Transaction::where('stripe_invoice_id', $orderNumber)
            ->where('payment_gateway', 'bayarcash')
            ->first();

        if (!$tx) {
            Log::warning('Bayarcash callback: transaksi tidak dijumpai', [
                'order_number' => $orderNumber,
                'transaction_id' => $transactionId,
            ]);
            return true;
        }

        if ($status === self::STATUS_SUCCESS) {
            // Anti-spoofing: sahkan terus dengan API Bayarcash
            $remote = $this->getTransaction($transactionId);
            if (
                !$remote
                || (int) ($remote['status'] ?? 0) !== self::STATUS_SUCCESS
                || (string) ($remote['order_number'] ?? '') !== $orderNumber
            ) {
                Log::error('Bayarcash callback: pengesahan transaksi API gagal', [
                    'order_number' => $orderNumber,
                    'transaction_id' => $transactionId,
                ]);
                return false;
            }

            $amount = (float) ($remote['amount'] ?? $payload['amount'] ?? $tx->amount);
            $this->markPaid($tx, $transactionId, $amount);

            return true;
        }

        $failStatuses = [2 => 'failed', 4 => 'cancelled', 5 => 'abandoned'];
        if (isset($failStatuses[$status]) && $tx->status !== 'paid') {
            $tx->update([
                'status' => $failStatuses[$status],
                'gateway_reference' => $transactionId ?: $tx->gateway_reference,
            ]);
        }

        return true;
    }

    // ---------------------------------------------------------------------
    // 3) Return URL (browser redirect GET → disahkan oleh frontend melalui API)
    // ---------------------------------------------------------------------

    /**
     * Sahkan pembayaran apabila pengguna kembali daripada halaman Bayarcash.
     *
     * @return array{activated: bool, message: string}
     */
    public function verifyReturnPayment(User $user, array $params): array
    {
        // Idempotent: langganan Bayarcash sudah aktif
        $existing = Subscription::where('user_id', $user->id)
            ->where('payment_gateway', 'bayarcash')
            ->where('stripe_status', 'active')
            ->first();

        if ($existing) {
            return ['activated' => true, 'message' => 'Langganan anda sudah aktif.'];
        }

        if (empty($params['transaction_id']) || empty($params['order_number'])) {
            return ['activated' => false, 'message' => 'Data pembayaran Bayarcash tidak lengkap.'];
        }

        if (!$this->verifyReturnUrlCallback($params)) {
            Log::warning('Bayarcash return: checksum tidak sah', [
                'user_id' => $user->id,
                'order_number' => $params['order_number'] ?? null,
            ]);
            return ['activated' => false, 'message' => 'Pengesahan pembayaran Bayarcash gagal.'];
        }

        $orderNumber = (string) $params['order_number'];
        $transactionId = (string) $params['transaction_id'];

        $tx = Transaction::where('stripe_invoice_id', $orderNumber)
            ->where('payment_gateway', 'bayarcash')
            ->where('user_id', $user->id)
            ->first();

        if (!$tx) {
            Log::warning('Bayarcash return: transaksi tidak dijumpai', [
                'user_id' => $user->id,
                'order_number' => $orderNumber,
            ]);
            return ['activated' => false, 'message' => 'Transaksi pembayaran tidak dijumpai.'];
        }

        if ((int) ($params['status'] ?? 0) !== self::STATUS_SUCCESS) {
            if ($tx->status !== 'paid') {
                $tx->update(['status' => 'failed', 'gateway_reference' => $transactionId]);
            }
            return ['activated' => false, 'message' => 'Pembayaran belum berjaya atau tidak berjaya.'];
        }

        // Sahkan terus dengan API Bayarcash
        $remote = $this->getTransaction($transactionId);
        if (
            !$remote
            || (int) ($remote['status'] ?? 0) !== self::STATUS_SUCCESS
            || (string) ($remote['order_number'] ?? '') !== $orderNumber
        ) {
            Log::warning('Bayarcash return: pengesahan transaksi API gagal', [
                'user_id' => $user->id,
                'order_number' => $orderNumber,
                'transaction_id' => $transactionId,
            ]);
            return ['activated' => false, 'message' => 'Pembayaran belum dapat disahkan dengan Bayarcash.'];
        }

        $amount = (float) ($remote['amount'] ?? $params['amount'] ?? $tx->amount);
        $this->markPaid($tx, $transactionId, $amount);

        return ['activated' => true, 'message' => 'Tahniah! Langganan anda telah berjaya diaktifkan.'];
    }

    // ---------------------------------------------------------------------
    // 4) Semakan API
    // ---------------------------------------------------------------------

    public function getTransaction(string $transactionId): ?array
    {
        $cfg = $this->config();
        if (!$this->isConfigured() || $transactionId === '') {
            return null;
        }

        try {
            $response = Http::withToken((string) $cfg['api_token'])
                ->acceptJson()
                ->timeout(30)
                ->get($this->apiBase() . '/transactions/' . rawurlencode($transactionId));

            if (!$response->successful()) {
                Log::warning('Bayarcash getTransaction gagal', [
                    'status' => $response->status(),
                    'transaction_id' => $transactionId,
                ]);
                return null;
            }

            return $response->json();
        } catch (\Throwable $e) {
            Log::error('Bayarcash getTransaction exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Uji sambungan kredential Bayarcash (digunakan oleh butang "Uji Sambungan" di admin).
     *
     * @return array{ok: bool, message: string}
     */
    public function testConnection(): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'message' => 'Kredential Bayarcash belum lengkap (Personal Access Token, API Secret Key, Portal Key).'];
        }

        $cfg = $this->config();

        try {
            $response = Http::withToken((string) $cfg['api_token'])
                ->acceptJson()
                ->timeout(30)
                ->get($this->apiBase() . '/portals?portal_key=' . urlencode((string) $cfg['portal_key']));
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => 'Gagal menyambung ke Bayarcash: ' . $e->getMessage()];
        }

        if ($response->status() === 401) {
            return ['ok' => false, 'message' => 'Personal Access Token tidak sah atau telah tamat tempoh.'];
        }

        if (!$response->successful()) {
            $msg = $response->json('message') ?? $response->json('error.message') ?? ('HTTP ' . $response->status());
            return ['ok' => false, 'message' => 'Bayarcash memulangkan ralat: ' . (is_string($msg) ? $msg : 'HTTP ' . $response->status())];
        }

        $portal = null;
        foreach ($response->json('data') ?? [] as $p) {
            if (($p['portal_key'] ?? null) === (string) $cfg['portal_key']) {
                $portal = $p;
                break;
            }
        }

        if (!$portal) {
            return ['ok' => false, 'message' => 'Portal Key tidak dijumpai dalam akaun Bayarcash ini.'];
        }

        $enabled = array_map(fn ($c) => (int) ($c['id'] ?? 0), $portal['payment_channels'] ?? []);
        $missing = array_values(array_diff($cfg['payment_channels'], $enabled));

        if ($missing) {
            $supported = (array) config('bayarcash.channels', []);
            $names = array_map(fn ($id) => $supported[$id] ?? ('Channel ' . $id), $missing);
            return [
                'ok' => false,
                'message' => 'Sambungan berjaya, tetapi channel berikut belum diaktifkan pada portal: ' . implode(', ', $names) . '.',
            ];
        }

        return [
            'ok' => true,
            'message' => 'Sambungan berjaya! Portal: ' . ($portal['portal_name'] ?? '(tanpa nama)') . ' · ' . count($enabled) . ' channel aktif.',
        ];
    }

    // ---------------------------------------------------------------------
    // 5) Checksum (HMAC-SHA256 mengikut dokumentasi Bayarcash)
    // ---------------------------------------------------------------------

    /**
     * Checksum payment intent: payment_channel, order_number, amount, payer_name, payer_email.
     */
    public function paymentIntentChecksum(array $data): string
    {
        $channels = $data['payment_channel'] ?? [];
        $channels = is_array($channels) ? implode(',', $channels) : (string) $channels;

        return $this->hmac([
            'payment_channel' => $channels,
            'order_number' => (string) ($data['order_number'] ?? ''),
            'amount' => (string) ($data['amount'] ?? ''),
            'payer_name' => (string) ($data['payer_name'] ?? ''),
            'payer_email' => (string) ($data['payer_email'] ?? ''),
        ]);
    }

    public function verifyTransactionCallback(array $data): bool
    {
        $checksum = (string) ($data['checksum'] ?? '');
        if ($checksum === '') {
            return false;
        }

        $payload = [];
        foreach ([
            'record_type', 'transaction_id', 'exchange_reference_number', 'exchange_transaction_id',
            'order_number', 'currency', 'amount', 'payer_name', 'payer_email', 'payer_bank_name',
            'status', 'status_description', 'datetime',
        ] as $field) {
            $payload[$field] = $data[$field] ?? '';
        }

        return hash_equals($this->hmac($payload), $checksum);
    }

    public function verifyReturnUrlCallback(array $data): bool
    {
        $checksum = (string) ($data['checksum'] ?? '');
        if ($checksum === '') {
            return false;
        }

        $payload = [];
        foreach ([
            'transaction_id', 'exchange_reference_number', 'exchange_transaction_id',
            'order_number', 'currency', 'amount', 'payer_bank_name',
            'status', 'status_description',
        ] as $field) {
            $payload[$field] = $data[$field] ?? '';
        }

        return hash_equals($this->hmac($payload), $checksum);
    }

    private function hmac(array $payload): string
    {
        $secret = (string) ($this->config()['api_secret'] ?? '');
        ksort($payload);
        $string = implode('|', array_map(fn ($v) => (string) ($v ?? ''), $payload));

        return hash_hmac('sha256', $string, $secret);
    }

    // ---------------------------------------------------------------------
    // 6) Aktivasi langganan
    // ---------------------------------------------------------------------

    /**
     * Aktifkan langganan bagi transaksi yang telah dibayar (idempotent).
     */
    private function markPaid(Transaction $tx, string $gatewayRef, float $amount): void
    {
        if ($tx->status === 'paid') {
            return;
        }

        $user = User::find($tx->user_id);
        if (!$user) {
            Log::error('Bayarcash: pengguna tidak dijumpai', ['user_id' => $tx->user_id]);
            return;
        }

        DB::transaction(function () use ($user, $tx, $gatewayRef, $amount) {
            $plan = SubscriptionPlan::where('slug', 'lifetime')->first();
            if (!$plan) {
                $plan = SubscriptionPlan::create([
                    'slug' => 'lifetime',
                    'name' => 'Promo 1 Tahun',
                    'price_myr' => 1.00,
                    'duration_months' => 12,
                    'stripe_price_id' => null,
                    'is_active' => true,
                ]);
            }

            // Nyahaktif langganan lain pengguna
            $user->subscriptions()->update([
                'stripe_status' => 'canceled',
                'auto_renew' => false,
                'canceled_at' => now(),
            ]);

            $durationMonths = $plan->duration_months;
            $isLifetime = empty($durationMonths);
            $endsAt = $isLifetime ? null : now()->addMonths($durationMonths);

            $subscription = Subscription::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'payment_gateway' => 'bayarcash',
                ],
                [
                    'plan_id' => $plan->id,
                    'stripe_subscription_id' => 'bayarcash_' . $gatewayRef,
                    'stripe_status' => 'active',
                    'auto_renew' => false,
                    'is_lifetime' => $isLifetime,
                    'ends_at' => $endsAt,
                ]
            );

            $tx->update([
                'subscription_id' => $subscription->id,
                'payment_gateway' => 'bayarcash',
                'gateway_reference' => $gatewayRef,
                'amount' => $amount,
                'currency' => 'myr',
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        });

        // Facebook CAPI Purchase event
        try {
            app(FacebookCapiService::class)->sendPurchaseEvent($user, $amount);
        } catch (\Exception $e) {
            Log::error('Failed to trigger Facebook CAPI from Bayarcash subscription activation', [
                'error' => $e->getMessage(),
            ]);
        }

        Log::info('Bayarcash subscription activated', [
            'user_id' => $user->id,
            'ref' => $gatewayRef,
        ]);
    }
}
