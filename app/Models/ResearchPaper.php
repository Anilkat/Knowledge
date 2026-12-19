<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchPaper extends Model
{
    protected $fillable = [
        'title', 'authors', 'abstract', 'keywords', 'doi', 
        'department', 'program', 'publication_year', 'pdf_path', 
        'citation_count', 'view_count', 'download_count', 'paper_type'
    ];

    public function downloads()
    {
        return $this->hasMany(PaperDownload::class);
    }
}
