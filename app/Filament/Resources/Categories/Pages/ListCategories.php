<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Concerns\HasTableViewToggle;
use App\Filament\Resources\Categories\CategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategories extends ListRecords
{
    use HasTableViewToggle;

    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...$this->getTableViewToggleActions(),
            CreateAction::make(),
        ];
    }
}
