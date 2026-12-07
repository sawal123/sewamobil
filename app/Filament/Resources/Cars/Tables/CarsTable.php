<?php

namespace App\Filament\Resources\Cars\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class CarsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->disk('public')
                    ->square(),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('brand.name')
                    ->label('Brand')
                    ->sortable(),

                TextColumn::make('category.name')
                    ->label('Kategori'),

                TextColumn::make('price_per_day')
                    ->label('Lepas Kunci')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('driver_price_per_day')
                    ->label('+ Sopir')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('transmission'),

                IconColumn::make('is_available')
                    ->boolean(),
            ])
            ->filters([
                // TrashedFilter::make(),
                SelectFilter::make('brand')
                    ->relationship('brand', 'name'),

                SelectFilter::make('category')
                    ->relationship('category', 'name'),

                TernaryFilter::make('is_available')
                    ->label('Status Ketersediaan'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
