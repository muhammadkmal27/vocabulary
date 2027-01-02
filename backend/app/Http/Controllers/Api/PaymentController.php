<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Services\BayarcashService;
use App\Services\PaymentGatewayManager;
use App\Services\ToyyibPayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Titik masuk pembayaran bersatu untuk frontend (/promo & /pricing).
 *
 * Frontend tidak perlu tahu gateway mana yang aktif — ia bertanya melalui
 * `info()` dan memanggil `create()` / `verifyReturn()`. Backend menghantar
 * permintaan kepada gateway aktif (ToyyibPay atau Bayarcash) yang dipilih di
 * Admin → Payment Gateway.
 */
class PaymentController extends Controller
{
    public function __construct(
        private PaymentGatewayManager $gateways,
        private ToyyibPayService $toyyibpay,
        private BayarcashService $bayarcash,
    ) {}

    /**
     * Maklumat gateway aktif + status promo/kuota untuk halaman harga & promo.
     */
    public function info()
    {
        $code = $this->gateways->enabledPromoCode();
        $plan = SubscriptionPlan::where('slug', 'lifetime')->first();
        $limit = $plan ? $plan->member_limit : null;
        $unlimited = $limit === null;

        $count = Subscription::whereIn('payment_gateway', ['toyyibpay', 'bayarcash'])
            ->where('is_lifetime', true)
            ->where('stripe_status', 'active')
            ->count();

        return response()->json([
            'gateway' => $code,
            'gateway_label' => $code ? $this->gateways->label($code) : null,
            'payment_method_label' => $code ? $this->gateways->paymentMethodLabel($code) : null,
            'gateway_configured' => $code ? $this->gateways->isConfigured($code) : false,
            'quota_used' => $count,
            'quota_remaining' => $unlimited ? null : max(0, $limit - $count),
            'quota_unlimited' => $unlimited,
            'is_available' => $code !== null
                && ($unlimited || $count < $limit)
                && ($plan ? (bool) $plan->is_active : true),
            'plan' => $plan,
        ]);
    }

    /**
     * Cipta pembayaran promo melalui gateway aktif.
     */
    public function create(Request $request)
    {
        $request->validate([
            'success_url' => 'nullable|url',
            'cf-turnstile-response' => [app()->environment('testing') ? 'nullable' : 'required', new \App\Rules\Turnstile()],
        ]);

        $gateway = $this->gateways->enabledPromoCode();

        try {
            if ($gateway === null) {
                throw new \Exception('Tiada payment gateway promo diaktifkan. Sila hubungi sokongan.');
            }

            $successUrl = $this->safeSuccessUrl($request->success_url);

            if ($gateway === 'toyyibpay') {
                $url = $this->toyyibpay->createBill($request->user(), $successUrl);
                return response()->json(['url' => $url, 'gateway' => 'toyyibpay']);
            }

            if ($gateway === 'bayarcash') {
                $plan = SubscriptionPlan::where('slug', 'lifetime')->first();
                if (!$plan) {
                    throw new \Exception('Pelan promosi tidak dijumpai.');
                }
                // return_url tanpa query string; Bayarcash menambah parameter sendiri.
                $returnUrl = explode('?', $successUrl, 2)[0];
                $result = $this->bayarcash->createPaymentIntent($request->user(), $plan, $returnUrl);
                return response()->json([
                    'url' => $result['url'],
                    'order_number' => $result['order_number'],
                    'gateway' => 'bayarcash',
                ]);
            }

            throw new \Exception('Gateway pembayaran aktif tidak menyokong aliran promosi ini.');
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Sahkan pembayaran apabila pengguna kembali daripada halaman pembayaran.
     * Menentukan gateway berdasarkan parameter yang dihantar:
     *  - ToyyibPay: `billcode`
     *  - Bayarcash: `transaction_id` + `order_number`
     */
    public function verifyReturn(Request $request)
    {
        $gateway = null;
        if ($request->filled('billcode')) {
            $gateway = 'toyyibpay';
        } elseif ($request->filled('transaction_id') && $request->filled('order_number')) {
            $gateway = 'bayarcash';
        }

        if (!$gateway) {
            return response()->json([
                'activated' => false,
                'message' => 'Data pengesahan pembayaran tidak lengkap.',
            ], 422);
        }

        try {
            if ($gateway === 'toyyibpay') {
                $result = $this->toyyibpay->verifyReturnPayment($request->user(), (string) $request->billcode);
            } else {
                $result = $this->bayarcash->verifyReturnPayment($request->user(), $request->all());
            }

            return response()->json($result, $result['activated'] ? 200 : 422);
        } catch (\Throwable $e) {
            Log::error('Payment verifyReturn error', ['gateway' => $gateway, 'error' => $e->getMessage()]);
            return response()->json([
                'activated' => false,
                'message' => 'Ralat semasa mengesahkan pembayaran.',
            ], 500);
        }
    }

    private function safeSuccessUrl(?string $successUrl): string
    {
        $appUrl = (string) config('app.url');
        $fallback = rtrim($appUrl, '/') . '/subscription?success=1';
        if (!$successUrl) {
            return $fallback;
        }

        $appHost = parse_url($appUrl, PHP_URL_HOST);
        $reqHost = parse_url($successUrl, PHP_URL_HOST);
        if (!$reqHost || !$appHost || strtolower($reqHost) !== strtolower($appHost)) {
            return $fallback;
        }

        return $successUrl;
    }
}
