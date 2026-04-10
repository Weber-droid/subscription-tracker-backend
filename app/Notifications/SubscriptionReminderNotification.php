<?php

namespace App\Notifications;

use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Subscription $subscription
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        /** @var Carbon $nextBillingDate */
        $nextBillingDate = $this->subscription->next_billing_date;

        return (new MailMessage)
            ->subject('Upcoming Subscription Charge: '.$this->subscription->name)
            ->line('Your subscription for '.$this->subscription->name.' will be charged soon.')
            ->line('Amount: '.$this->subscription->currency.' '.$this->subscription->cost)
            ->line('Next Billing Date: '.$nextBillingDate->toDateString())
            ->action('View Subscriptions', url('/subscriptions'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        /** @var Carbon $nextBillingDate */
        $nextBillingDate = $this->subscription->next_billing_date;

        return [
            'subscription_id' => $this->subscription->id,
            'name' => $this->subscription->name,
            'cost' => $this->subscription->cost,
            'next_billing_date' => $nextBillingDate->toDateString(),
        ];
    }
}
