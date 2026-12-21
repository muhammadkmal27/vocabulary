<?php

namespace Tests\Feature;

use App\Models\PageView;
use App\Models\QuizSession;
use App\Models\SignupAttribution;
use App\Models\SiteVisitor;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::parse('2026-12-21 15:00:00'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function createUserAt(string $createdAt, array $attributes = []): User
    {
        $user = User::factory()->create($attributes);
        $user->created_at = Carbon::parse($createdAt);
        $user->save();

        return $user;
    }

    private function createSubscription(User $user, SubscriptionPlan $plan, array $attributes = []): Subscription
    {
        $subscription = new Subscription(array_merge([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'stripe_subscription_id' => 'sub_' . Str::random(12),
            'stripe_status' => 'active',
            'auto_renew' => true,
            'payment_gateway' => 'stripe',
        ], $attributes));
        $subscription->save();

        return $subscription;
    }

    public function test_visitor_ping_records_first_page_and_page_view_history(): void
    {
        $this->postJson('/api/track/ping', ['visitor_id' => 'v_history_1', 'path' => '/special'])
            ->assertOk();
        $this->postJson('/api/track/ping', ['visitor_id' => 'v_history_1', 'path' => '/special'])
            ->assertOk();
        $this->postJson('/api/track/ping', ['visitor_id' => 'v_history_1', 'path' => '/pricing'])
            ->assertOk();
        $this->postJson('/api/track/ping', ['visitor_id' => 'v_history_1', 'path' => '/register'])
            ->assertOk();

        $this->assertDatabaseHas('site_visitors', [
            'visitor_id' => 'v_history_1',
            'first_page' => '/special',
            'last_page' => '/register',
        ]);

        $this->assertSame(3, PageView::where('visitor_id', 'v_history_1')->count());
    }

    public function test_registration_records_signup_attribution_first_and_last_page(): void
    {
        $this->postJson('/api/track/ping', ['visitor_id' => 'v_signup_1', 'path' => '/special/abc123'])
            ->assertOk();
        $this->postJson('/api/track/ping', ['visitor_id' => 'v_signup_1', 'path' => '/pricing'])
            ->assertOk();
        $this->postJson('/api/track/ping', ['visitor_id' => 'v_signup_1', 'path' => '/register'])
            ->assertOk();

        $response = $this->postJson('/api/register', [
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'visitor_id' => 'v_signup_1',
        ]);

        $response->assertStatus(201);

        $user = User::where('email', 'baru@example.com')->firstOrFail();
        $attribution = SignupAttribution::where('user_id', $user->id)->first();

        $this->assertNotNull($attribution);
        $this->assertSame('/special/abc123', $attribution->first_page);
        $this->assertSame('/pricing', $attribution->last_page);
        $this->assertSame('/register', $attribution->register_page);
        $this->assertSame('password', $attribution->method);
        $this->assertSame(3, $attribution->pages_viewed);

        $this->assertDatabaseHas('site_visitors', [
            'visitor_id' => 'v_signup_1',
            'user_id' => $user->id,
        ]);
    }

    public function test_overview_returns_user_analytics_metrics(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $plan = SubscriptionPlan::create([
            'name' => 'Bulanan',
            'slug' => 'bulanan-test',
            'price_myr' => 29.90,
            'is_active' => true,
        ]);

        $user1 = $this->createUserAt('2026-12-05 10:00:00');
        $user2 = $this->createUserAt('2026-11-10 10:00:00');
        $user3 = $this->createUserAt('2026-12-10 10:00:00');
        $user4 = $this->createUserAt('2026-11-20 10:00:00');

        // Aktiviti hari ini
        PageView::create(['visitor_id' => 'v1', 'user_id' => $user1->id, 'path' => '/', 'visited_at' => Carbon::parse('2026-12-21 09:00:00')]);
        PageView::create(['visitor_id' => 'v2', 'user_id' => $user2->id, 'path' => '/', 'visited_at' => Carbon::parse('2026-12-21 10:00:00')]);
        PageView::create(['visitor_id' => 'v3', 'user_id' => $user3->id, 'path' => '/', 'visited_at' => Carbon::parse('2026-12-21 11:00:00')]);
        // Admin tidak dikira
        PageView::create(['visitor_id' => 'v_admin', 'user_id' => $admin->id, 'path' => '/', 'visited_at' => Carbon::parse('2026-12-21 12:00:00')]);
        // Semalam
        PageView::create(['visitor_id' => 'v4', 'user_id' => $user4->id, 'path' => '/', 'visited_at' => Carbon::parse('2026-12-20 10:00:00')]);
        // Aktiviti bulan lepas & bulan sebelum (untuk retensi)
        PageView::create(['visitor_id' => 'v2', 'user_id' => $user2->id, 'path' => '/', 'visited_at' => Carbon::parse('2026-11-15 10:00:00')]);
        PageView::create(['visitor_id' => 'v2', 'user_id' => $user2->id, 'path' => '/', 'visited_at' => Carbon::parse('2026-10-15 10:00:00')]);

        // Langganan
        $activeSub1 = $this->createSubscription($user1, $plan, ['stripe_status' => 'active']);
        $activeSub1->created_at = Carbon::parse('2026-12-10 10:00:00');
        $activeSub1->save();

        $activeSub2 = $this->createSubscription($user2, $plan, ['stripe_status' => 'active']);
        $activeSub2->created_at = Carbon::parse('2026-11-10 10:00:00');
        $activeSub2->save();

        $churnedSub = $this->createSubscription($user4, $plan, [
            'stripe_status' => 'canceled',
            'auto_renew' => false,
            'canceled_at' => Carbon::parse('2026-12-05 10:00:00'),
        ]);
        $churnedSub->created_at = Carbon::parse('2026-11-20 10:00:00');
        $churnedSub->save();

        // Transaksi
        $tx1 = new Transaction([
            'user_id' => $user1->id,
            'stripe_invoice_id' => 'inv_1',
            'amount' => 50,
            'status' => 'paid',
            'paid_at' => Carbon::parse('2026-12-12 10:00:00'),
        ]);
        $tx1->save();

        $tx2 = new Transaction([
            'user_id' => $user2->id,
            'stripe_invoice_id' => 'inv_2',
            'amount' => 30,
            'status' => 'paid',
            'paid_at' => Carbon::parse('2026-11-12 10:00:00'),
        ]);
        $tx2->save();

        $response = $this->actingAs($admin)->getJson('/api/admin/analytics/overview');

        $response->assertOk()->assertJsonStructure([
            'dau' => ['value', 'previous', 'change_pct'],
            'wau' => ['value', 'previous', 'change_pct'],
            'mau' => ['value', 'previous', 'change_pct'],
            'returning_users' => ['value', 'previous', 'change_pct', 'retention_rate_pct'],
            'signups' => ['value', 'previous', 'change_pct'],
            'paying' => ['active_subscribers', 'new_subscribers', 'new_paying_customers'],
            'churn' => ['value', 'previous', 'change_pct', 'churn_rate_pct'],
            'revenue' => ['current', 'previous', 'change_pct'],
            'daily_active_trend',
            'monthly_trend',
        ]);

        $data = $response->json();

        $this->assertSame(3, $data['dau']['value']);
        $this->assertSame(1, $data['dau']['previous']);
        $this->assertEquals(200.0, $data['dau']['change_pct']);
        $this->assertSame(4, $data['wau']['value']);
        $this->assertSame(4, $data['mau']['value']);
        $this->assertSame(1, $data['returning_users']['value']);
        $this->assertSame(1, $data['returning_users']['previous']);
        $this->assertEquals(100.0, $data['returning_users']['retention_rate_pct']);
        $this->assertSame(2, $data['signups']['value']);
        $this->assertSame(2, $data['signups']['previous']);
        $this->assertSame(2, $data['paying']['active_subscribers']);
        $this->assertSame(1, $data['paying']['new_subscribers']['value']);
        $this->assertSame(2, $data['paying']['new_subscribers']['previous']);
        $this->assertSame(1, $data['paying']['new_paying_customers']['value']);
        $this->assertSame(1, $data['paying']['new_paying_customers']['previous']);
        $this->assertSame(1, $data['churn']['value']);
        $this->assertSame(0, $data['churn']['previous']);
        $this->assertEquals(50.0, $data['revenue']['current']);
        $this->assertEquals(30.0, $data['revenue']['previous']);
        $this->assertCount(30, $data['daily_active_trend']);
        $this->assertCount(12, $data['monthly_trend']);
        $this->assertSame('2026-12', $data['monthly_trend'][11]['month']);
    }

    public function test_features_aggregates_usage_by_feature_and_excludes_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();

        $today = Carbon::parse('2026-12-21 10:00:00');
        PageView::create(['visitor_id' => 'v1', 'user_id' => $user->id, 'path' => '/quiz/en/level-1', 'visited_at' => $today->copy()]);
        PageView::create(['visitor_id' => 'v1', 'user_id' => $user->id, 'path' => '/quiz/en/level-2', 'visited_at' => $today->copy()->addHour()]);
        PageView::create(['visitor_id' => 'v2', 'user_id' => null, 'path' => '/quiz', 'visited_at' => $today->copy()->addHours(2)]);
        PageView::create(['visitor_id' => 'v3', 'user_id' => null, 'path' => '/special/video-abc', 'visited_at' => Carbon::parse('2026-12-20 10:00:00')]);
        PageView::create(['visitor_id' => 'v_admin', 'user_id' => $admin->id, 'path' => '/pricing', 'visited_at' => $today->copy()]);
        PageView::create(['visitor_id' => 'v_guest_admin_page', 'user_id' => null, 'path' => '/admin/analytics', 'visited_at' => $today->copy()]);

        $response = $this->actingAs($admin)->getJson('/api/admin/analytics/features?days=30');

        $response->assertOk()->assertJsonStructure([
            'period_days',
            'features',
            'engagement' => ['quiz', 'video', 'coupons'],
        ]);

        $features = collect($response->json('features'))->keyBy('key');

        $this->assertArrayHasKey('/quiz', $features->all());
        $this->assertSame(3, $features['/quiz']['views']);
        $this->assertSame(2, $features['/quiz']['unique_visitors']);
        $this->assertSame(1, $features['/quiz']['unique_users']);
        $this->assertSame(1, $features['/quiz']['guest_visitors']);
        $this->assertSame(2, $features['/quiz']['trend_7d_current']);

        $this->assertSame(1, $features['/special']['views']);
        $this->assertArrayHasKey('/review', $features->all());
        $this->assertSame(0, $features['/review']['views']);
        $this->assertArrayNotHasKey('/admin', $features->all());
        $this->assertSame(0, $features['/pricing'] ? $features['/pricing']['views'] : 0);
    }

    public function test_attribution_returns_first_and_last_page_before_signup(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        // Pengguna 1: berminat pada /special/<id>, kemudian /pricing, kemudian daftar
        $this->postJson('/api/track/ping', ['visitor_id' => 'v_attr_a', 'path' => '/special/abc'])->assertOk();
        $this->postJson('/api/track/ping', ['visitor_id' => 'v_attr_a', 'path' => '/pricing'])->assertOk();
        $this->postJson('/api/track/ping', ['visitor_id' => 'v_attr_a', 'path' => '/register'])->assertOk();
        $this->postJson('/api/register', [
            'name' => 'Atribusi A',
            'email' => 'attra@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'visitor_id' => 'v_attr_a',
        ])->assertStatus(201);

        // Pengguna 2: mula pada /video
        $this->postJson('/api/track/ping', ['visitor_id' => 'v_attr_b', 'path' => '/video'])->assertOk();
        $this->postJson('/api/track/ping', ['visitor_id' => 'v_attr_b', 'path' => '/register'])->assertOk();
        $this->postJson('/api/register', [
            'name' => 'Atribusi B',
            'email' => 'attrb@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'visitor_id' => 'v_attr_b',
        ])->assertStatus(201);

        $response = $this->actingAs($admin)->getJson('/api/admin/analytics/attribution');

        $response->assertOk()->assertJsonStructure([
            'total_signups',
            'attributed_signups',
            'unattributed_signups',
            'first_page' => ['by_feature', 'by_page', 'total'],
            'last_page' => ['by_feature', 'by_page', 'total'],
            'recent',
        ]);

        $data = $response->json();
        $this->assertSame(2, $data['attributed_signups']);
        $this->assertSame(2, $data['first_page']['total']);
        $this->assertSame(2, $data['last_page']['total']);

        $firstByFeature = collect($data['first_page']['by_feature'])->keyBy('key');
        $lastByFeature = collect($data['last_page']['by_feature'])->keyBy('key');

        $this->assertSame(1, $firstByFeature['/special']['count']);
        $this->assertSame(1, $firstByFeature['/video']['count']);
        $this->assertSame(1, $lastByFeature['/pricing']['count']);
        $this->assertSame(1, $lastByFeature['/video']['count']);

        $recent = collect($data['recent'])->keyBy('email');
        $this->assertSame('/special/abc', $recent['attra@example.com']['first_page']);
        $this->assertSame('Video Khas', $recent['attra@example.com']['first_page_label']);
        $this->assertSame('/pricing', $recent['attra@example.com']['last_page']);
        $this->assertSame('Plan Harga', $recent['attra@example.com']['last_page_label']);
    }

    public function test_regular_user_cannot_access_analytics_endpoints(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->getJson('/api/admin/analytics/overview')->assertStatus(403);
        $this->actingAs($user)->getJson('/api/admin/analytics/features')->assertStatus(403);
        $this->actingAs($user)->getJson('/api/admin/analytics/attribution')->assertStatus(403);
    }
}
