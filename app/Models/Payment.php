<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'booking_id',
        'payment_code',
        'payment_method',
        'transaction_id',
        'amount',
        'payment_proof',
        'status',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
