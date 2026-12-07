<?php

namespace App\Notifications;

use App\Models\GeneralSetting;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class QueuedResetPassword extends ResetPassword implements ShouldQueue
{
    use Queueable;

    public function __construct(#[\SensitiveParameter] string $token)
    {
        parent::__construct($token);
        $this->onQueue('high');
    }

    public function toMail($notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        $generalSetting = GeneralSetting::first();
        $siteTitle = $generalSetting?->site_title ?: 'Digital Edu Pay';

        return (new MailMessage)
            ->subject("Reset Password — {$siteTitle}")
            ->view('emails.reset-password', [
                'url' => $url,
                'user' => $notifiable,
                'generalSetting' => $generalSetting,
                'expireMinutes' => config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60),
            ]);
    }
}
