<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Bookings\BookingResource;
use App\Filament\Resources\Payments\PaymentResource;
use App\Models\Booking;
use App\Models\Payment;
use Filament\Widgets\Widget;

class OperationalAlertWidget extends Widget
{
    protected static ?int $sort = 4;

    protected static bool $isLazy = false;

    protected int | string | array $columnSpan = 'full';

    protected string $view = 'filament.widgets.operational-alert-widget';

    public function getOngoingBookingsProperty()
    {
        return Booking::with(['car', 'driver'])
            ->where('status', 'ongoing')
            ->orderBy('end_date')
            ->limit(5)
            ->get();
    }

    public function getUpcomingBookingsProperty()
    {
        return Booking::with(['car'])
            ->whereIn('status', ['approved', 'pending'])
            ->orderBy('start_date')
            ->limit(5)
            ->get();
    }

    public function getPendingPaymentsProperty()
    {
        return Payment::with(['booking.car'])
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();
    }

    public function getBookingUrl(Booking $booking): string
    {
        return BookingResource::getUrl('edit', ['record' => $booking]);
    }

    public function getPaymentUrl(Payment $payment): string
    {
        return PaymentResource::getUrl('edit', ['record' => $payment]);
    }
}
