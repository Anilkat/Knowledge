<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assignment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'description', 'course_id', 'semester_id', 'department_id',
        'total_marks', 'passing_marks', 'due_date', 'submission_deadline',
        'allow_late_submission', 'max_attempts', 'attachment_path', 'created_by'
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'submission_deadline' => 'datetime',
        'allow_late_submission' => 'boolean',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class);
    }
}
