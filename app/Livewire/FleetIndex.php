<?php

namespace App\Livewire;

use App\Models\Brand;
use App\Models\Category;
use App\Services\CarAvailabilityService;
use Carbon\Carbon;
use Livewire\Component;

class FleetIndex extends Component
{
    public string $rental_type = 'self_drive';
    public string $start_datetime = '';
    public string $end_datetime = '';
    public string $pickup_location = 'Kantor Rental Utama';

    public string $search = '';
    public ?int $selected_brand = null;
    public ?int $selected_category = null;
    public ?string $selected_transmission = null;
    public string $sort_by = 'latest'; // latest, price_asc, price_desc

    public function mount(): void
    {
        $this->start_datetime = request()->query('start', Carbon::tomorrow()->setTime(9, 0)->format('Y-m-d\TH:i'));
        $this->end_datetime = request()->query('end', Carbon::tomorrow()->addDays(2)->setTime(9, 0)->format('Y-m-d\TH:i'));
        $this->rental_type = request()->query('rental_type', 'self_drive');
    }

    public function updated($property): void
    {
        if ($property === 'start_datetime' || $property === 'end_datetime') {
            if (filled($this->start_datetime) && filled($this->end_datetime)) {
                if (Carbon::parse($this->end_datetime)->lte(Carbon::parse($this->start_datetime))) {
                    $this->end_datetime = Carbon::parse($this->start_datetime)->addDay()->format('Y-m-d\TH:i');
                }
            }
        }
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->selected_brand = null;
        $this->selected_category = null;
        $this->selected_transmission = null;
        $this->sort_by = 'latest';
    }

    public function bookCar(int $carId)
    {
        return redirect()->route('booking.checkout', [
            'car' => $carId,
            'rental_type' => $this->rental_type,
            'start' => $this->start_datetime,
            'end' => $this->end_datetime,
            'pickup' => $this->pickup_location,
        ]);
    }

    public function render(CarAvailabilityService $availabilityService)
    {
        $filters = array_filter([
            'brand_id' => $this->selected_brand,
            'category_id' => $this->selected_category,
            'transmission' => $this->selected_transmission,
        ]);

        $cars = $availabilityService->getAvailableCars(
            $this->start_datetime,
            $this->end_datetime,
            $filters
        );

        if (filled($this->search)) {
            $needle = mb_strtolower($this->search);
            $cars = $cars->filter(function ($car) use ($needle): bool {
                return str_contains(mb_strtolower((string) $car->name), $needle)
                    || str_contains(mb_strtolower((string) $car->plate_number), $needle)
                    || str_contains(mb_strtolower((string) ($car->brand?->name ?? '')), $needle);
            })->values();
        }

        $cars = match ($this->sort_by) {
            'price_asc' => $cars->sortBy('price_per_day')->values(),
            'price_desc' => $cars->sortByDesc('price_per_day')->values(),
            default => $cars->sortByDesc('id')->values(),
        };

        $start = Carbon::parse($this->start_datetime);
        $end = Carbon::parse($this->end_datetime);
        $totalDays = (int) ceil(max(1, $start->diffInHours($end)) / 24);

        return view('livewire.fleet-index', [
            'cars' => $cars,
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'totalDays' => $totalDays,
        ])->layout('components.layouts.app', [
            'title' => 'Semua Armada Mobil Siap Sewa',
            'metaDescription' => 'Lihat daftar lengkap armada mobil sewa lepas kunci & dengan sopir di Motive.id. Filter berdasarkan brand, kategori, transmisi, dan tanggal ketersediaan.',
        ]);
    }
}
