<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HeroBackground extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'image',
        'opacity',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'opacity' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->whereNotNull('image')
            ->where('image', '!=', '');
    }
}
