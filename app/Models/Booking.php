<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'booking_code',
        'car_id',
        'user_id',
        'approved_by',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_identity_number',
        'customer_identity_photo',
        'customer_address',
        'start_date',
        'end_date',
        'total_days',
        'price_per_day',
        'subtotal',
        'deposit_amount',
        'late_fee_amount',
        'total_amount',
        'status',
        'payment_status',
        'pickup_location',
        'return_location',
        'notes',
    ];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
