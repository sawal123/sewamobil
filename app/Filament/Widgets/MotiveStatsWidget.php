<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MotiveStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        $totalCars = Car::count();
        $availableCars = Car::where('is_available', true)->where('is_active', true)->count();
        $ongoingCount = Booking::where('status', 'ongoing')->count();
        $approvedCount = Booking::where('status', 'approved')->count();

        $utilization = $totalCars > 0 ? round(($ongoingCount / $totalCars) * 100) : 0;

        $totalRevenue = Payment::where('status', 'success')->sum('amount');
        $monthlyRevenue = Payment::where('status', 'success')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('amount');

        $pendingPayments = Payment::where('status', 'pending')->count();
        $pendingBookings = Booking::where('status', 'pending')->count();

        return [
            Stat::make('Armada Siap Sewa', "{$availableCars} / {$totalCars} Unit")
                ->description("Utilisasi berjalan: {$utilization}% ({$ongoingCount} sedang disewa)")
                ->descriptionIcon('heroicon-m-truck')
                ->color('warning'),

            Stat::make('Booking Berjalan & Terjadwal', (string) ($ongoingCount + $approvedCount))
                ->description("{$ongoingCount} berjalan • {$approvedCount} terjadwal (approved)")
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),

            Stat::make('Pendapatan Terverifikasi', 'Rp ' . number_format((float) $totalRevenue, 0, ',', '.'))
                ->description('Bulan ini: Rp ' . number_format((float) $monthlyRevenue, 0, ',', '.'))
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Perlu Tindakan', (string) ($pendingPayments + $pendingBookings))
                ->description("{$pendingPayments} bayar pending • {$pendingBookings} booking pending")
                ->descriptionIcon('heroicon-m-bell-alert')
                ->color(($pendingPayments + $pendingBookings) > 0 ? 'danger' : 'gray'),
        ];
    }
}
