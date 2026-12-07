<?php

namespace App\Livewire;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\HeroBackground;
use App\Models\PromoBanner;
use App\Services\CarAvailabilityService;
use Carbon\Carbon;
use Livewire\Component;

class CarSearch extends Component
{
    public string $rental_type = 'self_drive'; // 'self_drive' or 'with_driver'
    public string $start_datetime = '';
    public string $end_datetime = '';
    public string $pickup_location = 'Kantor Rental Utama';
    
    // Filters
    public ?int $selected_brand = null;
    public ?int $selected_category = null;
    public ?string $selected_transmission = null;

    public function mount()
    {
        // Default rental: besok jam 09:00 s.d 3 hari kemudian jam 09:00
        $this->start_datetime = Carbon::tomorrow()->setTime(9, 0)->format('Y-m-d\TH:i');
        $this->end_datetime = Carbon::tomorrow()->addDays(2)->setTime(9, 0)->format('Y-m-d\TH:i');
    }

    public function updated($property)
    {
        // Auto validate or refresh search
        if ($property === 'start_datetime' || $property === 'end_datetime') {
            if (Carbon::parse($this->end_datetime)->lte(Carbon::parse($this->start_datetime))) {
                $this->end_datetime = Carbon::parse($this->start_datetime)->addDay()->format('Y-m-d\TH:i');
            }
        }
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

        $availableCars = $availabilityService->getAvailableCars(
            $this->start_datetime,
            $this->end_datetime,
            $filters
        );

        $brands = Brand::all();
        $categories = Category::all();

        $start = Carbon::parse($this->start_datetime);
        $end = Carbon::parse($this->end_datetime);
        $totalDays = (int) ceil(max(1, $start->diffInHours($end)) / 24);

        $promoBanner = PromoBanner::active()
            ->orderBy('sort_order')
            ->latest()
            ->first();

        $heroBackground = HeroBackground::active()
            ->orderBy('sort_order')
            ->latest()
            ->first();

        $galleries = Gallery::active()
            ->ordered()
            ->limit(12)
            ->get();

        return view('livewire.car-search', [
            'cars' => $availableCars->take(6),
            'totalAvailableCount' => $availableCars->count(),
            'brands' => $brands,
            'categories' => $categories,
            'totalDays' => $totalDays,
            'promoBanner' => $promoBanner,
            'heroBackground' => $heroBackground,
            'galleries' => $galleries,
        ])->layout('components.layouts.app', ['title' => 'Sewa Mobil Lepas Kunci & Dengan Sopir']);
    }
}
