<?php

namespace App\Filament\Resources\PromoBanners\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PromoBannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Banner Promosi')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Promosi')
                            ->placeholder('Contoh: Promo Diskon 15% Akhir Tahun')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('link_url')
                            ->label('Link Tujuan (Opsional)')
                            ->placeholder('Contoh: https://wa.me/6281234567890 atau /syarat-ketentuan atau #fleet')
                            ->helperText('Kosongkan jika banner hanya berupa gambar tanpa link.')
                            ->maxLength(500)
                            ->columnSpanFull(),

                        Toggle::make('open_in_new_tab')
                            ->label('Buka Link di Tab Baru')
                            ->default(false),

                        Toggle::make('is_active')
                            ->label('Aktifkan di Halaman Home')
                            ->default(true),

                        DatePicker::make('start_date')
                            ->label('Tanggal Mulai Tayang (Opsional)'),

                        DatePicker::make('end_date')
                            ->label('Tanggal Selesai Tayang (Opsional)')
                            ->afterOrEqual('start_date'),

                        TextInput::make('sort_order')
                            ->label('Prioritas Urutan')
                            ->numeric()
                            ->default(0)
                            ->helperText('Angka lebih kecil akan diprioritaskan tampil lebih dulu.'),
                    ])
                    ->columns(2),

                Section::make('Gambar Banner Modal')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Upload Gambar Banner')
                            ->helperText('Disarankan rasio persegi (1:1) atau potret (4:5) agar tampil optimal di HP & Desktop.')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('promos')
                            ->imageEditor()
                            ->required(),
                    ]),
            ]);
    }
}
