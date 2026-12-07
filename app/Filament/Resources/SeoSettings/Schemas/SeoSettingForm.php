<?php

namespace App\Filament\Resources\SeoSettings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SeoSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Meta Tag Utama (Google Search & Social Share)')
                    ->schema([
                        TextInput::make('site_name')
                            ->label('Nama Brand / Website')
                            ->default('Motive.id')
                            ->required()
                            ->maxLength(100),

                        Select::make('robots')
                            ->label('Indexing Robots')
                            ->options([
                                'index, follow' => 'Index & Follow (Direkomendasikan)',
                                'noindex, follow' => 'NoIndex, Follow',
                                'noindex, nofollow' => 'NoIndex & NoFollow (Sembunyikan dari Google)',
                            ])
                            ->default('index, follow')
                            ->required(),

                        TextInput::make('meta_title')
                            ->label('Meta Title Default')
                            ->helperText('Idealnya 50–60 karakter agar tidak terpotong di hasil pencarian Google.')
                            ->required()
                            ->maxLength(120)
                            ->columnSpanFull(),

                        Textarea::make('meta_description')
                            ->label('Meta Description Default')
                            ->helperText('Idealnya 140–160 karakter berisi keunggulan layanan rental Anda.')
                            ->rows(3)
                            ->maxLength(300)
                            ->columnSpanFull(),

                        Textarea::make('meta_keywords')
                            ->label('Meta Keywords (Pisahkan dengan koma)')
                            ->placeholder('sewa mobil, rental mobil lepas kunci, sewa mobil dengan sopir, sewa innova, sewa alphard')
                            ->rows(2)
                            ->columnSpanFull(),

                        FileUpload::make('og_image')
                            ->label('Gambar Share Media Sosial (Open Graph / WhatsApp Preview)')
                            ->helperText('Disarankan ukuran 1200×630 px. Jika kosong, otomatis memakai logo aplikasi.')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('seo')
                            ->imageEditor()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Verifikasi Google & Analytics')
                    ->schema([
                        TextInput::make('google_site_verification')
                            ->label('Google Search Console Verification Code')
                            ->placeholder('Isi atribut content dari meta google-site-verification'),

                        TextInput::make('google_analytics_id')
                            ->label('Google Analytics 4 (Measurement ID)')
                            ->placeholder('Contoh: G-XXXXXXXXXX'),
                    ])
                    ->columns(2),

                Section::make('Structured Data Bisnis (JSON-LD AutoRental)')
                    ->description('Membantu Google menampilkan informasi bisnis rental mobil, telepon, lokasi, dan rentang harga secara kaya (Rich Result).')
                    ->schema([
                        TextInput::make('schema_phone')
                            ->label('Nomor Telepon / WhatsApp Bisnis')
                            ->placeholder('+62-812-3456-7890'),

                        TextInput::make('schema_price_range')
                            ->label('Rentang Harga Sewa')
                            ->placeholder('Rp 300.000 - Rp 2.500.000'),

                        TextInput::make('schema_city')
                            ->label('Kota Operasional')
                            ->placeholder('Malang'),

                        TextInput::make('schema_address')
                            ->label('Alamat Kantor Utama')
                            ->placeholder('Jl. Raya Utama No. 10, Malang'),
                    ])
                    ->columns(2),
            ]);
    }
}
