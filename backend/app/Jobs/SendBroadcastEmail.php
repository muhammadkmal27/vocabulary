<?php

namespace App\Jobs;

use App\Mail\BroadcastEmail;
use App\Models\EmailBroadcast;
use App\Models\User;
use App\Services\EmailAddressVerifier;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendBroadcastEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(
        public string $broadcastId,
        public string $recipientEmail,
        public ?string $recipientName,
        public string $emailSubject,
        public string $emailBody,
        public ?string $recipientUserId = null,
    ) {}

    public function handle(): void
    {
        $broadcast = EmailBroadcast::find($this->broadcastId);

        $verifier = app(EmailAddressVerifier::class);
        $email = $verifier->normalize($this->recipientEmail);

        // Pastikan pengguna masih wujud dalam pangkalan data sebelum hantar.
        // Jangan cuba hantar kepada alamat yang tiada pengguna sah - bounce
        // menyebabkan Gmail menganggap kita bot dan melabel emel sebagai spam.
        if ($email === null || ! $verifier->isDeliverable($email) || ! $this->userStillExists($email)) {
            Log::warning("Emel siaran dilangkau kerana pengguna tidak wujud / emel tidak sah: {$this->recipientEmail}");

            $this->recordFailure(
                $broadcast,
                $this->recipientEmail,
                'Pengguna tidak wujud / emel tidak sah'
            );

            return;
        }

        Mail::to($email)->send(
            new BroadcastEmail($this->emailSubject, $this->emailBody, $this->recipientName)
        );

        if ($broadcast) {
            $broadcast->increment('sent_count');
            $this->refreshStatus($broadcast->fresh());
        }
    }

    public function failed(?\Throwable $e): void
    {
        Log::error("Gagal menghantar emel broadcast ke {$this->recipientEmail}: " . ($e?->getMessage() ?? 'unknown error'));

        $this->recordFailure(EmailBroadcast::find($this->broadcastId), $this->recipientEmail, $e?->getMessage());
    }

    protected function userStillExists(string $email): bool
    {
        $query = User::query()->whereRaw('LOWER(email) = ?', [$email]);

        if ($this->recipientUserId) {
            $query->whereKey($this->recipientUserId);
        }

        return $query->exists();
    }

    protected function recordFailure(?EmailBroadcast $broadcast, string $email, ?string $reason = null): void
    {
        if (! $broadcast) {
            return;
        }

        $broadcast->increment('failed_count');
        $broadcast->refresh();

        $entry = $email;
        if ($reason) {
            $entry .= ' (' . \Illuminate\Support\Str::limit($reason, 80) . ')';
        }

        $broadcast->notes = $this->appendFailedEmail($broadcast->notes, $entry);
        $broadcast->save();

        $this->refreshStatus($broadcast);
    }

    protected function refreshStatus(?EmailBroadcast $broadcast): void
    {
        if (! $broadcast) {
            return;
        }

        $done = $broadcast->sent_count + $broadcast->failed_count;

        if ($broadcast->total_recipients > 0 && $done >= $broadcast->total_recipients) {
            $broadcast->status = $broadcast->failed_count === 0
                ? 'completed'
                : ($broadcast->sent_count > 0 ? 'partial' : 'failed');
        } elseif ($done > 0) {
            $broadcast->status = 'processing';
        } else {
            $broadcast->status = 'queued';
        }

        $broadcast->save();
    }

    protected function appendFailedEmail(?string $notes, string $entry): string
    {
        $existing = array_values(array_filter(
            array_map('trim', explode(',', (string) $notes)),
            fn ($value) => $value !== '' && $value !== '...'
        ));

        if (! in_array($entry, $existing, true)) {
            $existing[] = $entry;
        }

        $list = implode(', ', array_slice($existing, 0, 10));

        return count($existing) > 10 ? $list . ', ...' : $list;
    }
}
