<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Program extends Model
{
    use SoftDeletes;

    protected $fillable = ['department_id', 'name', 'code', 'duration_years'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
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
