<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestMail extends Command
{
    protected $signature   = 'mail:test {email : Recipient email address}';
    protected $description = 'Send a test welcome email synchronously to debug SMTP';

    public function handle(): int
    {
        $email   = $this->argument('email');
        $appName = config('app.name', 'GyanKosh Library');

        $this->info("Sending test email to: {$email} ...");

        try {
            Mail::raw(
                "Hello,\n\nThis is a test email from {$appName}.\n\nYour login email: {$email}\nYour temporary password: TestPassword123\n\nPlease login at: " . url('/login') . "\n\nBest regards,\n{$appName} Administration",
                function ($message) use ($email, $appName) {
                    $message->to($email)
                            ->subject("Your {$appName} Account Has Been Created [TEST]");
                }
            );

            $this->info('SUCCESS: Email sent! Check inbox and spam folder.');
            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('FAILED: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
