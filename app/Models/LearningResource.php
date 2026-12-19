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

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    /**
     * Check if resource belongs to Civil Engineering.
     */
    public function belongsToCivilEngineering(): bool
    {
        if ($this->program && str_contains(strtolower($this->program->name ?? ''), 'civil')) {
            return true;
        }
        if ($this->department && str_contains(strtolower($this->department->name ?? ''), 'civil')) {
            return true;
        }
        if ($this->course) {
            if ($this->course->program && str_contains(strtolower($this->course->program->name ?? ''), 'civil')) {
                return true;
            }
            if (str_contains(strtolower($this->course->name ?? ''), 'civil') || str_starts_with(strtoupper($this->course->code ?? ''), 'CE')) {
                return true;
            }
        }
        $subject = strtolower($this->subject ?? '');
        $title = strtolower($this->title ?? '');
        $keywords = strtolower($this->keywords ?? '');
        return str_contains($subject, 'civil') || str_contains($title, 'civil') || str_contains($keywords, 'civil');
    }
}

