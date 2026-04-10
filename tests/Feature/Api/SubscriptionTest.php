<?php

namespace Tests\Feature\Api;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_list_their_subscriptions()
    {
        $user = User::factory()->create();
        Subscription::factory()->count(3)->create(['user_id' => $user->id]);

        $otherUser = User::factory()->create();
        Subscription::factory()->create(['user_id' => $otherUser->id]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/subscriptions');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data');
    }

    public function test_user_can_create_subscription()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $data = [
            'name' => 'Netflix',
            'cost' => 15.99,
            'billing_cycle' => 'monthly',
            'next_billing_date' => now()->addDays(5)->toDateString(),
        ];

        $response = $this->postJson('/api/subscriptions', $data);

        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Netflix');

        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $user->id,
            'name' => 'Netflix',
        ]);
    }

    public function test_user_can_view_dashboard_stats()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        Subscription::factory()->create([
            'user_id' => $user->id,
            'cost' => 10.00,
            'billing_cycle' => 'monthly',
            'status' => 'active',
            'next_billing_date' => now()->addDays(2)->toDateString(),
        ]);

        $response = $this->getJson('/api/dashboard');

        $response->assertStatus(200)
            ->assertJsonPath('data.total_monthly_spend', 10)
            ->assertJsonPath('data.active_subscriptions_count', 1);
    }
}
