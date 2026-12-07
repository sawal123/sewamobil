<?php

namespace App\Filament\Resources\HeroBackgrounds\Pages;

use App\Filament\Concerns\HasTableViewToggle;
use App\Filament\Resources\HeroBackgrounds\HeroBackgroundResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHeroBackgrounds extends ListRecords
{
    use HasTableViewToggle;

    protected static string $resource = HeroBackgroundResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...$this->getTableViewToggleActions(),
            CreateAction::make(),
        ];
    }
}
