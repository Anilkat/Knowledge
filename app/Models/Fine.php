<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    protected $fillable = ['borrowing_id', 'user_id', 'fine_amount', 'paid_status', 'paid_date', 'payment_method'];

    public function getFineAmountAttribute($value)
    {
        return abs((float) $value);
    }

    public function setFineAmountAttribute($value)
    {
        $this->attributes['fine_amount'] = abs((float) $value);
    }

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Recalculate all unpaid fines for all students and staff automatically based on due date.
     */
    public static function recalculateAllFines(): int
    {
        $finePerDay = (float) (Setting::get('fine_per_day') ?? Setting::get('fine_rate') ?? 5.0);
        $graceDays = (int) (Setting::get('grace_period_days') ?? 0);
        $maxFine = (float) (Setting::get('max_fine_amount') ?? 500.0);

        // Keep 'fine_rate' setting in sync with 'fine_per_day'
        try {
            Setting::set('fine_rate', $finePerDay, 'numeric', 'fines');
        } catch (\Throwable $e) {}

        $updatedCount = 0;

        // 1. Recalculate existing unpaid fines in the fines table
        $unpaidFines = static::where('paid_status', 'unpaid')
            ->with(['borrowing.returnTransaction'])
            ->get();

        foreach ($unpaidFines as $fine) {
            $borrowing = $fine->borrowing;
            if (!$borrowing || !$borrowing->due_date) {
                continue;
            }

            $dueDate = \Carbon\Carbon::parse($borrowing->due_date)->startOfDay();
            $calcDate = $borrowing->returnTransaction?->return_date
                ? \Carbon\Carbon::parse($borrowing->returnTransaction->return_date)->startOfDay()
                : \Carbon\Carbon::today();

            if ($calcDate->gt($dueDate)) {
                $daysOverdue = (int) $dueDate->diffInDays($calcDate);
                $billableDays = max(0, $daysOverdue - $graceDays);
                $calculatedFine = min($maxFine, $billableDays * $finePerDay);
            } else {
                $calculatedFine = 0.00;
            }

            $fine->update(['fine_amount' => $calculatedFine]);

            if ($borrowing->returnTransaction) {
                $borrowing->returnTransaction->update(['fine_amount' => $calculatedFine]);
            }

            $updatedCount++;
        }

        // 2. Ensure all active overdue borrowings for students & staff have up-to-date unpaid fines
        $overdueBorrowings = Borrowing::where('status', 'overdue')
            ->orWhere(function ($q) {
                $q->whereNotIn('status', ['returned'])
                  ->whereDate('due_date', '<', \Carbon\Carbon::today());
            })
            ->with(['user', 'returnTransaction'])
            ->get();

        foreach ($overdueBorrowings as $borrowing) {
            if (!$borrowing->due_date) {
                continue;
            }

            $dueDate = \Carbon\Carbon::parse($borrowing->due_date)->startOfDay();
            $today = \Carbon\Carbon::today();

            if ($today->gt($dueDate)) {
                $daysOverdue = (int) $dueDate->diffInDays($today);
                $billableDays = max(0, $daysOverdue - $graceDays);
                $calculatedFine = min($maxFine, $billableDays * $finePerDay);
            } else {
                $calculatedFine = 0.00;
            }

            if ($calculatedFine > 0) {
                static::updateOrCreate(
                    ['borrowing_id' => $borrowing->id],
                    [
                        'user_id' => $borrowing->user_id,
                        'fine_amount' => $calculatedFine,
                        'paid_status' => 'unpaid',
                    ]
                );
                $updatedCount++;
            }
        }

        return $updatedCount;
    }
}
