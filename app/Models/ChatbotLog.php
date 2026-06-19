<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatbotLog extends Model
{
    protected $fillable = [
        'user_id', 'query', 'response', 'intent', 'confidence', 'language', 'session_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
