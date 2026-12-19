<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'book_id',
        'book_copy_id',
        'user_id',
        'reservation_date',
        'expiry_date',
        'status',
        'notified_at'
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'expiry_date' => 'date',
        'notified_at' => 'datetime',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function bookCopy()
    {
        return $this->belongsTo(BookCopy::class, 'book_copy_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isReserved(): bool
    {
        return in_array($this->status, ['reserved', 'hold']);
    }

    public function isFulfilled(): bool
    {
        return in_array($this->status, ['fulfilled', 'completed']);
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }
}
