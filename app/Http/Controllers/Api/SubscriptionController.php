<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubscriptionRequest;
use App\Http\Requests\UpdateSubscriptionRequest;
use App\Http\Resources\SubscriptionResource;
use App\Models\Subscription;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class SubscriptionController extends Controller
{
    use AuthorizesRequests;

    public function index(): AnonymousResourceCollection
    {
        $subscriptions = auth()->user()->subscriptions()->with('category')->paginate();

        return SubscriptionResource::collection($subscriptions);
    }

    public function store(StoreSubscriptionRequest $request): SubscriptionResource
    {
        $subscription = auth()->user()->subscriptions()->create($request->validated());

        return new SubscriptionResource($subscription->load('category'));
    }

    public function show(Subscription $subscription): SubscriptionResource
    {
        $this->authorize('view', $subscription);

        return new SubscriptionResource($subscription->load('category'));
    }

    public function update(UpdateSubscriptionRequest $request, Subscription $subscription): SubscriptionResource
    {
        $this->authorize('update', $subscription);
        $subscription->update($request->validated());

        return new SubscriptionResource($subscription->load('category'));
    }

    public function destroy(Subscription $subscription): Response
    {
        $this->authorize('delete', $subscription);
        $subscription->delete();

        return response()->noContent();
    }
}
