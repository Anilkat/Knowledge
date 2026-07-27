<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KnowledgeDocument extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'author',
        'description',
        'keywords',
        'resource_type',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'isbn',
        'doi',
        'publisher',
        'publication_year',
        'department',
        'language',
        'view_count',
        'download_count',
        'status',
        'uploaded_by',
    ];

    protected $casts = [
        'publication_year' => 'integer',
        'file_size' => 'integer',
        'view_count' => 'integer',
        'download_count' => 'integer',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function isArchived(): bool
    {
        return $this->status === 'archived';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function archive(): void
    {
        $this->update(['status' => 'archived']);
    }

    public function restore(): void
    {
        $this->update(['status' => 'active']);
    }

    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }

    public function incrementDownloadCount(): void
    {
        $this->increment('download_count');
    }

    public function getResourceTypeLabel(): string
    {
        return match($this->resource_type) {
            'book' => 'Book',
            'ebook' => 'E-book',
            'research_paper' => 'Research Paper',
            'thesis' => 'Thesis',
            'project_report' => 'Project Report',
            'lecture_notes' => 'Lecture Notes',
            'journal' => 'Journal',
            'conference_proceedings' => 'Conference Proceedings',
            default => ucfirst($this->resource_type),
        };
    }

    public function getFileSizeFormatted(): string
    {
        if (!$this->file_size) return 'N/A';
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = $this->file_size;
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public static function resourceTypes(): array
    {
        return [
            'book' => 'Book',
            'ebook' => 'E-book',
            'research_paper' => 'Research Paper',
            'thesis' => 'Thesis',
            'project_report' => 'Project Report',
            'lecture_notes' => 'Lecture Notes',
            'journal' => 'Journal',
            'conference_proceedings' => 'Conference Proceedings',
        ];
    }
}
