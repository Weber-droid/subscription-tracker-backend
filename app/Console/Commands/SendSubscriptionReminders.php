<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Models\User;
use App\Notifications\SubscriptionReminderNotification;
use Illuminate\Console\Command;

class SendSubscriptionReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminders 3 days before next subscription charge';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $targetDate = now()->addDays(3)->toDateString();

        $subscriptions = Subscription::query()
            ->active()
            ->whereDate('next_billing_date', $targetDate)
            ->where(function ($query) {
                $query->whereNull('notified_at')
                    ->orWhereDate('notified_at', '<', now()->toDateString());
            })
            ->with('user')
            ->get();

        $this->info("Found {$subscriptions->count()} subscriptions for reminders.");

        foreach ($subscriptions as $subscription) {
            /** @var User $user */
            $user = $subscription->user;
            $user->notify(new SubscriptionReminderNotification($subscription));

            $subscription->update([
                'notified_at' => now()->toDateString(),
            ]);
        }

        $this->info('Reminders sent successfully.');
    }
}
