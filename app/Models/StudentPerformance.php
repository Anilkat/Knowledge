<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPerformance extends Model
{
    protected $table = 'student_performances';

    protected $fillable = [
        'student_id', 'course_id', 'semester_id', 'gpa', 
        'total_attendance_percentage', 'assignments_completed', 'faculty_notes'
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
