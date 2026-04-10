<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubscriptionResource;
use App\Services\SubscriptionService;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __construct(
        protected SubscriptionService $subscriptionService
    ) {}

    public function __invoke(): JsonResponse
    {
        $stats = $this->subscriptionService->getDashboardStats(auth()->user());

        return response()->json([
            'data' => [
                'total_monthly_spend' => round($stats['total_monthly_spend'], 2),
                'total_yearly_spend' => round($stats['total_yearly_spend'], 2),
                'active_subscriptions_count' => $stats['active_subscriptions_count'],
                'upcoming_payments' => SubscriptionResource::collection($stats['upcoming_payments']),
            ],
        ]);
    }
}
