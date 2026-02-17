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
                            ->relationship('brand', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('category_id')
                            ->relationship('category', 'name')
                            ->required(),

                        TextInput::make('year')
                            ->numeric()
                            ->required(),

                        TextInput::make('plate_number')
                            ->label('Nomor Plat')
                            ->required()
                            ->unique(ignoreRecord: true),

                        TextInput::make('seat')
                            ->label('Jumlah Kursi')
                            ->numeric()
                            ->required(),

                        Select::make('transmission')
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
                            ->label('Harga per Hari')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),

                        Select::make('features')
                            ->multiple()
                            ->relationship('features', 'name')
                            ->preload()
                            ->label('Fitur'),

                        Textarea::make('description')
                            ->columnSpanFull(),

                        Toggle::make('is_available')
                            ->label('Tersedia')
                            ->default(true),

                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),

                    ])
                    ->columns(2),

                Section::make('Media')
                    ->schema([
                        FileUpload::make('image')
                            ->image()
                            ->directory('cars')
                            ->imageEditor(),
                    ]),
            ]);
    }
}
