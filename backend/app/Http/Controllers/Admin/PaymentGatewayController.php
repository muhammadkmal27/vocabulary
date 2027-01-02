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
        $active = $this->gateways->activeCode();
        $items = PaymentGateway::orderBy('sort_order')->get()
            ->map(fn (PaymentGateway $g) => $this->present($g, $active))
            ->values();

        return response()->json([
            'active' => $active,
            'active_label' => $this->gateways->label($active),
            'gateways' => $items,
            'available_channels' => config('bayarcash.channels', []),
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
            'gateway' => $this->present($gateway->fresh(), $this->gateways->activeCode()),
        ]);
    }

    /**
     * Tukar gateway pembayaran aktif (hanya satu aktif pada satu masa).
     */
    public function activate(string $code)
    {
        $gateway = PaymentGateway::where('code', $code)->firstOrFail();

        if (!$this->gateways->isConfigured($code)) {
            $envVars = implode(', ', $this->gateways->envVarNames($code));
            return response()->json([
                'message' => "Gateway {$gateway->name} belum dikonfigurasi. Tetapkan kredential dalam .env pelayan ({$envVars}) atau isi di kad {$gateway->name}.",
            ], 422);
        }

        DB::transaction(function () use ($gateway) {
            PaymentGateway::where('id', '!=', $gateway->id)->update(['is_active' => false]);
            $gateway->update(['is_active' => true]);
        });

        return response()->json([
            'message' => "{$gateway->name} kini menjadi payment gateway aktif.",
            'active' => $gateway->code,
            'active_label' => $gateway->name,
        ]);
    }

    /**
     * Uji sambungan / kredential gateway.
     */
    public function test(string $code)
    {
        $gateway = PaymentGateway::where('code', $code)->firstOrFail();

        if ($code === 'bayarcash') {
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
            return response()->json([
                'ok' => $configured,
                'message' => $configured
                    ? "Kredential ToyyibPay lengkap ({$source}) · Mod: {$mode}. (Ujian API langsung tidak disokong oleh ToyyibPay.)"
                    : 'Kredential ToyyibPay belum lengkap — tetapkan TOYYIBPAY_SECRET_KEY & TOYYIBPAY_CATEGORY_CODE dalam .env pelayan.',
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

    private function present(PaymentGateway $gateway, string $active): array
    {
        $cfg = $this->gateways->configFor($gateway->code);
        $source = $this->gateways->configSource($gateway->code);

        return [
            'id' => $gateway->id,
            'code' => $gateway->code,
            'name' => $gateway->name,
            'description' => $gateway->description,
            'is_active' => $gateway->code === $active,
            'configured' => $this->gateways->isConfigured($gateway->code),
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
