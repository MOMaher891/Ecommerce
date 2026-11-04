<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendEmailVerificationOtp extends Notification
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
                ->subject('كود تفعيل حسابك • Minimalist Atelier')
                ->greeting("مرحباً {$notifiable->name}،")
                ->line('شكراً لانضمامك إلى أتيليه مينيماليست للأزياء الراقية.')
                ->line('يرجى استخدام رمز التحقق السري لتفعيل حسابك ومتابعة التسوق وإتمام طلباتك:')
                ->line("# {$this->otp}")
                ->line('الرمز صالح للاستخدام لمدة 15 دقيقة فقط. إذا لم تكن قد أنشأت هذا الحساب، يرجى تجاهل هذه الرسالة بأمان.')
                ->salutation('مع فائق التقدير، فريق عمل أتيليه مينيماليست');
        }

        return (new MailMessage)
            ->subject('Verify Your Account • Minimalist Atelier')
            ->greeting("Hello {$notifiable->name},")
            ->line('Thank you for registering with Minimalist Atelier.')
            ->line('Please use your 6-digit verification code below to activate your account and complete your purchases:')
            ->line("# {$this->otp}")
            ->line('This code expires in 15 minutes. If you did not create this account, no further action is required.')
            ->salutation('Warm regards, The Minimalist Atelier Team');
    }
}
