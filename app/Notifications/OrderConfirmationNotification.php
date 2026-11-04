<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderConfirmationNotification extends Notification
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject("Order Confirmed {$this->order->order_number} - Minimalist Atelier")
            ->greeting("Thank you, {$this->order->address?->recipient_name}!")
            ->line("Your order **{$this->order->order_number}** has been received and is being prepared with utmost care.")
            ->line('**Shipping to:** '.($this->order->address?->formatted_address ?? 'Your saved address'))
            ->line('**Payment Method:** '.$this->order->payment_method)
            ->line('**Total:** $'.number_format($this->order->total, 2));

        foreach ($this->order->items as $item) {
            $details = '';
            if (is_array($item->variant_details)) {
                $details = ' ('.($item->variant_details['size'] ?? '').' / '.($item->variant_details['color_name'] ?? '').')';
            }
            $mail->line("• {$item->product_name}{$details} x{$item->quantity} - \$".number_format($item->total, 2));
        }

        return $mail->salutation('Warm regards, The Atelier Team');
    }
}
