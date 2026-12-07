<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Concerns\HasTableViewToggle;
use App\Filament\Resources\Payments\PaymentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPayments extends ListRecords
{
    use HasTableViewToggle;

    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...$this->getTableViewToggleActions(),
            CreateAction::make(),
        ];
    }
}
