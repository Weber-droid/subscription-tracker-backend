<?php

namespace Tests\Unit\Services;

use App\Models\Subscription;
use App\Models\User;
use App\Services\SubscriptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionServiceTest extends TestCase
{
    use RefreshDatabase;

    protected SubscriptionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new SubscriptionService;
    }

    public function test_it_calculates_monthly_total_correctly()
    {
        $user = User::factory()->create();

        Subscription::factory()->create([
            'user_id' => $user->id,
            'cost' => 10.00,
            'billing_cycle' => 'monthly',
            'status' => 'active',
        ]);

        Subscription::factory()->create([
            'user_id' => $user->id,
            'cost' => 120.00,
            'billing_cycle' => 'yearly',
            'status' => 'active',
        ]);

        $subscriptions = $user->subscriptions()->active()->get();
        $total = $this->service->calculateMonthlyTotal($subscriptions);

        // 10 + (120 / 12) = 20
        $this->assertEquals(20.00, $total);
    }

    public function test_it_calculates_yearly_total_correctly()
    {
        $user = User::factory()->create();

        Subscription::factory()->create([
            'user_id' => $user->id,
            'cost' => 10.00,
            'billing_cycle' => 'monthly',
            'status' => 'active',
        ]);

        Subscription::factory()->create([
            'user_id' => $user->id,
            'cost' => 120.00,
            'billing_cycle' => 'yearly',
            'status' => 'active',
        ]);

        $subscriptions = $user->subscriptions()->active()->get();
        $total = $this->service->calculateYearlyTotal($subscriptions);

        // (10 * 12) + 120 = 240
        $this->assertEquals(240.00, $total);
    }

    public function test_it_advances_monthly_billing_date()
    {
        $subscription = Subscription::factory()->make([
            'billing_cycle' => 'monthly',
            'next_billing_date' => '2026-01-31',
        ]);

        $nextDate = $this->service->advanceBillingDate($subscription);

        $this->assertEquals('2026-02-28', $nextDate->toDateString());
    }

    public function test_it_advances_yearly_billing_date()
    {
        $subscription = Subscription::factory()->make([
            'billing_cycle' => 'yearly',
            'next_billing_date' => '2026-01-01',
        ]);

        $nextDate = $this->service->advanceBillingDate($subscription);

        $this->assertEquals('2027-01-01', $nextDate->toDateString());
    }
}
