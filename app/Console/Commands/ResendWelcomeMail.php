<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\AccountCreatedNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class ResendWelcomeMail extends Command
{
    protected $signature   = 'mail:resend-welcome {email : The user\'s email address}';
    protected $description = 'Resend the welcome / account-created email to an existing user';

    public function handle(): int
    {
        $email = $this->argument('email');
        $user  = User::where('email', $email)->first();

        if (!$user) {
            $this->error("No user found with email: {$email}");
            return Command::FAILURE;
        }

        $this->info("Resending welcome email to: {$user->name} <{$user->email}> ...");

        try {
            $appName  = config('app.name', 'GyanKosh Library');
            $loginUrl = url('/login');

            // Send directly (synchronous) — no queue — so it goes out immediately.
            Mail::raw(
                "Hello {$user->name},\n\n" .
                "Welcome to {$appName}!\n\n" .
                "Your account has been created by an administrator.\n\n" .
                "Login Credentials:\n" .
                "  Email:    {$user->email}\n" .
                "  Password: (as set by the administrator — please ask if forgotten)\n\n" .
                "Login here: {$loginUrl}\n\n" .
                "Please change your password after your first login for security.\n\n" .
                "Best regards,\n{$appName} Administration",
                function ($message) use ($user, $appName) {
                    $message->to($user->email, $user->name)
                            ->subject("Your {$appName} Account Has Been Created");
                }
            );

            $this->info("SUCCESS: Welcome email sent to {$user->email}");
            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('FAILED: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
