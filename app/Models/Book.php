<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'book_code', 'isbn', 'title', 'subtitle', 'author_id', 'publisher_id',
        'subject_id', 'category_id', 'edition', 'language', 'publication_year',
        'description', 'keywords', 'cover_image', 'total_copies', 'available_copies',
        'location_id', 'status'
    ];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function publisher()
    {
        return $this->belongsTo(Publisher::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function copies()
    {
        return $this->hasMany(BookCopy::class);
    }
}
