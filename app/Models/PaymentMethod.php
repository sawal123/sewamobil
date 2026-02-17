<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentMethod extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'type',
        'is_active',
        'configuration'
    ];

    protected $casts = [
        'configuration' => 'array'
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
