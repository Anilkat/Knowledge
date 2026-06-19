<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    protected $fillable = [
        'book_copy_id', 'user_id', 'issued_by', 'issue_date', 'due_date', 'status'
    ];

    public function bookCopy()
    {
        return $this->belongsTo(BookCopy::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function returnTransaction()
    {
        return $this->hasOne(BookReturn::class, 'borrowing_id');
    }

    public function fine()
    {
        return $this->hasOne(Fine::class);
    }
}
