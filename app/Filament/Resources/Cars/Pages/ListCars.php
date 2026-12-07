<?php

namespace App\Filament\Resources\Cars\Pages;

use App\Filament\Concerns\HasTableViewToggle;
use App\Filament\Resources\Cars\CarResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCars extends ListRecords
{
    use HasTableViewToggle;

    protected static string $resource = CarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...$this->getTableViewToggleActions(),
            CreateAction::make(),
        ];
    }
}
