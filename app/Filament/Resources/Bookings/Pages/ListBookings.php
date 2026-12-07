<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Filament\Concerns\HasTableViewToggle;
use App\Filament\Resources\Bookings\BookingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBookings extends ListRecords
{
    use HasTableViewToggle;

    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...$this->getTableViewToggleActions(),
            CreateAction::make(),
        ];
    }
}
