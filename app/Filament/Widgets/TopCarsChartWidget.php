<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class TopCarsChartWidget extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Top Performa Unit (Omzet per Mobil)';

    protected ?string $description = 'Total nilai transaksi dari booking berjalan, terjadwal & selesai';

    protected ?string $maxHeight = '280px';

    public function placeholder(): View
    {
        return view('filament.widgets.skeleton-chart');
    }

    protected function getData(): array
    {
        $rows = Booking::query()
            ->select('cars.name as car_name', DB::raw('SUM(bookings.total_amount) as revenue'))
            ->join('cars', 'bookings.car_id', '=', 'cars.id')
            ->whereIn('bookings.status', ['approved', 'ongoing', 'completed'])
            ->groupBy('cars.id', 'cars.name')
            ->orderByDesc('revenue')
            ->limit(6)
            ->get();

        $labels = $rows->pluck('car_name')->map(fn ($name) => str($name)->limit(22)->toString())->toArray();
        $values = $rows->pluck('revenue')->map(fn ($v) => (float) $v)->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Omzet (Rp)',
                    'data' => $values,
                    'backgroundColor' => [
                        '#F59E0B',
                        '#D97707',
                        '#10B981',
                        '#3B82F6',
                        '#8B5CF6',
                        '#64748B',
                    ],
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

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => [
                'legend' => ['display' => false],
            ],
        ];
    }
}
