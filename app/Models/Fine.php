<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    protected $fillable = ['borrowing_id', 'user_id', 'fine_amount', 'paid_status', 'paid_date', 'payment_method'];

    public function getFineAmountAttribute($value)
    {
        return abs((float) $value);
    }

    public function setFineAmountAttribute($value)
    {
        $this->attributes['fine_amount'] = abs((float) $value);
    }

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
