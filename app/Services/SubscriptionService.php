<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class SubscriptionService
{
    /**
     * Get the dashboard stats for a user.
     */
    public function getDashboardStats(User $user): array
    {
        $activeSubscriptions = $user->subscriptions()->active()->get();

        return [
            'total_monthly_spend' => $this->calculateMonthlyTotal($activeSubscriptions),
            'total_yearly_spend' => $this->calculateYearlyTotal($activeSubscriptions),
            'active_subscriptions_count' => $activeSubscriptions->count(),
            'upcoming_payments' => $this->getUpcomingPayments($user, 7),
        ];
    }

    /**
     * Calculate total monthly spend (normalizing yearly costs).
     */
    public function calculateMonthlyTotal(Collection $subscriptions): float
    {
        return $subscriptions->sum(function (Subscription $subscription) {
            if ($subscription->billing_cycle === 'yearly') {
                return (float) $subscription->cost / 12;
            }

            return (float) $subscription->cost;
        });
    }

    /**
     * Calculate total yearly spend (normalizing monthly costs).
     */
    public function calculateYearlyTotal(Collection $subscriptions): float
    {
        return $subscriptions->sum(function (Subscription $subscription) {
            if ($subscription->billing_cycle === 'monthly') {
                return (float) $subscription->cost * 12;
            }

            return (float) $subscription->cost;
        });
    }

    /**
     * Get upcoming payments for the next $days.
     */
    public function getUpcomingPayments(User $user, int $days = 7): Collection
    {
        return $user->subscriptions()
            ->active()
            ->whereBetween('next_billing_date', [
                now()->toDateString(),
                now()->addDays($days)->toDateString(),
            ])
            ->orderBy('next_billing_date')
            ->get();
    }

    /**
     * Advance the billing date based on the cycle.
     */
    public function advanceBillingDate(Subscription $subscription): Carbon
    {
        $currentDate = Carbon::parse($subscription->next_billing_date);

        if ($subscription->billing_cycle === 'monthly') {
            return $currentDate->addMonthNoOverflow();
        }

        return $currentDate->addYear();
    }
}
