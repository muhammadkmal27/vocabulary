<?php

namespace App\Services;

use App\Models\PaymentGateway;

/**
 * Pengurus payment gateway aktif (ToyyibPay / Bayarcash / Stripe).
 *
 * Gateway aktif disimpan dalam jadual `payment_gateways` (ditukar oleh admin
 * melalui /admin/payment-gateways). Kredential gateway disimpan dalam lajur
 * `config` (disulitkan) dan mengatasi nilai .env.
 */
class PaymentGatewayManager
{
    public const DEFAULT_GATEWAY = 'toyyibpay';

    public const GATEWAYS = ['toyyibpay', 'bayarcash', 'stripe'];

    /** Gateway untuk pelan Promo 1 Tahun — saling eksklusif (hanya satu hidup pada satu masa). */
    public const PROMO_GATEWAYS = ['toyyibpay', 'bayarcash'];

    /**
     * Gateway promo yang sedang dihidupkan (toggle ON), atau null jika kedua-duanya dimatikan.
     */
    public function enabledPromoCode(): ?string
    {
        try {
            $code = PaymentGateway::where('is_active', true)
                ->whereIn('code', self::PROMO_GATEWAYS)
                ->orderBy('sort_order')
                ->value('code');
        } catch (\Throwable $e) {
            $code = null;
        }

        return $code ?: null;
    }

    public function isEnabled(string $code): bool
    {
        try {
            return (bool) PaymentGateway::where('code', $code)->value('is_active');
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Gateway promo aktif; jika tiada (kedua-dua OFF), pulangkan null.
     */
    public function activeCode(): ?string
    {
        return $this->enabledPromoCode();
    }

    public function label(string $code): string
    {
        return match ($code) {
            'bayarcash' => 'Bayarcash',
            'stripe' => 'Stripe',
            default => 'ToyyibPay',
        };
    }

    public function row(string $code): ?PaymentGateway
    {
        try {
            return PaymentGateway::where('code', $code)->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Kredential lalai daripada fail .env pelayan (config/…php).
     */
    public function envConfigFor(string $code): array
    {
        if ($code === 'toyyibpay') {
            return [
                'secret_key' => config('toyyibpay.secret_key'),
                'category_code' => config('toyyibpay.category_code'),
                'sandbox' => (bool) config('toyyibpay.sandbox', true),
            ];
        }

        if ($code === 'bayarcash') {
            $channels = array_values(array_filter(array_map('intval', (array) config('bayarcash.payment_channels', [1]))));

            return [
                'api_token' => config('bayarcash.api_token'),
                'api_secret' => config('bayarcash.api_secret'),
                'portal_key' => config('bayarcash.portal_key'),
                'sandbox' => (bool) config('bayarcash.sandbox', true),
                'payment_channels' => $channels ?: [1],
            ];
        }

        if ($code === 'stripe') {
            return [
                'secret_key' => config('stripe.secret'),
                'webhook_secret' => config('stripe.webhook_secret'),
                'sandbox' => false,
            ];
        }

        return [];
    }

    /**
     * Konfigurasi berkesan bagi gateway: nilai .env pelayan menjadi asas,
     * nilai yang disimpan melalui Admin → Payment Gateway (jika ada) mengatasinya.
     */
    public function configFor(string $code): array
    {
        $env = $this->envConfigFor($code);
        $saved = $this->row($code)?->config ?? [];
        if (!is_array($saved)) {
            $saved = [];
        }

        if ($code === 'toyyibpay' || $code === 'stripe') {
            return array_merge($env, array_filter($saved, fn ($v) => $v !== null && $v !== ''));
        }

        if ($code === 'bayarcash') {
            $merged = $env;
            foreach (['api_token', 'api_secret', 'portal_key'] as $key) {
                if (!empty($saved[$key])) {
                    $merged[$key] = $saved[$key];
                }
            }
            if (array_key_exists('sandbox', $saved)) {
                $merged['sandbox'] = (bool) $saved['sandbox'];
            }
            if (!empty($saved['payment_channels'])) {
                $merged['payment_channels'] = array_values(array_filter(array_map('intval', (array) $saved['payment_channels'])));
            }

            return $merged;
        }

        return [];
    }

    public function isConfigured(string $code): bool
    {
        return $this->isConfigComplete($code, $this->configFor($code));
    }

    public function isEnvConfigured(string $code): bool
    {
        return $this->isConfigComplete($code, $this->envConfigFor($code));
    }

    public function isAdminConfigured(string $code): bool
    {
        $saved = $this->row($code)?->config ?? [];
        if (!is_array($saved) || $saved === []) {
            return false;
        }

        // Kira 'admin' hanya jika ada kredential sebenar yang disimpan melalui borang
        // (bukan sekadar toggle sandbox/channel).
        return match ($code) {
            'toyyibpay' => !empty($saved['secret_key']) || !empty($saved['category_code']),
            'bayarcash' => !empty($saved['api_token']) || !empty($saved['api_secret']) || !empty($saved['portal_key']),
            default => false,
        };
    }

    private function isConfigComplete(string $code, array $cfg): bool
    {
        return match ($code) {
            'toyyibpay' => !empty($cfg['secret_key']) && !empty($cfg['category_code']),
            'bayarcash' => !empty($cfg['api_token'])
                && !empty($cfg['api_secret'])
                && !empty($cfg['portal_key'])
                && !empty($cfg['payment_channels']),
            'stripe' => !empty($cfg['secret_key']),
            default => false,
        };
    }

    /**
     * Sumber kredential berkesan: 'admin' (diisi di halaman admin), 'env' (.env pelayan), atau 'none'.
     */
    public function configSource(string $code): string
    {
        if ($this->isAdminConfigured($code)) {
            return 'admin';
        }
        if ($this->isEnvConfigured($code)) {
            return 'env';
        }

        return 'none';
    }

    /**
     * Nama pemboleh ubah .env yang dibaca bagi gateway ini.
     */
    public function envVarNames(string $code): array
    {
        return match ($code) {
            'toyyibpay' => ['TOYYIBPAY_SECRET_KEY', 'TOYYIBPAY_CATEGORY_CODE', 'TOYYIBPAY_SANDBOX'],
            'bayarcash' => ['BAYARCASH_API_TOKEN', 'BAYARCASH_API_SECRET', 'BAYARCASH_PORTAL_KEY', 'BAYARCASH_SANDBOX', 'BAYARCASH_PAYMENT_CHANNELS'],
            'stripe' => ['STRIPE_SECRET_KEY', 'STRIPE_WEBHOOK_SECRET'],
            default => [],
        };
    }

    /**
     * Pemboleh ubah .env wajib yang belum dibaca (kosong/tiada) bagi gateway ini.
     */
    public function missingEnvVars(string $code): array
    {
        $cfg = $this->configFor($code);

        return match ($code) {
            'toyyibpay' => array_values(array_filter([
                empty($cfg['secret_key']) ? 'TOYYIBPAY_SECRET_KEY' : null,
                empty($cfg['category_code']) ? 'TOYYIBPAY_CATEGORY_CODE' : null,
            ])),
            'bayarcash' => array_values(array_filter([
                empty($cfg['api_token']) ? 'BAYARCASH_API_TOKEN' : null,
                empty($cfg['api_secret']) ? 'BAYARCASH_API_SECRET' : null,
                empty($cfg['portal_key']) ? 'BAYARCASH_PORTAL_KEY' : null,
                empty($cfg['payment_channels']) ? 'BAYARCASH_PAYMENT_CHANNELS' : null,
            ])),
            'stripe' => array_values(array_filter([
                empty($cfg['secret_key']) ? 'STRIPE_SECRET_KEY' : null,
            ])),
            default => [],
        };
    }

    /**
     * Label kaedah pembayaran untuk dipaparkan pada halaman harga/promo.
     */
    public function paymentMethodLabel(string $code): string
    {
        if ($code === 'bayarcash') {
            $supported = (array) config('bayarcash.channels', []);
            $labels = [];
            foreach ($this->configFor('bayarcash')['payment_channels'] ?? [1] as $channel) {
                $labels[] = $supported[$channel] ?? ('Channel ' . $channel);
            }
            return $labels ? implode(' / ', $labels) : 'FPX';
        }

        if ($code === 'stripe') {
            return 'Kad Kredit/Debit';
        }

        return 'FPX';
    }
}
