<?php

namespace App\Filament\Resources\SeoSettings\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SeoSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('og_image')
                    ->label('OG Image')
                    ->disk('public')
                    ->square(),

                TextColumn::make('site_name')
                    ->label('Nama Website')
                    ->weight('bold'),

                TextColumn::make('meta_title')
                    ->label('Meta Title')
                    ->limit(45),

                TextColumn::make('robots')
                    ->label('Robots')
                    ->badge()
                    ->color(fn (string $state): string => str_contains($state, 'noindex') ? 'danger' : 'success'),

                TextColumn::make('google_analytics_id')
                    ->label('GA4 ID')
                    ->placeholder('Belum diisi'),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y H:i'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
