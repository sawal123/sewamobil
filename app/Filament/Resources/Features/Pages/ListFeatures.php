<?php

namespace App\Filament\Resources\Features\Pages;

use App\Filament\Concerns\HasTableViewToggle;
use App\Filament\Resources\Features\FeatureResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFeatures extends ListRecords
{
    use HasTableViewToggle;

    protected static string $resource = FeatureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...$this->getTableViewToggleActions(),
            CreateAction::make(),
        ];
    }
}
