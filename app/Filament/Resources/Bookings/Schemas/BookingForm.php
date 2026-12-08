<?php

namespace App\Filament\Resources\Bookings\Schemas;

use App\Models\Booking;
use App\Models\Car;
use App\Services\CarAvailabilityService;
use Closure;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Carbon;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        $syncScheduleAndPricing = function (callable $get, callable $set, ?Booking $record = null): void {
            $carId = $get('car_id');
            $start = $get('start_date');
            $end = $get('end_date');
            $rentalType = $get('rental_type') ?? 'self_drive';

            $car = $carId ? Car::find($carId) : null;
            if ($car) {
                $set('price_per_day', $car->price_per_day);
            }

            if ($car && filled($start) && filled($end)) {
                try {
                    $startCarbon = Carbon::parse($start);
                    $endCarbon = Carbon::parse($end);

                    if ($endCarbon->gt($startCarbon)) {
                        $service = app(CarAvailabilityService::class);
                        $pricing = $service->calculatePricing($car, $start, $end, $rentalType);

                        $set('total_days', $pricing['total_days']);
                        $set('driver_fee', $pricing['driver_fee']);
                        $set('subtotal', $pricing['subtotal']);
                        $set('deposit_amount', $pricing['deposit_amount']);
                        $set('total_amount', $pricing['total_amount'] + (float) ($get('late_fee_amount') ?? 0));

                        $conflicts = $service->getConflictingBookings($car->id, $start, $end, $record?->id);
                        if ($conflicts->isNotEmpty()) {
                            Notification::make()
                                ->warning()
                                ->title('Jadwal Bentrok — Mobil Sudah Di-booking!')
                                ->body($service->formatConflictMessage($conflicts))
                                ->send();
                        }
                    }
                } catch (\Throwable) {
                    // Ignore partial date inputs while typing
                }
            }
        };

        return $schema
            ->components([
                Section::make('Informasi Pemesanan')
                    ->schema([
                        TextInput::make('booking_code')
                            ->label('Kode Booking')
                            ->default(fn () => 'BOOK-' . strtoupper(Str::random(6)))
                            ->required()
                            ->readOnly(),

                        Select::make('car_id')
                            ->label('Mobil')
                            ->relationship('car', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn ($state, callable $get, callable $set, ?Booking $record) => $syncScheduleAndPricing($get, $set, $record)),

                        Select::make('rental_type')
                            ->label('Tipe Sewa')
                            ->options([
                                'self_drive' => 'Lepas Kunci (Self Drive)',
                                'with_driver' => 'Dengan Sopir (With Driver)',
                            ])
                            ->default('self_drive')
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn ($state, callable $get, callable $set, ?Booking $record) => $syncScheduleAndPricing($get, $set, $record)),

                        Select::make('driver_id')
                            ->label('Pilih Driver / Sopir')
                            ->relationship('driver', 'name', fn ($query) => $query->role('driver'))
                            ->searchable()
                            ->preload()
                            ->visible(fn ($get) => $get('rental_type') === 'with_driver'),

                        Select::make('user_id')
                            ->label('Akun Pengguna (Opsional)')
                            ->helperText('Hanya menampilkan akun pelanggan (tidak termasuk Admin, Owner, atau Driver).')
                            ->relationship(
                                'user',
                                'name',
                                fn ($query) => $query->whereDoesntHave('roles', fn ($r) => $r->whereIn('name', ['admin', 'driver', 'owner']))
                            )
                            ->searchable()
                            ->preload(),
                    ])
                    ->columns(2),

                Section::make('Data Pelanggan (Snapshot)')
                    ->schema([
                        TextInput::make('customer_name')
                            ->label('Nama Penyewa')
                            ->required(),

                        TextInput::make('customer_phone')
                            ->label('Nomor WhatsApp / HP')
                            ->tel()
                            ->required(),

                        TextInput::make('customer_email')
                            ->label('Email')
                            ->email(),

                        TextInput::make('customer_identity_number')
                            ->label('Nomor KTP / SIM')
                            ->required(),

                        FileUpload::make('customer_identity_photo')
                            ->label('Foto KTP / SIM')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('identities')
                            ->columnSpanFull(),

                        Textarea::make('customer_address')
                            ->label('Alamat Domisili')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Jadwal & Lokasi Sewa')
                    ->columnSpanFull()
                    ->schema([
                        DateTimePicker::make('start_date')
                            ->label('Waktu Mulai Sewa')
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn ($state, callable $get, callable $set, ?Booking $record) => $syncScheduleAndPricing($get, $set, $record)),

                        DateTimePicker::make('end_date')
                            ->label('Waktu Selesai Sewa')
                            ->required()
                            ->after('start_date')
                            ->live()
                            ->afterStateUpdated(fn ($state, callable $get, callable $set, ?Booking $record) => $syncScheduleAndPricing($get, $set, $record))
                            ->rule(function (callable $get, ?Booking $record): Closure {
                                return function (string $attribute, $value, Closure $fail) use ($get, $record): void {
                                    $carId = $get('car_id');
                                    $start = $get('start_date');

                                    if (! $carId || ! $start || ! $value) {
                                        return;
                                    }

                                    $service = app(CarAvailabilityService::class);
                                    $conflicts = $service->getConflictingBookings((int) $carId, $start, $value, $record?->id);

                                    if ($conflicts->isNotEmpty()) {
                                        $fail($service->formatConflictMessage($conflicts));
                                    }
                                };
                            }),

                        Placeholder::make('availability_alert')
                            ->label('Status Ketersediaan Jadwal')
                            ->columnSpanFull()
                            ->visible(fn (callable $get): bool => filled($get('car_id')) && filled($get('start_date')) && filled($get('end_date')))
                            ->content(function (callable $get, ?Booking $record): HtmlString {
                                $carId = (int) $get('car_id');
                                $start = $get('start_date');
                                $end = $get('end_date');

                                try {
                                    if (Carbon::parse($end)->lte(Carbon::parse($start))) {
                                        return new HtmlString(
                                            '<div style="padding:12px 14px;border-radius:12px;border:1px solid rgba(239,68,68,0.45);background:rgba(239,68,68,0.1);color:#ef4444;font-size:13px;font-weight:600;">' .
                                            '⚠️ Waktu selesai sewa harus lebih besar dari waktu mulai sewa.' .
                                            '</div>'
                                        );
                                    }
                                } catch (\Throwable) {
                                    return new HtmlString('');
                                }

                                $service = app(CarAvailabilityService::class);
                                $conflicts = $service->getConflictingBookings($carId, $start, $end, $record?->id);

                                if ($conflicts->isNotEmpty()) {
                                    $msg = e($service->formatConflictMessage($conflicts));

                                    return new HtmlString(
                                        '<div style="padding:12px 14px;border-radius:12px;border:1px solid rgba(239,68,68,0.5);background:rgba(239,68,68,0.12);color:#ef4444;font-size:13px;line-height:1.5;">' .
                                        '<strong style="display:block;margin-bottom:2px;">⚠️ Peringatan: Mobil Sudah Di-booking di Tanggal &amp; Jam Tersebut!</strong>' .
                                        '<span>' . $msg . '</span>' .
                                        '</div>'
                                    );
                                }

                                return new HtmlString(
                                    '<div style="padding:10px 14px;border-radius:12px;border:1px solid rgba(16,185,129,0.45);background:rgba(16,185,129,0.12);color:#10b981;font-size:13px;font-weight:600;">' .
                                    '✓ Mobil tersedia pada tanggal dan jam yang dipilih.' .
                                    '</div>'
                                );
                            }),

                        TextInput::make('pickup_location')
                            ->label('Lokasi Pengambilan')
                            ->placeholder('Contoh: Kantor Rental / Bandara / Alamat Rumah'),

                        TextInput::make('return_location')
                            ->label('Lokasi Pengembalian')
                            ->placeholder('Contoh: Kantor Rental / Bandara'),
                    ])
                    ->columns(2),

                Section::make('Rincian Biaya & Status')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('total_days')
                            ->label('Durasi (Hari)')
                            ->helperText('Otomatis dihitung dari Waktu Mulai & Selesai Sewa.')
                            ->numeric()
                            ->default(1)
                            ->disabled()
                            ->dehydrated()
                            ->required(),

                        TextInput::make('price_per_day')
                            ->label('Harga Mobil / Hari')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),

                        TextInput::make('driver_fee')
                            ->label('Biaya Sopir')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0),

                        TextInput::make('subtotal')
                            ->label('Subtotal Sewa')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),

                        TextInput::make('deposit_amount')
                            ->label('Jaminan / Security Deposit')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0),

                        TextInput::make('late_fee_amount')
                            ->label('Denda / Biaya Tambahan')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $get, callable $set): void {
                                $total = (float) ($get('subtotal') ?? 0)
                                    + (float) ($get('deposit_amount') ?? 0)
                                    + (float) ($state ?? 0);
                                $set('total_amount', $total);
                            }),

                        TextInput::make('total_amount')
                            ->label('Total Pembayaran')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),

                        Select::make('status')
                            ->label('Status Pemesanan')
                            ->options([
                                'pending' => 'Pending (Menunggu Persetujuan)',
                                'approved' => 'Approved (Disetujui)',
                                'ongoing' => 'Ongoing (Sedang Berjalan)',
                                'completed' => 'Completed (Selesai)',
                                'rejected' => 'Rejected (Ditolak)',
                                'canceled' => 'Canceled (Dibatalkan)',
                            ])
                            ->default('pending')
                            ->required(),

                        Select::make('payment_status')
                            ->label('Status Pembayaran')
                            ->options([
                                'unpaid' => 'Belum Bayar (Unpaid)',
                                'partial' => 'Sebagian / DP (Partial)',
                                'paid' => 'Lunas (Paid)',
                                'refunded' => 'Dikembalikan (Refunded)',
                            ])
                            ->default('unpaid')
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set): void {
                                if ($state !== 'partial') {
                                    $set('dp_amount', 0);
                                }
                            }),

                        TextInput::make('dp_amount')
                            ->label('Nominal DP Dibayar')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0)
                            ->minValue(1)
                            ->live(onBlur: true)
                            ->visible(fn (callable $get): bool => $get('payment_status') === 'partial')
                            ->required(fn (callable $get): bool => $get('payment_status') === 'partial')
                            ->helperText(function (callable $get): string {
                                $total = (float) ($get('total_amount') ?? 0);
                                $dp = (float) ($get('dp_amount') ?? 0);
                                $sisa = max(0, $total - $dp);

                                return 'Sisa pelunasan: Rp ' . number_format($sisa, 0, ',', '.');
                            })
                            ->columnSpan(3),

                        Textarea::make('notes')
                            ->label('Catatan Khusus')
                            ->columnSpanFull(),
                    ])
                    ->columns(3),
            ]);
    }
}
