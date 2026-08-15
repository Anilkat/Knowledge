<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LearningResource extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'resource_code', 'description', 'type',
        'faculty_id', 'department_id', 'program_id', 'semester_id', 'course_id',
        'subject', 'academic_year', 'section', 'batch',
        'visibility', 'file_path', 'file_type', 'file_size', 'external_url',
        'keywords', 'tags', 'publish_date', 'expiry_date',
        'allow_download', 'allow_preview', 'require_login',
        'uploaded_by', 'view_count', 'download_count'
    ];

    protected $casts = [
        'publish_date' => 'date',
        'expiry_date' => 'date',
        'allow_download' => 'boolean',
        'allow_preview' => 'boolean',
        'require_login' => 'boolean',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
