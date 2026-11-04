<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendPasswordResetOtp extends Notification
{
    use Queueable;

    public function __construct(public string $otp) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $isArabic = app()->getLocale() === 'ar';

        if ($isArabic) {
            return (new MailMessage)
                ->subject('كود إعادة تعيين كلمة المرور • Minimalist Atelier')
                ->greeting("مرحباً {$notifiable->name}،")
                ->line('لقد تلقينا طلباً لإعادة تعيين كلمة المرور الخاصة بحسابك في أتيليه مينيماليست.')
                ->line('يرجى استخدام كود الأمان التالي المكون من 6 أرقام لتعيين كلمة مرور جديدة:')
                ->line("# {$this->otp}")
                ->line('هذا الرمز صالح لمدة 15 دقيقة فقط. إذا لم تكن أنت من طلب إعادة التعيين، يمكنك تجاهل هذه الرسالة بأمان وستظل بياناتك محمية.')
                ->salutation('مع أطيب التحيات، فريق أمن أتيليه مينيماليست');
        }

        return (new MailMessage)
            ->subject('Reset Your Password • Minimalist Atelier')
            ->greeting("Hello {$notifiable->name},")
            ->line('We received a request to reset your password for your Minimalist Atelier account.')
            ->line('Please use the following 6-digit verification code to choose a new password:')
            ->line("# {$this->otp}")
            ->line('This code expires in 15 minutes. If you did not request this, you can safely ignore this email.')
            ->salutation('Warm regards, The Minimalist Atelier Security Team');
    }
}
