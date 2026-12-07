<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CarInspection extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'booking_id',
        'car_id',
        'inspected_by',
        'type', // 'pickup', 'return'
        'odometer',
        'fuel_level',
        'condition_notes',
        'photos',
    ];

    protected function casts(): array
    {
        return [
            'odometer' => 'integer',
            'photos' => 'array',
        ];
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspected_by');
    }
}
