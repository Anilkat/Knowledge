<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    protected $fillable = [
        'book_copy_id', 'user_id', 'issued_by', 'issue_date', 'due_date', 'status'
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date'   => 'date',
    ];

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
}
