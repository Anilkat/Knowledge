<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use SoftDeletes;

    protected $fillable = ['program_id', 'semester_id', 'name', 'code', 'credits'];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function staff()
    {
        return $this->belongsToMany(User::class, 'staff_courses', 'course_id', 'user_id');
    }

    public function learningResources()
    {
        return $this->hasMany(LearningResource::class);
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
}
