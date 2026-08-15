<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use SoftDeletes;

    protected $fillable = ['faculty_id', 'name', 'code', 'description'];

    public function academicFaculty()
    {
        return $this->belongsTo(AcademicFaculty::class, 'faculty_id');
    }

    public function programs()
    {
        return $this->hasMany(Program::class);
    }
}
