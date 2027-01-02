<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Services\BayarcashService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BayarcashController extends Controller
{
    public function __construct(private BayarcashService $bayarcash) {}

    /**
     * Status promo (kuota & plan lifetime) — sama bentuk dengan ToyyibPayController::status().
     */
    public function status()
    {
        $plan = SubscriptionPlan::where('slug', 'lifetime')->first();
        // member_limit null (lalai) = tanpa had — tiada sekatan kuota.
        $limit = $plan ? $plan->member_limit : null;
        $unlimited = $limit === null;

        $count = Subscription::whereIn('payment_gateway', ['toyyibpay', 'bayarcash'])
            ->where('is_lifetime', true)
            ->where('stripe_status', 'active')
            ->count();

        return response()->json([
            'quota_used' => $count,
            'quota_remaining' => $unlimited ? null : max(0, $limit - $count),
            'quota_unlimited' => $unlimited,
            'is_available' => ($unlimited || $count < $limit) && ($plan ? (bool) $plan->is_active : true),
            'plan' => $plan,
            'gateway' => 'bayarcash',
        ]);
    }

    public function createPayment(Request $request)
    {
        $request->validate([
            'success_url' => 'nullable|url',
            'cf-turnstile-response' => [app()->environment('testing') ? 'nullable' : 'required', new \App\Rules\Turnstile()],
        ]);

        try {
            $returnUrl = $this->safeReturnUrl($request->success_url);
            $plan = SubscriptionPlan::where('slug', 'lifetime')->first();
            if (!$plan) {
                throw new \Exception('Pelan promosi tidak dijumpai.');
            }

            $result = $this->bayarcash->createPaymentIntent($request->user(), $plan, $returnUrl);

            return response()->json([
                'url' => $result['url'],
                'order_number' => $result['order_number'],
                'gateway' => 'bayarcash',
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    /**
     * Callback server-to-server daripada Bayarcash (POST).
     */
    public function callback(Request $request)
    {
        try {
            $ok = $this->bayarcash->handleCallback($request->all());
        } catch (\Throwable $e) {
            Log::error('Bayarcash callback error', ['error' => $e->getMessage()]);
            return response('ERROR', 500);
        }

        return response($ok ? 'OK' : 'INVALID', $ok ? 200 : 400);
    }

    /**
     * Dipanggil oleh frontend selepas pengguna kembali daripada halaman Bayarcash.
     */
    public function verifyReturn(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|string|max:100',
            'order_number' => 'required|string|max:100',
        ]);

        try {
            $result = $this->bayarcash->verifyReturnPayment($request->user(), $request->all());
            return response()->json($result, $result['activated'] ? 200 : 422);
        } catch (\Throwable $e) {
            Log::error('Bayarcash verifyReturn error', ['error' => $e->getMessage()]);
            return response()->json([
                'activated' => false,
                'message' => 'Ralat semasa mengesahkan pembayaran.',
            ], 500);
        }
    }

    /**
     * return_url mesti URL sendiri (elak open redirect) dan tanpa query string
     * (Bayarcash akan menambah parameter return_url sendiri).
     */
    private function safeReturnUrl(?string $successUrl): string
    {
        $appUrl = (string) config('app.url');
        $fallback = rtrim($appUrl, '/') . '/subscription';

        if (!$successUrl) {
            return $fallback;
        }

        $appHost = parse_url($appUrl, PHP_URL_HOST);
        $reqHost = parse_url($successUrl, PHP_URL_HOST);
        if (!$reqHost || !$appHost || strtolower($reqHost) !== strtolower($appHost)) {
            return $fallback;
        }

        return explode('?', $successUrl, 2)[0];
    }
}
