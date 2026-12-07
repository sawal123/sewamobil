<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SeoSetting extends Model
{
    protected $fillable = [
        'site_name',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image',
        'robots',
        'google_site_verification',
        'google_analytics_id',
        'schema_phone',
        'schema_address',
        'schema_city',
        'schema_price_range',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('seo_settings_current'));
        static::deleted(fn () => Cache::forget('seo_settings_current'));
    }

    public static function current(): self
    {
        return Cache::remember('seo_settings_current', 3600, function () {
            return static::query()->first() ?? new static([
                'site_name' => 'Motive.id',
                'meta_title' => 'Sewa Mobil Lepas Kunci & Dengan Sopir Terpercaya | Motive.id',
                'meta_description' => 'Rental mobil lepas kunci & dengan sopir armada terbaru 2023–2024. Full asuransi All-Risk, antar-jemput Bandara/Stasiun/Hotel 24 jam, booking instan < 3 menit.',
                'meta_keywords' => 'sewa mobil, rental mobil, sewa mobil lepas kunci, sewa mobil dengan sopir, rental mobil terpercaya, sewa avanza, sewa innova zenix, sewa alphard',
                'robots' => 'index, follow',
                'schema_phone' => '+62-812-3456-7890',
                'schema_address' => 'Kantor Rental Utama Motive.id',
                'schema_city' => 'Malang',
                'schema_price_range' => 'Rp 300.000 - Rp 2.500.000',
            ]);
        });
    }
}
