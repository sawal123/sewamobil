<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Car extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'is_available' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getAllImagesAttribute(): array
    {
        $images = [];

        if (! empty($this->image)) {
            $images[] = $this->image;
        }

        if (is_array($this->gallery)) {
            foreach ($this->gallery as $img) {
                if (! empty($img) && ! in_array($img, $images, true)) {
                    $images[] = $img;
                }
            }
        }

        return $images;
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function features()
    {
        return $this->belongsToMany(Feature::class);
    }
}
