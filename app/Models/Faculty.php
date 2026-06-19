<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    protected $table = 'faculty'; // database table is faculty

    protected $fillable = [
        'user_id', 'faculty_id', 'name', 'department', 'designation', 'email', 'phone', 'contact_info'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
