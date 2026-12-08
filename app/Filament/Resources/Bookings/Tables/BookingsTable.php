<?php

namespace App\Filament\Resources\Bookings\Tables;

use App\Models\Booking;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('booking_code')
                    ->label('Kode Booking')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),

                TextColumn::make('customer_name')
                    ->label('Penyewa')
                    ->description(fn (Booking $record): string => $record->customer_phone ?? '-')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('car.name')
                    ->label('Mobil')
                    ->sortable(),

                TextColumn::make('rental_type')
                    ->label('Layanan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'with_driver' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'with_driver' => 'Dengan Sopir',
                        default => 'Lepas Kunci',
                    }),

                TextColumn::make('start_date')
                    ->label('Mulai Sewa')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                TextColumn::make('end_date')
                    ->label('Selesai Sewa')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                TextColumn::make('total_amount')
                    ->label('Total Biaya')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('payment_status')
                    ->label('Bayar')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'partial' => 'warning',
                        'refunded' => 'gray',
                        default => 'danger',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'paid' => 'Lunas',
                        'partial' => 'DP',
                        'refunded' => 'Refund',
                        default => 'Belum Bayar',
                    }),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'info',
                        'ongoing' => 'primary',
                        'completed' => 'success',
                        'rejected', 'canceled' => 'danger',
                        default => 'warning',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Pending',
                        'approved' => 'Disetujui',
                        'ongoing' => 'Jalan',
                        'completed' => 'Selesai',
                        'rejected' => 'Ditolak',
                        'canceled' => 'Batal',
                        default => $state,
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Disetujui',
                        'ongoing' => 'Sedang Jalan',
                        'completed' => 'Selesai',
                        'rejected' => 'Ditolak',
                        'canceled' => 'Dibatalkan',
                    ]),

                SelectFilter::make('payment_status')
                    ->options([
                        'unpaid' => 'Belum Bayar',
                        'partial' => 'DP / Sebagian',
                        'paid' => 'Lunas',
                        'refunded' => 'Dikembalikan',
                    ]),

                SelectFilter::make('rental_type')
                    ->options([
                        'self_drive' => 'Lepas Kunci',
                        'with_driver' => 'Dengan Sopir',
                    ]),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Booking $record): bool => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->action(function (Booking $record) {
                        $record->update([
                            'status' => 'approved',
                            'approved_by' => auth()->id(),
                        ]);
                        Notification::make()
                            ->title('Pemesanan Disetujui')
                            ->success()
                            ->send();
                    }),

                Action::make('handover')
                    ->label('Mulai Sewa')
                    ->icon('heroicon-o-key')
                    ->color('info')
                    ->visible(fn (Booking $record): bool => $record->status === 'approved')
                    ->requiresConfirmation()
                    ->action(function (Booking $record) {
                        $record->update(['status' => 'ongoing']);
                        Notification::make()
                            ->title('Mobil Telah Diserahterimakan (Ongoing)')
                            ->info()
                            ->send();
                    }),

                Action::make('complete')
                    ->label('Selesai')
                    ->icon('heroicon-o-flag')
                    ->color('primary')
                    ->visible(fn (Booking $record): bool => $record->status === 'ongoing')
                    ->requiresConfirmation()
                    ->action(function (Booking $record) {
                        $record->update([
                            'status' => 'completed',
                            'actual_return_datetime' => now(),
                        ]);
                        Notification::make()
                            ->title('Sewa Selesai (Completed)')
                            ->success()
                            ->send();
                    }),

                Action::make('invoice')
                    ->label('Invoice')
                    ->icon('heroicon-o-document-text')
                    ->color('gray')
                    ->url(fn (Booking $record): string => route('booking.invoice', ['booking_code' => $record->booking_code]))
                    ->openUrlInNewTab(),

                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
