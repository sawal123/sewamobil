<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarFeature extends Model
{
    //
    public function car()
    {
        return $this->belongsToMany(Car::class);
    }
    public function feature()
    {
        return $this->belongsToMany(Feature::class);
    }
}
