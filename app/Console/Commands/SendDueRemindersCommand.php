<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SendDueRemindersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:due-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send automatic notifications to users who have borrowed books 3 days before their due date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $threeDaysFromNow = Carbon::today()->addDays(3)->toDateString();
        $today = Carbon::today()->toDateString();

        $dueBorrowings = Borrowing::with(['bookCopy.book', 'user'])
            ->where('status', 'issued')
            ->whereDate('due_date', '<=', $threeDaysFromNow)
            ->whereDate('due_date', '>=', $today)
            ->get();

        $sentCount = 0;

        foreach ($dueBorrowings as $borrowing) {
            if (!$borrowing->user_id || !$borrowing->bookCopy?->book) {
                continue;
            }

            $alreadySent = DB::table('notifications')
                ->where('notifiable_type', 'App\Models\User')
                ->where('notifiable_id', $borrowing->user_id)
                ->where('type', 'App\Notifications\BookDueReminderNotification')
                ->whereDate('created_at', $today)
                ->where('data', 'like', "%\"borrowing_id\":{$borrowing->id}%")
                ->exists();

            if (!$alreadySent) {
                $bookTitle = $borrowing->bookCopy->book->title;
                $dueDateFormatted = Carbon::parse($borrowing->due_date)->format('M d, Y');
                $daysRemaining = (int) Carbon::today()->diffInDays(Carbon::parse($borrowing->due_date), false);

                if ($daysRemaining == 3) {
                    $title = '⏰ Book Due in 3 Days Reminder';
                    $message = "Automatic Reminder: Your borrowed book '{$bookTitle}' is due in 3 days on {$dueDateFormatted}. Please return or renew it in time.";
                } elseif ($daysRemaining == 2) {
                    $title = '⏰ Book Due in 2 Days Reminder';
                    $message = "Automatic Reminder: Your borrowed book '{$bookTitle}' is due in 2 days on {$dueDateFormatted}. Please return or renew it in time.";
                } elseif ($daysRemaining == 1) {
                    $title = '⏰ Book Due Tomorrow Reminder';
                    $message = "Automatic Reminder: Your borrowed book '{$bookTitle}' is due tomorrow on {$dueDateFormatted}. Please return or renew it in time.";
                } else {
                    $title = '⏰ Book Due Today Reminder';
                    $message = "Urgent Reminder: Your borrowed book '{$bookTitle}' is due today ({$dueDateFormatted}). Please return or renew it today.";
                }

                $userPhone = $borrowing->user->phone ?? $borrowing->user->student->phone ?? $borrowing->user->faculty->phone ?? null;
                $whatsappLink = \App\Services\WhatsAppService::generateLink($userPhone, $message);
                $whatsappSent = \App\Services\WhatsAppService::send($userPhone, $message);

                DB::table('notifications')->insert([
                    'id' => (string) \Illuminate\Support\Str::uuid(),
                    'type' => 'App\Notifications\BookDueReminderNotification',
                    'notifiable_type' => 'App\Models\User',
                    'notifiable_id' => $borrowing->user_id,
                    'data' => json_encode([
                        'title' => $title,
                        'message' => $message,
                        'book_title' => $bookTitle,
                        'due_date' => $borrowing->due_date,
                        'borrowing_id' => $borrowing->id,
                        'days_remaining' => $daysRemaining,
                        'user_phone' => $userPhone,
                        'whatsapp_link' => $whatsappLink,
                        'whatsapp_sent' => $whatsappSent,
                        'created_at' => now()->toDateTimeString(),
                    ]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $sentCount++;
            }
        }

        $this->info("Successfully sent {$sentCount} due reminder notification(s) for books due within 3 days.");
        return Command::SUCCESS;
    }
}
