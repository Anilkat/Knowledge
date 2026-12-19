<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    /**
     * The password reset token.
     *
     * @var string
     */
    public string $token;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $token)
    {
        $this->token = $token;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Build the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $email = $notifiable->getEmailForPasswordReset();
        $resetUrl = url("/password/reset/{$this->token}?email=" . urlencode($email));

        $appName = config('app.name', 'GyanKosh Smart Knowledge Management');
        $expireMinutes = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);

        return (new MailMessage)
            ->subject("Password Reset Request — {$appName}")
            ->greeting("Hello {$notifiable->name},")
            ->line("You are receiving this email because a password reset request was initiated for your registered {$appName} account ({$email}).")
            ->action('Reset Password Now', $resetUrl)
            ->line("This password reset link will expire in {$expireMinutes} minutes for security.")
            ->line('If you did not request a password reset, no further action is required and your account credentials remain unchanged.')
            ->salutation("Best regards,\n{$appName} Administration");
    }
}
