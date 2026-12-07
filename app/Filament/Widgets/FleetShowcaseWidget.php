<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Cars\CarResource;
use App\Models\Brand;
use App\Models\Car;
use Filament\Widgets\Widget;
use Illuminate\Contracts\View\View;

class FleetShowcaseWidget extends Widget
{
    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = 'full';

    protected string $view = 'filament.widgets.fleet-showcase-widget';

    public function placeholder(): View
    {
        return view('filament.widgets.skeleton-fleet');
    }

    public string $selectedBrand = 'all';

    public string $search = '';

    public function selectBrand(string $brand): void
    {
        $this->selectedBrand = $brand;
    }

    public function getBrandsProperty()
    {
        return Brand::orderBy('name')->get();
    }

    public function getCarsProperty()
    {
        return Car::query()
            ->with(['brand', 'category'])
            ->when($this->selectedBrand !== 'all', function ($query) {
                $query->whereHas('brand', fn ($q) => $q->where('slug', $this->selectedBrand));
            })
            ->when(filled($this->search), function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                        ->orWhere('plate_number', 'like', "%{$this->search}%");
                });
            })
            ->latest()
            ->take(8)
            ->get();
    }

    public function getCreateCarUrlProperty(): string
    {
        return CarResource::getUrl('create');
    }

    public function getCarsIndexUrlProperty(): string
    {
        return CarResource::getUrl('index');
    }

    public function getEditCarUrl(Car $car): string
    {
        return CarResource::getUrl('edit', ['record' => $car]);
    }
}
