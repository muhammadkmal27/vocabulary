<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Services\BayarcashService;
use App\Services\PaymentGatewayManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentGatewayController extends Controller
{
    public function __construct(
        private PaymentGatewayManager $gateways,
        private BayarcashService $bayarcash,
    ) {}

    public function index()
    {
        $promoActive = $this->gateways->enabledPromoCode();
        $items = PaymentGateway::orderBy('sort_order')->get()
            ->map(fn (PaymentGateway $g) => $this->present($g))
            ->values();

        return response()->json([
            'active' => $promoActive,
            'active_label' => $promoActive ? $this->gateways->label($promoActive) : null,
            'stripe_enabled' => $this->gateways->isEnabled('stripe'),
            'gateways' => $items,
            'available_channels' => config('bayarcash.channels', []),
            'config_cached' => app()->configurationIsCached(),
        ]);
    }

    /**
     * Simpan kredential gateway (disulitkan dalam DB). Nilai kosong = kekalkan nilai sedia ada.
     */
    public function update(Request $request, string $code)
    {
        $gateway = PaymentGateway::where('code', $code)->firstOrFail();
        $current = $gateway->config ?? [];

        if ($code === 'toyyibpay') {
            $data = $request->validate([
                'secret_key' => 'nullable|string|max:255',
                'category_code' => 'nullable|string|max:255',
                'sandbox' => 'boolean',
            ]);
            if (!empty($data['secret_key'])) {
                $current['secret_key'] = trim($data['secret_key']);
            }
            if (!empty($data['category_code'])) {
                $current['category_code'] = trim($data['category_code']);
            }
            if (array_key_exists('sandbox', $data)) {
                $current['sandbox'] = (bool) $data['sandbox'];
            }
        } elseif ($code === 'bayarcash') {
            $allowedChannels = array_keys((array) config('bayarcash.channels', []));
            $data = $request->validate([
                'api_token' => 'nullable|string|max:4000',
                'api_secret' => 'nullable|string|max:255',
                'portal_key' => 'nullable|string|max:255',
                'sandbox' => 'boolean',
                'payment_channels' => 'nullable|array|min:1',
                'payment_channels.*' => 'integer|in:' . implode(',', $allowedChannels),
            ]);
            if (!empty($data['api_token'])) {
                $current['api_token'] = trim($data['api_token']);
            }
            if (!empty($data['api_secret'])) {
                $current['api_secret'] = trim($data['api_secret']);
            }
            if (!empty($data['portal_key'])) {
                $current['portal_key'] = trim($data['portal_key']);
            }
            if (array_key_exists('sandbox', $data)) {
                $current['sandbox'] = (bool) $data['sandbox'];
            }
            if (!empty($data['payment_channels'])) {
                $current['payment_channels'] = array_values(array_unique(array_map('intval', $data['payment_channels'])));
            }
        } else {
            return response()->json([
                'message' => 'Konfigurasi Stripe ditetapkan melalui fail .env pelayan (STRIPE_SECRET_KEY / STRIPE_WEBHOOK_SECRET).',
            ], 422);
        }

        $gateway->update(['config' => $current]);

        return response()->json([
            'message' => "Konfigurasi {$gateway->name} telah disimpan.",
            'gateway' => $this->present($gateway->fresh()),
        ]);
    }

    /**
     * Hidupkan / matikan gateway (toggle ON/OFF).
     *
     * - ToyyibPay & Bayarcash (Promo 1 Tahun): saling eksklusif — menghidupkan satu
     *   akan mematikan yang satu lagi secara automatik.
     * - Stripe (Monthly Premium): bebas, boleh hidup serentak dengan gateway promo.
     */
    public function toggle(Request $request, string $code)
    {
        $gateway = PaymentGateway::where('code', $code)->firstOrFail();
        // Terima flag dari body JSON atau query string (cth ?enabled=1).
        $enabled = $request->boolean('enabled', !$gateway->is_active);

        $isPromo = in_array($code, PaymentGatewayManager::PROMO_GATEWAYS, true);

        DB::transaction(function () use ($gateway, $enabled, $isPromo, $code) {
            if ($enabled && $isPromo) {
                // Hidupkan gateway promo → matikan gateway promo yang lain.
                PaymentGateway::where('code', '!=', $code)
                    ->whereIn('code', PaymentGatewayManager::PROMO_GATEWAYS)
                    ->update(['is_active' => false]);
            }
            $gateway->update(['is_active' => $enabled]);
        });

        $warning = null;
        if ($enabled && !$this->gateways->isConfigured($code)) {
            $missing = $this->gateways->missingEnvVars($code);
            $list = $missing ? implode(', ', $missing) : implode(', ', $this->gateways->envVarNames($code));
            $warning = "{$gateway->name} dihidupkan, tetapi kredential belum lengkap — pemboleh ubah belum dibaca: {$list}. "
                . (app()->configurationIsCached()
                    ? 'Jika sudah ditambah dalam .env pelayan, jalankan: docker compose up -d && docker exec vocabulary-laravel-prod php artisan config:cache'
                    : 'Tambah dalam .env pelayan atau isi borang admin.');
        }

        $promoActive = $this->gateways->enabledPromoCode();
        $message = $enabled
            ? ($isPromo
                ? "{$gateway->name} dihidupkan (ToyyibPay/Bayarcash saling eksklusif — gateway promo lain dimatikan)."
                : "{$gateway->name} dihidupkan (boleh serentak dengan gateway Promo 1 Tahun).")
            : "{$gateway->name} dimatikan.";

        if (!$enabled && $isPromo && $promoActive === null) {
            $message .= ' Perhatian: tiada gateway promo yang hidup — pelan Promo 1 Tahun tidak akan dipaparkan.';
        }

        return response()->json([
            'message' => $message,
            'enabled' => $enabled,
            'warning' => $warning,
            'missing_env_vars' => $enabled && !$this->gateways->isConfigured($code)
                ? $this->gateways->missingEnvVars($code)
                : [],
            'active' => $promoActive,
            'active_label' => $promoActive ? $this->gateways->label($promoActive) : null,
            'stripe_enabled' => $this->gateways->isEnabled('stripe'),
        ]);
    }

    /**
     * Uji sambungan / kredential gateway.
     */
    public function test(string $code)
    {
        $gateway = PaymentGateway::where('code', $code)->firstOrFail();

        if ($code === 'bayarcash') {
            if (!$this->gateways->isConfigured('bayarcash')) {
                $missing = implode(', ', $this->gateways->missingEnvVars('bayarcash'));
                return response()->json([
                    'ok' => false,
                    'message' => "Kredential Bayarcash belum lengkap — pemboleh ubah belum dibaca: {$missing}. "
                        . (app()->configurationIsCached()
                            ? 'Jika sudah ditambah dalam .env pelayan, jalankan: docker compose up -d && docker exec vocabulary-laravel-prod php artisan config:cache'
                            : 'Tambah dalam .env pelayan atau isi borang admin.'),
                ]);
            }
            $result = $this->bayarcash->testConnection();
            return response()->json([
                'ok' => (bool) ($result['ok'] ?? false),
                'message' => (string) ($result['message'] ?? ''),
            ]);
        }

        if ($code === 'toyyibpay') {
            $configured = $this->gateways->isConfigured('toyyibpay');
            $cfg = $this->gateways->configFor('toyyibpay');
            $mode = !empty($cfg['sandbox']) ? 'Sandbox (dev.toyyibpay.com)' : 'Production (toyyibpay.com)';
            $source = $this->sourceLabel('toyyibpay');
            $missing = implode(', ', $this->gateways->missingEnvVars('toyyibpay'));
            return response()->json([
                'ok' => $configured,
                'message' => $configured
                    ? "Kredential ToyyibPay lengkap ({$source}) · Mod: {$mode}. (Ujian API langsung tidak disokong oleh ToyyibPay.)"
                    : "Kredential ToyyibPay belum lengkap — pemboleh ubah belum dibaca: {$missing}.",
            ]);
        }

        $configured = $this->gateways->isConfigured($code);
        return response()->json([
            'ok' => $configured,
            'message' => $configured
                ? 'Kredential Stripe lengkap (.env).'
                : 'Kredential Stripe belum ditetapkan dalam .env (STRIPE_SECRET_KEY).',
        ]);
    }

    private function sourceLabel(string $code): string
    {
        return match ($this->gateways->configSource($code)) {
            'admin' => 'melalui Admin',
            'env' => 'dari .env',
            default => 'tiada',
        };
    }

    private function present(PaymentGateway $gateway): array
    {
        $cfg = $this->gateways->configFor($gateway->code);
        $source = $this->gateways->configSource($gateway->code);

        return [
            'id' => $gateway->id,
            'code' => $gateway->code,
            'name' => $gateway->name,
            'description' => $gateway->description,
            'is_active' => (bool) $gateway->is_active,
            'is_promo' => in_array($gateway->code, PaymentGatewayManager::PROMO_GATEWAYS, true),
            'configured' => $this->gateways->isConfigured($gateway->code),
            'missing_env_vars' => $this->gateways->missingEnvVars($gateway->code),
            'config_source' => $source,
            'source_label' => $this->sourceLabel($gateway->code),
            'env_configured' => $this->gateways->isEnvConfigured($gateway->code),
            'env_vars' => $this->gateways->envVarNames($gateway->code),
            'editable' => in_array($gateway->code, ['toyyibpay', 'bayarcash'], true),
            'sandbox' => (bool) ($cfg['sandbox'] ?? false),
            'payment_channels' => $gateway->code === 'bayarcash'
                ? array_values(array_map('intval', (array) ($cfg['payment_channels'] ?? [1])))
                : [],
            'masked' => [
                'secret_key' => $this->mask($cfg['secret_key'] ?? null),
                'category_code' => $this->mask($cfg['category_code'] ?? null),
                'api_token' => $this->mask($cfg['api_token'] ?? null),
                'api_secret' => $this->mask($cfg['api_secret'] ?? null),
                'portal_key' => $this->mask($cfg['portal_key'] ?? null),
            ],
        ];
    }

    private function mask(?string $value): string
    {
        $value = (string) ($value ?? '');
        if ($value === '') {
            return '';
        }
        $len = strlen($value);
        if ($len <= 8) {
            return str_repeat('•', $len);
        }

        return substr($value, 0, 4) . str_repeat('•', 6) . substr($value, -4);
    }
}
