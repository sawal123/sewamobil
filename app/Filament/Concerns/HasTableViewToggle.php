<?php

namespace App\Filament\Concerns;

use Filament\Actions\Action;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Table;

trait HasTableViewToggle
{
    public string $viewMode = 'table';

    public function mountHasTableViewToggle(): void
    {
        $saved = session($this->getViewModeSessionKey(), 'table');
        $this->viewMode = in_array($saved, ['table', 'grid'], true) ? $saved : 'table';
    }

    protected function getViewModeSessionKey(): string
    {
        return 'filament_view_mode_' . static::class;
    }

    public function setViewMode(string $mode): void
    {
        if (! in_array($mode, ['table', 'grid'], true)) {
            return;
        }

        $this->viewMode = $mode;
        session([$this->getViewModeSessionKey() => $mode]);

        $this->table = $this->table($this->makeTable());
    }

    protected function getTableViewToggleActions(): array
    {
        return [
            Action::make('viewTable')
                ->label('Tabel')
                ->icon('heroicon-o-table-cells')
                ->color(fn (): string => $this->viewMode === 'table' ? 'primary' : 'gray')
                ->outlined(fn (): bool => $this->viewMode !== 'table')
                ->action(fn () => $this->setViewMode('table')),

            Action::make('viewGrid')
                ->label('Grid')
                ->icon('heroicon-o-squares-2x2')
                ->color(fn (): string => $this->viewMode === 'grid' ? 'primary' : 'gray')
                ->outlined(fn (): bool => $this->viewMode !== 'grid')
                ->action(fn () => $this->setViewMode('grid')),
        ];
    }

    public function table(Table $table): Table
    {
        $table = parent::table($table);

        if ($this->viewMode === 'grid') {
            $columns = array_values($table->getColumns());

            $table
                ->columns([
                    View::make('filament.tables.grid-card')
                        ->components($columns),
                ])
                ->contentGrid([
                    'md' => 2,
                    'xl' => 3,
                ]);
        }

        return $table;
    }
}
