<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pembayaran')
                    ->schema([
                        Select::make('booking_id')
                            ->label('Booking Terkait')
                            ->relationship('booking', 'booking_code')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('payment_code')
                            ->label('Kode Pembayaran')
                            ->required()
                            ->default(fn () => 'PAY-' . time()),

                        Select::make('payment_method')
                            ->label('Metode Pembayaran')
                            ->options([
                                'midtrans' => 'Midtrans (QRIS / VA / CC)',
                                'transfer' => 'Transfer Bank Manual',
                                'cash' => 'Tunai (Cash)',
                            ])
                            ->required(),

                        TextInput::make('amount')
                            ->label('Nominal Pembayaran')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),

                        TextInput::make('transaction_id')
                            ->label('ID Transaksi Gateway / Referensi'),

                        Select::make('status')
                            ->label('Status Pembayaran')
                            ->options([
                                'pending' => 'Pending (Menunggu Pembayaran / Verifikasi)',
                                'success' => 'Success (Berhasil / Lunas)',
                                'failed' => 'Failed (Gagal)',
                                'expired' => 'Expired (Kadaluwarsa)',
                            ])
                            ->default('pending')
                            ->required(),

                        FileUpload::make('payment_proof')
                            ->label('Bukti Transfer / Pembayaran')
                            ->image()
                            ->directory('payment_proofs')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
