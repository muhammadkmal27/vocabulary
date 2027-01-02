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

    public function activeCode(): string
    {
        try {
            $code = PaymentGateway::where('is_active', true)
                ->orderBy('sort_order')
                ->value('code');
        } catch (\Throwable $e) {
            $code = null;
        }

        return $code && in_array($code, self::GATEWAYS, true) ? $code : self::DEFAULT_GATEWAY;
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
     * Konfigurasi berkesan bagi gateway: nilai DB (jika ada) mengatasi nilai .env.
     */
    public function configFor(string $code): array
    {
        $saved = $this->row($code)?->config ?? [];

        if ($code === 'toyyibpay') {
            return [
                'secret_key' => $saved['secret_key'] ?? config('toyyibpay.secret_key'),
                'category_code' => $saved['category_code'] ?? config('toyyibpay.category_code'),
                'sandbox' => $saved['sandbox'] ?? (bool) config('toyyibpay.sandbox', true),
            ];
        }

        if ($code === 'bayarcash') {
            $channels = $saved['payment_channels'] ?? config('bayarcash.payment_channels', [1]);
            $channels = array_values(array_filter(array_map('intval', (array) $channels)));

            return [
                'api_token' => $saved['api_token'] ?? config('bayarcash.api_token'),
                'api_secret' => $saved['api_secret'] ?? config('bayarcash.api_secret'),
                'portal_key' => $saved['portal_key'] ?? config('bayarcash.portal_key'),
                'sandbox' => $saved['sandbox'] ?? (bool) config('bayarcash.sandbox', true),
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

    public function isConfigured(string $code): bool
    {
        $cfg = $this->configFor($code);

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
