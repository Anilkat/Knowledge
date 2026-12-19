<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    protected $fillable = [
        'book_copy_id', 'user_id', 'issued_by', 'issue_date', 'due_date', 'status',
        'renewal_count', 'renewal_status', 'renewal_requested_at', 'renewal_reviewed_at',
        'renewal_reviewed_by', 'renewal_note'
    ];

    protected $casts = [
        'issue_date'           => 'date:Y-m-d',
        'due_date'             => 'date:Y-m-d',
        'renewal_count'        => 'integer',
        'renewal_requested_at' => 'datetime',
        'renewal_reviewed_at'  => 'datetime',
    ];

    public function canBeRenewed(int $maxRenewals = 1): bool
    {
        return $this->status === 'issued' && ((int) ($this->renewal_count ?? 0)) < $maxRenewals;
    }

    public function canRequestRenewal(int $maxRenewals = 1): bool
    {
        return $this->status === 'issued' 
            && ((int) ($this->renewal_count ?? 0)) < $maxRenewals 
            && $this->renewal_status !== 'pending';
    }

    public function isRenewalPending(): bool
    {
        return $this->renewal_status === 'pending';
    }

    public function isRenewalApproved(): bool
    {
        return $this->renewal_status === 'approved';
    }

    public function isRenewalRejected(): bool
    {
        return $this->renewal_status === 'rejected';
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'renewal_reviewed_by');
    }

    public function bookCopy()
    {
        return $this->belongsTo(BookCopy::class);
    }

    public function book()
    {
        // Borrowing has no direct book_id; reach the Book through its BookCopy.
        // (book_copies.id = borrowings.book_copy_id, books.id = book_copies.book_id)
        return $this->hasOneThrough(Book::class, BookCopy::class, 'id', 'id', 'book_copy_id', 'book_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function librarian()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function returnTransaction()
    {
        return $this->hasOne(BookReturn::class, 'borrowing_id');
    }

    public function fine()
    {
        return $this->hasOne(Fine::class);
    }

    public function scopeOverdue($query)
    {
        return $query->whereNotIn('status', ['returned'])
            ->where(function ($q) {
                $q->where('status', 'overdue')
                  ->orWhereDate('due_date', '<', \Carbon\Carbon::today());
            });
    }

    public static function syncOverdueStatuses(): int
    {
        $count = static::where('status', 'issued')
            ->whereDate('due_date', '<', \Carbon\Carbon::today())
            ->whereDoesntHave('returnTransaction')
            ->update(['status' => 'overdue']);

        try {
            Fine::recalculateAllFines();
        } catch (\Throwable $e) {}

        return $count;
    }
}
