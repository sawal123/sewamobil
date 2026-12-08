<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Filament\Resources\Bookings\BookingResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBooking extends ViewRecord
{
    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('invoice')
                ->label('Invoice (JPG / PDF / Print)')
                ->icon('heroicon-o-document-text')
                ->color('warning')
                ->url(fn (): string => route('booking.invoice', ['booking_code' => $this->record->booking_code]))
                ->openUrlInNewTab(),
            EditAction::make(),
        ];
    }
}
