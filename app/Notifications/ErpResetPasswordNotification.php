<?php

namespace App\Notifications;

use App\Services\MailConfigService;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ErpResetPasswordNotification extends Notification
{
    public function __construct(public string $token)
    {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $email = method_exists($notifiable, 'getEmailForPasswordReset')
            ? (string) $notifiable->getEmailForPasswordReset()
            : (string) ($notifiable->email ?? '');

        $resetUrl = MailConfigService::resolveResetUrl($this->token, $email);
        $expireMinutes = (int) config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);
        $userName = (string) ($notifiable->name ?? 'User');

        return (new MailMessage)
            ->subject('Al-Madina Enterprises | ERP — Password Reset Request')
            ->view('emails.password-reset', [
                'userName' => $userName,
                'userEmail' => $email,
                'resetUrl' => $resetUrl,
                'expireMinutes' => $expireMinutes,
            ]);
    }
}
