<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendBroadcastEmail;
use App\Mail\BroadcastEmail;
use App\Models\EmailBroadcast;
use App\Models\User;
use App\Models\Subscription;
use App\Models\CouponRedemption;
use App\Services\EmailAddressVerifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class EmailBroadcastController extends Controller
{
    /**
     * Helper to get all user IDs with active paid access (Stripe, ToyyibPay, or Coupon).
     */
    protected function getPaidUserIds()
    {
        $fromSubs = Subscription::where('stripe_status', 'active')
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>', now());
            })
            ->pluck('user_id');

        $fromCoupons = CouponRedemption::whereHas('coupon', fn($q) => $q->where('is_active', true))
            ->pluck('user_id');

        return $fromSubs->concat($fromCoupons)->unique();
    }

    /**
     * Get users available as email recipients with filtering.
     */
    public function recipients(Request $request): JsonResponse
    {
        $search = $request->query('search');
        $filter = $request->query('filter', 'all'); // all, subscribed, free
        $paidUserIds = $this->getPaidUserIds();

        $query = User::select('id', 'name', 'email', 'role', 'created_at')
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->latest();

        if ($search) {
            $searchLower = strtolower($search);
            $query->where(function ($q) use ($searchLower) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$searchLower}%"])
                  ->orWhereRaw('LOWER(email) LIKE ?', ["%{$searchLower}%"]);
            });
        }

        if ($filter === 'subscribed') {
            $query->whereIn('id', $paidUserIds);
        } elseif ($filter === 'free') {
            $query->whereNotIn('id', $paidUserIds);
        }

        $users = $query->limit(500)->get();

        $totalAll = User::whereNotNull('email')->where('email', '!=', '')->count();
        $totalPaid = User::whereIn('id', $paidUserIds)->whereNotNull('email')->where('email', '!=', '')->count();
        $totalFree = max(0, $totalAll - $totalPaid);

        return response()->json([
            'total'      => $users->count(),
            'total_all'  => $totalAll,
            'total_paid' => $totalPaid,
            'total_free' => $totalFree,
            'users'      => $users,
        ]);
    }

    /**
     * Broadcast email to all users or selected users.
     */
    public function send(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'subject'        => 'required|string|min:3|max:255',
            'body'           => 'required|string|min:5',
            'recipient_type' => 'required|in:all,selected,subscribed,free,test',
            'user_ids'       => 'required_if:recipient_type,selected|array',
            'user_ids.*'     => 'uuid|exists:users,id',
            'test_email'     => 'nullable|email|max:255',
            'delay_seconds'  => 'nullable|integer|min:5|max:120',
        ], [
            'subject.required'        => 'Sila masukkan subjek emel.',
            'body.required'           => 'Sila masukkan kandungan emel.',
            'recipient_type.required' => 'Sila pilih jenis penerima emel.',
            'user_ids.required_if'    => 'Sila pilih sekurang-kurangnya seorang penerima.',
            'delay_seconds.integer'   => 'Jeda antara emel mesti dalam saat (nombor bulat).',
            'delay_seconds.min'       => 'Jeda minimum ialah 5 saat.',
            'delay_seconds.max'       => 'Jeda maksimum ialah 120 saat.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $recipientType = $request->input('recipient_type');
        $subject = trim($request->input('subject'));
        $body = trim($request->input('body'));

        $verifier = app(EmailAddressVerifier::class);
        $recipients = collect();

        if ($recipientType === 'test') {
            $testEmail = trim((string) ($request->input('test_email', 'saashouse.mail@gmail.com') ?: 'saashouse.mail@gmail.com'));

            if (! $verifier->isDeliverable($testEmail)) {
                return response()->json([
                    'message' => 'Alamat emel ujian tidak sah atau domain tidak boleh menerima emel.',
                ], 422);
            }

            $recipients->push((object) [
                'id'    => null,
                'name'  => 'Admin Test',
                'email' => $verifier->normalize($testEmail),
            ]);
        } elseif ($recipientType === 'selected') {
            $userIds = $request->input('user_ids', []);
            $recipients = User::whereIn('id', $userIds)
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->get();
        } elseif ($recipientType === 'subscribed') {
            $paidUserIds = $this->getPaidUserIds();
            $recipients = User::whereIn('id', $paidUserIds)
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->get();
        } elseif ($recipientType === 'free') {
            $paidUserIds = $this->getPaidUserIds();
            $recipients = User::whereNotIn('id', $paidUserIds)
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->get();
        } else {
            // All users
            $recipients = User::whereNotNull('email')
                ->where('email', '!=', '')
                ->get();
        }

        // Hanya hantar kepada alamat yang sah, unik dan domainnya boleh menerima emel.
        // Alamat tidak sah / tiada pengguna menyebabkan bounce dan Gmail menganggap kita bot.
        $skippedRecipients = 0;
        $seenEmails = [];

        $recipients = $recipients->filter(function ($recipient) use ($verifier, &$seenEmails, &$skippedRecipients) {
            $email = $verifier->normalize($recipient->email ?? null);

            if ($email === null || ! $verifier->isDeliverable($email)) {
                $skippedRecipients++;
                Log::warning("Penerima siaran dilangkau kerana emel tidak sah / domain tidak boleh terima emel: {$recipient->email}");

                return false;
            }

            if (isset($seenEmails[$email])) {
                return false;
            }

            $seenEmails[$email] = true;
            $recipient->email = $email;

            return true;
        })->values();

        if ($recipients->isEmpty()) {
            $message = 'Tiada penerima dijumpai untuk kriteria yang dipilih.';
            if ($skippedRecipients > 0) {
                $message = "Tiada penerima sah dijumpai ({$skippedRecipients} alamat tidak sah / domain tidak boleh menerima emel dilangkau).";
            }

            return response()->json([
                'message' => $message,
            ], 422);
        }

        // Emel ujian: hantar terus tanpa baris gilir dan tanpa jeda.
        if ($recipientType === 'test') {
            $sentCount = 0;
            $failedCount = 0;
            $failedEmails = [];

            foreach ($recipients as $recipient) {
                try {
                    $subjectToSend = $subject . ' [Ujian ' . now()->format('h:i A') . ']';
                    Mail::to($recipient->email)->send(
                        new BroadcastEmail($subjectToSend, $body, $recipient->name ?? null)
                    );
                    $sentCount++;
                } catch (\Throwable $e) {
                    $failedCount++;
                    $failedEmails[] = $recipient->email;
                    Log::error("Gagal menghantar emel broadcast ujian ke {$recipient->email}: " . $e->getMessage());
                }
            }

            $status = $failedCount === 0 && $sentCount > 0
                ? 'completed'
                : ($sentCount > 0 ? 'partial' : 'failed');

            $broadcast = EmailBroadcast::create([
                'sender_email'     => 'saashouse.mail@gmail.com',
                'subject'          => $subject,
                'body'             => $body,
                'recipient_type'   => $recipientType,
                'total_recipients' => $recipients->count(),
                'sent_count'       => $sentCount,
                'failed_count'     => $failedCount,
                'status'           => $status,
                'notes'            => count($failedEmails) > 0 ? 'Gagal: ' . implode(', ', array_slice($failedEmails, 0, 10)) : null,
            ]);

            $message = $sentCount > 0
                ? "Emel ujian berjaya dihantar ke {$recipients->first()->email}."
                : 'Gagal menghantar emel ujian. Sila semak log pelayan.';

            return response()->json([
                'message'          => $message,
                'total_recipients' => $recipients->count(),
                'sent_count'       => $sentCount,
                'failed_count'     => $failedCount,
                'broadcast'        => $broadcast,
            ]);
        }

        // Siaran ramai: satu job queue untuk setiap penerima dengan jeda berperingkat.
        $delaySeconds = (int) $request->input(
            'delay_seconds',
            config('broadcast.delay_seconds', 10)
        );
        $delaySeconds = max(5, min(120, $delaySeconds));
        $jitterSeconds = max(0, (int) config('broadcast.jitter_seconds', 5));

        $broadcast = EmailBroadcast::create([
            'sender_email'     => 'saashouse.mail@gmail.com',
            'subject'          => $subject,
            'body'             => $body,
            'recipient_type'   => $recipientType,
            'total_recipients' => $recipients->count(),
            'sent_count'       => 0,
            'failed_count'     => 0,
            'status'           => 'queued',
            'notes'            => null,
        ]);

        $offset = 0;
        $queuedCount = 0;
        $dispatchErrors = [];

        foreach ($recipients->values() as $recipient) {
            // Setiap emel dihantar satu per satu: jeda asas + jitter rawak
            // supaya corak penghantaran tidak seragam seperti robot.
            $offset += $delaySeconds + ($jitterSeconds > 0 ? random_int(0, $jitterSeconds) : 0);

            try {
                SendBroadcastEmail::dispatch(
                    $broadcast->id,
                    $recipient->email,
                    $recipient->name ?? null,
                    $subject,
                    $body,
                    $recipient->id ?? null,
                )->delay($offset);
                $queuedCount++;
            } catch (\Throwable $e) {
                // Ralat di sini tidak semestinya bermakna emel tidak masuk baris gilir
                // (contohnya sambungan Redis terputus selepas job ditulis). Jangan tanda
                // siaran sebagai 'failed' kerana worker mungkin masih memprosesnya.
                $dispatchErrors[] = $e->getMessage();
                Log::error("Ralat semasa menjadualkan emel siaran ke {$recipient->email}: " . $e->getMessage());
            }
        }

        if (!empty($dispatchErrors)) {
            $broadcast->update([
                'notes' => 'Ralat semasa menjadualkan sebahagian emel: ' . implode('; ', array_slice(array_unique($dispatchErrors), 0, 3)),
            ]);
        }

        $count = $recipients->count();
        $estimatedMinutes = max(1, (int) ceil($count * ($delaySeconds + $jitterSeconds / 2) / 60));

        $message = "Emel dimasukkan ke dalam baris gilir untuk {$count} penerima. Setiap emel dihantar satu per satu dengan jeda {$delaySeconds}–" . ($delaySeconds + $jitterSeconds) . " saat (anggaran ~{$estimatedMinutes} minit). Pantau kemajuan di Sejarah Penghantaran.";

        if ($skippedRecipients > 0) {
            $message .= " {$skippedRecipients} alamat tidak sah / domain tidak boleh menerima emel telah dilangkau.";
        }

        if (!empty($dispatchErrors)) {
            $message .= ' Terdapat ralat semasa menjadualkan ' . count($dispatchErrors) . ' emel; semak Sejarah Penghantaran.';
        }

        return response()->json([
            'message'          => $message,
            'total_recipients' => $count,
            'estimated_minutes' => $estimatedMinutes,
            'delay_seconds'    => $delaySeconds,
            'broadcast'        => $broadcast,
        ]);
    }

    /**
     * Get broadcast history.
     */
    public function history(): JsonResponse
    {
        $history = EmailBroadcast::latest()->limit(30)->get();

        return response()->json($history);
    }
}
