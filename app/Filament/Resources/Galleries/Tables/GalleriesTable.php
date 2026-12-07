<?php

namespace App\Filament\Resources\Galleries\Tables;

use App\Models\Gallery;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GalleriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Foto')
                    ->disk('public')
                    ->square(),

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->prefix('#')
                    ->badge()
                    ->color('warning')
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Judul Dokumentasi')
                    ->description(fn (Gallery $record): string => $record->customer_name ?: '-')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color('info'),

                TextColumn::make('taken_at')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->defaultSort('sort_order', 'asc')
            ->reorderable('sort_order')
            ->filters([
                SelectFilter::make('category')
                    ->label('Kategori')
                    ->options([
                        'Serah Terima' => 'Serah Terima Unit',
                        'Wisata & Road Trip' => 'Wisata & Road Trip',
                        'Wedding & VIP' => 'Wedding & VIP',
                        'Korporat' => 'Dinas & Korporat',
                    ]),
            ])
            ->recordActions([
                Action::make('moveUp')
                    ->label('Naik')
                    ->icon('heroicon-o-arrow-up')
                    ->color('gray')
                    ->tooltip('Geser urutan ke atas')
                    ->action(function (Gallery $record): void {
                        $prev = Gallery::where('sort_order', '<', $record->sort_order)
                            ->orderByDesc('sort_order')
                            ->first();

                        if ($prev) {
                            $currentOrder = $record->sort_order;
                            $record->update(['sort_order' => $prev->sort_order]);
                            $prev->update(['sort_order' => $currentOrder]);

                            Notification::make()
                                ->title('Urutan foto dinaikkan')
                                ->success()
                                ->send();
                        }
                    }),

                Action::make('moveDown')
                    ->label('Turun')
                    ->icon('heroicon-o-arrow-down')
                    ->color('gray')
                    ->tooltip('Geser urutan ke bawah')
                    ->action(function (Gallery $record): void {
                        $next = Gallery::where('sort_order', '>', $record->sort_order)
                            ->orderBy('sort_order')
                            ->first();

                        if ($next) {
                            $currentOrder = $record->sort_order;
                            $record->update(['sort_order' => $next->sort_order]);
                            $next->update(['sort_order' => $currentOrder]);

                            Notification::make()
                                ->title('Urutan foto diturunkan')
                                ->success()
                                ->send();
                        }
                    }),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
