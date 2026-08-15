<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookReturn extends Model
{
    protected $table = 'returns'; // specifies returns table

    protected $fillable = ['borrowing_id', 'return_date', 'received_by', 'fine_amount', 'status'];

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
}
