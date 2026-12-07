<?php

namespace App\Filament\Resources\HeroBackgrounds\Pages;

use App\Filament\Resources\HeroBackgrounds\HeroBackgroundResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHeroBackground extends EditRecord
{
    protected static string $resource = HeroBackgroundResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
