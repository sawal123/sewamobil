<?php

namespace App\Filament\Resources\Cars\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Mobil')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Mobil')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(
                                fn($state, callable $set) =>
                                $set('slug', Str::slug($state))
                            ),

                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Select::make('brand_id')
                            ->label('Brand / Pabrikan')
                            ->relationship('brand', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name')
                            ->required(),

                        TextInput::make('year')
                            ->label('Tahun')
                            ->numeric()
                            ->required(),

                        TextInput::make('plate_number')
                            ->label('Nomor Plat')
                            ->required()
                            ->unique(ignoreRecord: true),

                        TextInput::make('seat')
                            ->label('Kapasitas Penumpang (Seat)')
                            ->numeric()
                            ->required(),

                        TextInput::make('luggage_capacity')
                            ->label('Kapasitas Bagasi (Koper)')
                            ->numeric()
                            ->default(2),

                        Select::make('transmission')
                            ->label('Transmisi')
                            ->options([
                                'manual' => 'Manual',
                                'matic' => 'Matic',
                            ])
                            ->required(),

                        Select::make('fuel_type')
                            ->label('Bahan Bakar')
                            ->options([
                                'bensin' => 'Bensin',
                                'solar' => 'Solar',
                                'listrik' => 'Listrik',
                            ]),

                        TextInput::make('price_per_day')
                            ->label('Tarif Sewa Lepas Kunci / Hari')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),

                        TextInput::make('driver_price_per_day')
                            ->label('Biaya Sopir Tambahan / Hari')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(150000),

                        TextInput::make('overtime_rate_per_hour')
                            ->label('Denda Keterlambatan / Jam')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(50000),

                        Select::make('features')
                            ->multiple()
                            ->relationship('features', 'name')
                            ->preload()
                            ->label('Fitur Unggulan'),

                        Textarea::make('description')
                            ->label('Deskripsi Lengkap')
                            ->columnSpanFull(),

                        Toggle::make('is_available')
                            ->label('Kondisi Siap Digunakan')
                            ->default(true),

                        Toggle::make('is_active')
                            ->label('Tampilkan di Website')
                            ->default(true),
                    ])
                    ->columns(2),

                Section::make('Foto & Galeri Unit Mobil')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Foto Utama (Cover)')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('cars')
                            ->imageEditor(),

                        FileUpload::make('gallery')
                            ->label('Galeri Foto Tambahan (Bisa Di-slide)')
                            ->helperText('Unggah hingga 6 foto tambahan (tampak belakang, samping, interior). Bisa diurutkan ulang dengan drag & drop.')
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->maxFiles(6)
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('cars')
                            ->imageEditor(),
                    ]),
            ]);
    }
}
