<?php

namespace App\Filament\Resources\HeroBackgrounds;

use App\Filament\Resources\HeroBackgrounds\Pages\CreateHeroBackground;
use App\Filament\Resources\HeroBackgrounds\Pages\EditHeroBackground;
use App\Filament\Resources\HeroBackgrounds\Pages\ListHeroBackgrounds;
use App\Filament\Resources\HeroBackgrounds\Schemas\HeroBackgroundForm;
use App\Filament\Resources\HeroBackgrounds\Tables\HeroBackgroundsTable;
use App\Models\HeroBackground;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HeroBackgroundResource extends Resource
{
    protected static ?string $model = HeroBackground::class;

    protected static ?string $navigationLabel = 'Background Hero';

    protected static ?string $modelLabel = 'Background Hero';

    protected static ?string $pluralModelLabel = 'Background Hero';

    protected static string | \UnitEnum | null $navigationGroup = 'Konten & Promosi';

    protected static ?int $navigationSort = 2;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return HeroBackgroundForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HeroBackgroundsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHeroBackgrounds::route('/'),
            'create' => CreateHeroBackground::route('/create'),
            'edit' => EditHeroBackground::route('/{record}/edit'),
        ];
    }
}
