<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id', 'student_id', 'name', 'department', 'faculty', 
        'semester', 'email', 'phone', 'address', 'photo', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
