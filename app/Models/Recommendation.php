<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    protected $fillable = [
        'user_id', 'book_id', 'research_paper_id', 'recommendation_type', 'score', 'explanation'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function researchPaper()
    {
        return $this->belongsTo(ResearchPaper::class);
    }
}
