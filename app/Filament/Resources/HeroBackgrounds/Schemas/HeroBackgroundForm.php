<?php

namespace App\Filament\Resources\HeroBackgrounds\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HeroBackgroundForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pengaturan Background Hero')
                    ->schema([
                        TextInput::make('title')
                            ->label('Nama / Keterangan Background')
                            ->placeholder('Contoh: Hero Armada Malam / Hero Jalan Tol')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('opacity')
                            ->label('Opacity Gambar')
                            ->numeric()
                            ->default(50)
                            ->minValue(10)
                            ->maxValue(100)
                            ->suffix('%')
                            ->helperText('Default 50% agar teks judul Hero tetap jelas terbaca.')
                            ->required(),

                        TextInput::make('sort_order')
                            ->label('Prioritas Urutan')
                            ->numeric()
                            ->default(0)
                            ->helperText('Angka terkecil yang aktif akan dipakai di section Hero.'),

                        Toggle::make('is_active')
                            ->label('Aktifkan di Section Hero')
                            ->helperText('Jika tidak ada data aktif atau gambar kosong, Hero otomatis kembali ke background default.')
                            ->default(true)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Gambar Background Hero')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Upload Gambar Background')
                            ->helperText('Disarankan gambar landscape (16:9 / resolusi lebar). Kosongkan jika ingin memakai background default.')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('hero-backgrounds')
                            ->imageEditor(),
                    ]),
            ]);
    }
}
