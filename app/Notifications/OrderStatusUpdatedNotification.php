<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusUpdatedNotification extends Notification
{
    use Queueable;

    public function __construct(public Order $order, public string $previousStatus) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $status = $this->order->status;

        $message = match ($status) {
            Order::STATUS_CONFIRMED => 'Your atelier order has been verified and sent to our master tailors for packing.',
            Order::STATUS_SHIPPED => 'Your parcel has been dispatched and is currently in transit with our luxury courier.',
            Order::STATUS_DELIVERED => 'Your order has been safely delivered to your address. We hope you adore your garments.',
            Order::STATUS_CANCELLED => 'Your order has been cancelled. Any processed payment will be refunded according to your bank terms.',
            default => "The status of your order has updated to {$status}.",
        };

        return (new MailMessage)
            ->subject("Update on Order {$this->order->order_number}: {$status}")
            ->greeting("Hello {$this->order->address?->recipient_name},")
            ->line($message)
            ->line("**Order Number:** {$this->order->order_number}")
            ->line('**Total:** $'.number_format($this->order->total, 2))
            ->salutation('Warm regards, The Atelier Team');
    }
}
