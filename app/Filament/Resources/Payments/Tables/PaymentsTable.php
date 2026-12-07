<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Models\Payment;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('payment_code')
                    ->label('Kode Bayar')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),

                TextColumn::make('booking.booking_code')
                    ->label('Kode Booking')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('booking.customer_name')
                    ->label('Penyewa')
                    ->searchable(),

                TextColumn::make('payment_method')
                    ->label('Metode')
                    ->badge(),

                TextColumn::make('amount')
                    ->label('Nominal')
                    ->money('IDR')
                    ->sortable(),

                ImageColumn::make('payment_proof')
                    ->label('Bukti')
                    ->square(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'success' => 'success',
                        'pending' => 'warning',
                        'failed', 'expired' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'success' => 'Berhasil (Lunas)',
                        'pending' => 'Menunggu Verifikasi',
                        'failed' => 'Gagal',
                        'expired' => 'Kadaluwarsa',
                        default => $state,
                    }),

                TextColumn::make('created_at')
                    ->label('Waktu Bayar')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Menunggu Verifikasi',
                        'success' => 'Berhasil (Lunas)',
                        'failed' => 'Gagal',
                        'expired' => 'Kadaluwarsa',
                    ]),

                SelectFilter::make('payment_method')
                    ->options([
                        'midtrans' => 'Midtrans',
                        'transfer' => 'Transfer Manual',
                        'cash' => 'Tunai',
                    ]),
            ])
            ->recordActions([
                Action::make('verify')
                    ->label('Verifikasi Lunas')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->visible(fn (Payment $record): bool => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->action(function (Payment $record) {
                        $record->update([
                            'status' => 'success',
                            'verified_by' => auth()->id(),
                        ]);

                        if ($record->booking) {
                            $record->booking->update([
                                'payment_status' => 'paid',
                            ]);
                        }

                        Notification::make()
                            ->title('Pembayaran Dinyatakan Lunas!')
                            ->success()
                            ->send();
                    }),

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
