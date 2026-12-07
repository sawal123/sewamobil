<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Concerns\HasTableViewToggle;
use App\Filament\Resources\Users\UserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    use HasTableViewToggle;

    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...$this->getTableViewToggleActions(),
            CreateAction::make(),
        ];
    }
}
