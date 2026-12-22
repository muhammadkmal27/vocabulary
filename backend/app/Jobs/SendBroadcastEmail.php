<?php

namespace App\Jobs;

use App\Mail\BroadcastEmail;
use App\Models\EmailBroadcast;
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
    ) {}

    public function handle(): void
    {
        $broadcast = EmailBroadcast::find($this->broadcastId);

        Mail::to($this->recipientEmail)->send(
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

        $broadcast = EmailBroadcast::find($this->broadcastId);
        if (! $broadcast) {
            return;
        }

        $broadcast->increment('failed_count');
        $broadcast->refresh();

        $broadcast->notes = $this->appendFailedEmail($broadcast->notes, $this->recipientEmail);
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
        }

        $broadcast->save();
    }

    protected function appendFailedEmail(?string $notes, string $email): string
    {
        $existing = array_values(array_filter(
            array_map('trim', explode(',', (string) $notes)),
            fn ($value) => $value !== '' && $value !== '...'
        ));

        if (! in_array($email, $existing, true)) {
            $existing[] = $email;
        }

        $list = implode(', ', array_slice($existing, 0, 10));

        return count($existing) > 10 ? $list . ', ...' : $list;
    }
}
