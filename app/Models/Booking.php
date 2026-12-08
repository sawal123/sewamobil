<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'booking_code',
        'car_id',
        'user_id',
        'approved_by',
        'driver_id',
        'rental_type',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_identity_number',
        'customer_identity_photo',
        'customer_address',
        'start_date',
        'end_date',
        'actual_return_datetime',
        'total_days',
        'price_per_day',
        'subtotal',
        'driver_fee',
        'deposit_amount',
        'dp_amount',
        'late_fee_amount',
        'total_amount',
        'status',
        'payment_status',
        'pickup_location',
        'return_location',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'actual_return_datetime' => 'datetime',
            'price_per_day' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'driver_fee' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
            'dp_amount' => 'decimal:2',
            'late_fee_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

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

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function inspections()
    {
        return $this->hasMany(CarInspection::class);
    }
}
