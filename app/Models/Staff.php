<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staff'; // database table is staff

    protected $fillable = [
        'user_id', 'staff_id', 'name', 'role', 'email', 'phone'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
