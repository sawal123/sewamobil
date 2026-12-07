<?php

namespace App\Filament\Resources\Galleries\Pages;

use App\Filament\Concerns\HasTableViewToggle;
use App\Filament\Resources\Galleries\GalleryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGalleries extends ListRecords
{
    use HasTableViewToggle;

    protected static string $resource = GalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...$this->getTableViewToggleActions(),
            CreateAction::make(),
        ];
    }
}
