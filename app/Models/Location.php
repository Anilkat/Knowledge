<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = ['shelf', 'rack', 'section'];

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
