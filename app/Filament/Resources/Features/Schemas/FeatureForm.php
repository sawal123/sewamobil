<?php

namespace App\Filament\Resources\Features\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FeatureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Fitur')
                    ->schema([

                        TextInput::make('name')
                            ->label('Nama Fitur')
                            ->required()
                            ->maxLength(255),

                        Select::make('icon')
                            ->label('Icon')
                            ->searchable()
                            ->native(false)
                            ->placeholder('Pilih atau ketik icon manual')
                            ->options([
                                'heroicon-o-sparkles' => 'AC',
                                'heroicon-o-map' => 'GPS',
                                'heroicon-o-musical-note' => 'Audio / Bluetooth',
                                'heroicon-o-camera' => 'Kamera Mundur',
                                'heroicon-o-shield-check' => 'Airbag',
                                'heroicon-o-wifi' => 'WiFi',
                                'heroicon-o-device-phone-mobile' => 'Charger USB',
                                'heroicon-o-sun' => 'Sunroof',
                                'heroicon-o-key' => 'Keyless Entry',
                            ])
                            ->nullable()
                            ->helperText('Bisa pilih dari daftar atau ketik manual class icon'),


                    ])
                    ->columns(2),
            ]);
    }
}
