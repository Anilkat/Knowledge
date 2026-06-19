<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaperDownload extends Model
{
    public $timestamps = false; // Custom downloads log handles timestamp directly

    protected $fillable = ['research_paper_id', 'user_id', 'downloaded_at'];

    public function researchPaper()
    {
        return $this->belongsTo(ResearchPaper::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
