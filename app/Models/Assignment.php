<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assignment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'description', 'questions', 'course_id', 'program_id', 'semester_id', 'department_id',
        'total_marks', 'passing_marks', 'due_date', 'submission_deadline',
        'allow_late_submission', 'max_attempts', 'attachment_path', 'created_by',
        'assigned_student_ids'
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'submission_deadline' => 'datetime',
        'allow_late_submission' => 'boolean',
        'assigned_student_ids' => 'array',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function submissions()
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    /**
     * Check if assignment belongs to a specific program.
     */
    public function belongsToProgram(string $progName): bool
    {
        $progName = strtolower($progName);
        $myProg = $this->program ?? ($this->course?->program ?? null);
        $myProgName = strtolower($myProg?->name ?? ($this->department?->name ?? ''));

        if (str_contains($progName, 'civil')) {
            return str_contains($myProgName, 'civil') || str_contains(strtolower($this->title ?? ''), 'civil');
        } elseif (str_contains($progName, 'electr')) {
            return str_contains($myProgName, 'electr') || str_contains(strtolower($this->title ?? ''), 'electr');
        } elseif (str_contains($progName, 'mech') || str_contains($progName, 'auto')) {
            return str_contains($myProgName, 'mech') || str_contains($myProgName, 'auto') || str_contains(strtolower($this->title ?? ''), 'mech');
        } elseif (str_contains($progName, 'pharm')) {
            return str_contains($myProgName, 'pharm') || str_contains(strtolower($this->title ?? ''), 'pharm');
        } elseif (str_contains($progName, 'radio')) {
            return str_contains($myProgName, 'radio') || str_contains(strtolower($this->title ?? ''), 'radio');
        } else {
            return str_contains($myProgName, 'comp') || str_contains($myProgName, 'cs') || !str_contains($myProgName, 'civil');
        }
    }

    /**
     * Check if assignment belongs to Civil Engineering.
     */
    public function belongsToCivilEngineering(): bool
    {
        return $this->belongsToProgram('civil');
    }
}

