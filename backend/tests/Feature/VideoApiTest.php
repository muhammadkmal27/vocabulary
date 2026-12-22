<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Language;
use App\Models\YoutubeVideo;
use App\Models\VideoSubtitle;
use App\Models\VideoExpression;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Language $language;
    private YoutubeVideo $freeVideo;
    private YoutubeVideo $premiumVideo;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $this->language = Language::firstOrCreate(['code' => 'en'], [
            'name' => 'English',
            'flag' => '🇬🇧',
            'is_active' => true,
        ]);

        $this->freeVideo = YoutubeVideo::create([
            'language_id' => $this->language->id,
            'title' => 'Free Video',
            'youtube_video_id' => 'free_id_123',
            'is_premium' => false,
            'is_free' => true,
            'is_active' => true,
            'order' => 1,
        ]);

        $this->premiumVideo = YoutubeVideo::create([
            'language_id' => $this->language->id,
            'title' => 'Premium Video',
            'youtube_video_id' => 'premium_id_123',
            'is_premium' => true,
            'is_free' => false,
            'is_active' => true,
            'order' => 2,
        ]);

        VideoSubtitle::create([
            'video_id' => $this->freeVideo->id,
            'start_time' => 1.00,
            'end_time' => 3.00,
            'target_text' => 'Hello',
            'source_text' => 'Halo',
            'order' => 1,
        ]);
    }

    public function test_authenticated_user_can_list_videos()
    {
        $response = $this->actingAs($this->user)
            ->getJson('/api/videos');

        $response->assertStatus(200)
            ->assertJsonCount(2)
            ->assertJsonFragment(['youtube_video_id' => 'free_id_123'])
            ->assertJsonFragment(['youtube_video_id' => 'premium_id_123']);
    }

    public function test_unsubscribed_user_can_access_free_video()
    {
        $response = $this->actingAs($this->user)
            ->getJson("/api/videos/{$this->freeVideo->id}");

        $response->assertStatus(200)
            ->assertJsonPath('title', 'Free Video')
            ->assertJsonFragment(['target_text' => 'Hello']);
    }

    public function test_unsubscribed_user_receives_freemium_access_for_video()
    {
        $response = $this->actingAs($this->user)
            ->getJson("/api/videos/{$this->premiumVideo->id}");

        $response->assertStatus(200)
            ->assertJsonPath('title', 'Premium Video')
            ->assertJsonPath('is_user_premium', false);
    }

    public function test_subscribed_user_receives_full_premium_access_for_video()
    {
        $plan = \App\Models\SubscriptionPlan::create([
            'name' => 'Monthly Plan',
            'slug' => 'monthly',
            'price_myr' => 29.00,
            'is_active' => true,
        ]);

        $this->user->subscriptions()->create([
            'plan_id' => $plan->id,
            'stripe_status' => 'active',
            'stripe_subscription_id' => 'sub_test_123',
            'stripe_price_id' => 'price_test_123',
            'payment_gateway' => 'stripe',
        ]);

        $response = $this->actingAs($this->user)
            ->getJson("/api/videos/{$this->premiumVideo->id}");

        $response->assertStatus(200)
            ->assertJsonPath('title', 'Premium Video')
            ->assertJsonPath('is_user_premium', true);
    }

    public function test_admin_user_can_create_video()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)
            ->postJson('/api/admin/videos', [
                'language_id' => $this->language->id,
                'title' => 'Admin Video',
                'youtube_video_id' => 'admin_id_123',
                'category' => 'Advanced',
                'is_premium' => true,
                'is_free' => false,
                'is_active' => true,
                'order' => 3,
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('title', 'Admin Video');
    }

    public function test_non_admin_user_cannot_create_video()
    {
        $response = $this->actingAs($this->user)
            ->postJson('/api/admin/videos', [
                'language_id' => $this->language->id,
                'title' => 'Fake Video',
                'youtube_video_id' => 'fake_id_123',
            ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_update_subtitles()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $sub = VideoSubtitle::create([
            'video_id' => $this->freeVideo->id,
            'start_time' => 1.00,
            'end_time' => 3.00,
            'target_text' => 'Hello',
            'source_text' => 'Halo',
            'order' => 1,
        ]);

        $response = $this->actingAs($admin)
            ->putJson("/api/admin/videos/{$this->freeVideo->id}/subtitles", [
                'subtitles' => [
                    [
                        'id' => $sub->id,
                        'target_text' => 'Hello World',
                        'source_text' => 'Halo Dunia',
                        'start_time' => 2.00,
                        'end_time' => 4.00,
                    ]
                ]
            ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('video_subtitles', [
            'id' => $sub->id,
            'target_text' => 'Hello World',
            'source_text' => 'Halo Dunia',
        ]);
    }

    public function test_video_show_includes_useful_expressions()
    {
        VideoExpression::create([
            'video_id' => $this->freeVideo->id,
            'category' => 'Phrasal Verb',
            'term' => 'start off',
            'meaning' => 'memulakan sesuatu',
            'example' => 'I want to start off by telling you about driving in Africa.',
            'example_translation' => 'Saya ingin memulakan ceramah ini dengan berkongsi tentang pengalaman memandu di Afrika.',
            'order' => 1,
        ]);

        $response = $this->actingAs($this->user)
            ->getJson("/api/videos/{$this->freeVideo->id}");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'expressions')
            ->assertJsonPath('expressions.0.term', 'start off')
            ->assertJsonPath('expressions.0.category', 'Phrasal Verb');
    }

    public function test_video_expression_seeder_populates_trial_special_video()
    {
        $special = YoutubeVideo::where('youtube_video_id', 'L6QE6Vp7Oa4')->firstOrFail();

        $this->seed(\Database\Seeders\VideoExpressionSeeder::class);

        $this->assertSame(34, VideoExpression::where('video_id', $special->id)->count());
        $this->assertDatabaseHas('video_expressions', [
            'video_id' => $special->id,
            'term' => 'start off',
            'category' => 'Phrasal Verb',
        ]);
    }

    public function test_video_expression_seeder_populates_regular_video()
    {
        $regular = YoutubeVideo::create([
            'language_id' => $this->language->id,
            'title' => 'How to Talk About Your Home in English',
            'youtube_video_id' => '030RzwpiK8U',
            'category' => 'Beginner',
            'is_premium' => false,
            'is_free' => true,
            'is_active' => true,
            'order' => 1,
        ]);

        $this->seed(\Database\Seeders\VideoExpressionSeeder::class);

        $this->assertGreaterThanOrEqual(10, VideoExpression::where('video_id', $regular->id)->count());
        $this->assertDatabaseHas('video_expressions', [
            'video_id' => $regular->id,
            'term' => 'fall over',
        ]);
    }
}
