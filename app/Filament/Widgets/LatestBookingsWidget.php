<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestBookingsWidget extends BaseWidget
{
    protected static ?int $sort = 6;

    protected static bool $isLazy = false;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Booking Terbaru';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Booking::query()->with(['car'])->latest()->limit(5)
            )
            ->columns([
                TextColumn::make('booking_code')
                    ->label('Kode Booking')
                    ->weight('bold')
                    ->extraAttributes(['class' => 'motive-mono']),

                TextColumn::make('customer_name')
                    ->label('Penyewa')
                    ->description(fn (Booking $record): string => $record->customer_phone ?? '-'),

                TextColumn::make('car.name')
                    ->label('Unit Mobil')
                    ->default('-'),

                TextColumn::make('start_date')
                    ->label('Mulai Sewa')
                    ->dateTime('d M Y, H:i'),

                TextColumn::make('total_amount')
                    ->label('Total Biaya')
                    ->money('IDR'),

                TextColumn::make('payment_status')
                    ->label('Pembayaran')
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
                        'ongoing' => 'warning',
                        'completed' => 'success',
                        'rejected', 'canceled' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
            ])
            ->paginated(false);
    }
}
