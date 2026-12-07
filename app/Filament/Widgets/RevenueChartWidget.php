<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

class RevenueChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Tren Pendapatan 6 Bulan Terakhir';

    protected ?string $description = 'Akumulasi pembayaran sukses (Rp) per bulan';

    protected ?string $maxHeight = '280px';

    public function placeholder(): View
    {
        return view('filament.widgets.skeleton-chart');
    }

    protected function getData(): array
    {
        $labels = [];
        $totals = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $labels[] = $month->translatedFormat('M Y');

            $sum = Payment::where('status', 'success')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('amount');

            $totals[] = (float) $sum;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan (Rp)',
                    'data' => $totals,
                    'backgroundColor' => 'rgba(245, 158, 11, 0.85)',
                    'borderColor' => '#D97707',
                    'borderWidth' => 1,
                    'borderRadius' => 8,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
