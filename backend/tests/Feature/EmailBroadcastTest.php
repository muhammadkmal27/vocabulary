<?php

namespace Tests\Feature;

use App\Jobs\SendBroadcastEmail;
use App\Mail\BroadcastEmail;
use App\Models\EmailBroadcast;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class EmailBroadcastTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function createBroadcast(array $attributes = []): EmailBroadcast
    {
        return EmailBroadcast::create(array_merge([
            'sender_email' => 'saashouse.mail@gmail.com',
            'subject' => 'Hebahan',
            'body' => 'Kandungan emel.',
            'recipient_type' => 'selected',
            'total_recipients' => 1,
            'sent_count' => 0,
            'failed_count' => 0,
            'status' => 'queued',
            'notes' => null,
        ], $attributes));
    }

    public function test_broadcast_queues_emails_with_staggered_delay(): void
    {
        Queue::fake();

        $admin = $this->createAdmin();
        User::factory()->count(3)->create();

        $response = $this->actingAs($admin)->postJson('/api/admin/emails/send', [
            'subject' => 'Ciri Baharu',
            'body' => 'Kandungan emel siaran ujian.',
            'recipient_type' => 'all',
            'delay_seconds' => 10,
        ]);

        $response->assertOk()
            ->assertJsonPath('total_recipients', 4);

        $broadcast = EmailBroadcast::first();
        $this->assertNotNull($broadcast);
        $this->assertSame('queued', $broadcast->status);
        $this->assertSame(4, $broadcast->total_recipients);
        $this->assertSame(0, $broadcast->sent_count);

        $pushed = Queue::pushed(SendBroadcastEmail::class);
        $this->assertCount(4, $pushed);

        $delays = $pushed
            ->map(fn (SendBroadcastEmail $job) => (int) $job->delay)
            ->sort()
            ->values()
            ->all();

        $this->assertGreaterThanOrEqual(10, $delays[0]);
        $this->assertGreaterThanOrEqual($delays[0] + 10, $delays[1]);
        $this->assertGreaterThanOrEqual($delays[1] + 10, $delays[2]);
        $this->assertGreaterThanOrEqual($delays[2] + 10, $delays[3]);
    }

    public function test_test_email_is_sent_immediately_without_queue(): void
    {
        Mail::fake();
        Queue::fake();

        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->postJson('/api/admin/emails/send', [
            'subject' => 'Emel Ujian',
            'body' => 'Kandungan emel ujian.',
            'recipient_type' => 'test',
            'test_email' => 'ujian@example.com',
            'delay_seconds' => 30,
        ]);

        $response->assertOk();

        Mail::assertSent(BroadcastEmail::class, fn (BroadcastEmail $mail) => $mail->hasTo('ujian@example.com'));
        Queue::assertNothingPushed();

        $broadcast = EmailBroadcast::first();
        $this->assertSame('completed', $broadcast->status);
        $this->assertSame(1, $broadcast->sent_count);
    }

    public function test_job_sends_email_and_updates_broadcast_progress(): void
    {
        Mail::fake();

        $broadcast = $this->createBroadcast([
            'total_recipients' => 2,
            'status' => 'queued',
        ]);

        (new SendBroadcastEmail(
            $broadcast->id,
            'pertama@example.com',
            'Pertama',
            'Hebahan',
            'Kandungan emel.'
        ))->handle();

        $broadcast->refresh();
        $this->assertSame(1, $broadcast->sent_count);
        $this->assertSame('processing', $broadcast->status);
        Mail::assertSent(BroadcastEmail::class, fn (BroadcastEmail $mail) => $mail->hasTo('pertama@example.com'));

        (new SendBroadcastEmail(
            $broadcast->id,
            'kedua@example.com',
            'Kedua',
            'Hebahan',
            'Kandungan emel.'
        ))->handle();

        $broadcast->refresh();
        $this->assertSame(2, $broadcast->sent_count);
        $this->assertSame('completed', $broadcast->status);
        Mail::assertSent(BroadcastEmail::class, 2);
    }

    public function test_job_failure_updates_failed_count_and_status(): void
    {
        $broadcast = $this->createBroadcast([
            'total_recipients' => 1,
            'status' => 'queued',
        ]);

        $job = new SendBroadcastEmail(
            $broadcast->id,
            'gagal@example.com',
            null,
            'Hebahan',
            'Kandungan emel.'
        );

        $job->failed(new \RuntimeException('SMTP gagal'));

        $broadcast->refresh();
        $this->assertSame(0, $broadcast->sent_count);
        $this->assertSame(1, $broadcast->failed_count);
        $this->assertSame('failed', $broadcast->status);
        $this->assertStringContainsString('gagal@example.com', (string) $broadcast->notes);
    }

    public function test_broadcast_email_renders_image_url_paragraph_as_image(): void
    {
        $body = "Teks pengenalan.\n\nhttps://bijakenglish.imat.my/images/email/kosa-kata-panel.png\n\nTeks penutup.";

        $html = (new BroadcastEmail('Ciri Baharu', $body, 'Penerima'))->render();

        $this->assertStringContainsString(
            '<img src="https://bijakenglish.imat.my/images/email/kosa-kata-panel.png"',
            $html
        );
        $this->assertStringNotContainsString(
            '<a href="https://bijakenglish.imat.my/images/email/kosa-kata-panel.png"',
            $html
        );
        $this->assertStringContainsString('Teks pengenalan.', $html);
    }
}
