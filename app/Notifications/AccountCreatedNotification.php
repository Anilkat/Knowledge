<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * Number of seconds to wait before retrying after failure.
     */
    public int $backoff = 60;

    /**
     * The plain-text password set by the admin (shown once in the welcome email).
     */
    public string $plainPassword;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $plainPassword)
    {
        $this->plainPassword = $plainPassword;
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
        $appName  = config('app.name', 'GyanKosh Library');
        $loginUrl = url('/login');

        return (new MailMessage)
            ->subject("Your {$appName} Account Has Been Created")
            ->greeting("Hello {$notifiable->name},")
            ->line("Welcome to **{$appName}**! An administrator has created an account for you.")
            ->line("Here are your login credentials:")
            ->line("**Email:** {$notifiable->email}")
            ->line("**Password:** {$this->plainPassword}")
            ->action('Login to Your Account', $loginUrl)
            ->line("For your security, please change your password immediately after your first login.")
            ->line("If you did not expect this account or believe it was created in error, please contact the library administration immediately.")
            ->salutation("Best regards,\n{$appName} Administration");
    }
}
