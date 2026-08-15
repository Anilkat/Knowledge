<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AcademicFaculty extends Model
{
    use SoftDeletes;

    protected $table = 'faculties';

    protected $fillable = ['name', 'description'];

    public function departments()
    {
        return $this->hasMany(Department::class, 'faculty_id');
    }
}
