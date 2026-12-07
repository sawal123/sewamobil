<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Car;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CarAvailabilityService
{
    /**
     * Ambil daftar booking aktif yang jadwalnya bertabrakan dengan rentang tanggal & jam yang dipilih.
     */
    public function getConflictingBookings(int $carId, $startDatetime, $endDatetime, ?int $excludeBookingId = null): Collection
    {
        if (empty($startDatetime) || empty($endDatetime)) {
            return collect();
        }

        try {
            $reqStart = Carbon::parse($startDatetime);
            $reqEnd = Carbon::parse($endDatetime);
        } catch (\Throwable) {
            return collect();
        }

        if ($reqEnd->lte($reqStart)) {
            return collect();
        }

        $query = Booking::where('car_id', $carId)
            ->whereIn('status', ['pending', 'approved', 'ongoing']);

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        return $query->orderBy('start_date')->get()->filter(function (Booking $booking) use ($reqStart, $reqEnd): bool {
            $bStart = $booking->start_date instanceof Carbon
                ? $booking->start_date->copy()
                : Carbon::parse($booking->start_date);

            $bEnd = $booking->end_date instanceof Carbon
                ? $booking->end_date->copy()
                : Carbon::parse($booking->end_date);

            // Jika record lama tersimpan tanpa jam (00:00:00), anggap berlaku hingga akhir hari (23:59:59)
            if ($bEnd->format('H:i:s') === '00:00:00') {
                $bEnd = $bEnd->endOfDay();
            }

            // Formula overlap ketat:
            // Bertabrakan jika booking mulai sebelum permintaan selesai DAN booking selesai setelah permintaan mulai
            return $bStart->lt($reqEnd) && $bEnd->gt($reqStart);
        })->values();
    }

    /**
     * Cek apakah mobil tertentu tersedia pada rentang tanggal & jam yang diminta.
     */
    public function isCarAvailable(int $carId, $startDatetime, $endDatetime, ?int $excludeBookingId = null): bool
    {
        return $this->getConflictingBookings($carId, $startDatetime, $endDatetime, $excludeBookingId)->isEmpty();
    }

    /**
     * Format pesan warning bentrok jadwal yang mudah dipahami user/admin.
     */
    public function formatConflictMessage(Collection $conflicts): string
    {
        $first = $conflicts->first();
        if (! $first) {
            return '';
        }

        $startLabel = $first->start_date?->format('d M Y H:i') ?? '-';
        $endLabel = $first->end_date?->format('d M Y H:i') ?? '-';
        $statusLabel = match ($first->status) {
            'ongoing' => 'Sedang Dipakai',
            'approved' => 'Sudah Disetujui',
            default => 'Menunggu Konfirmasi',
        };

        $extra = $conflicts->count() > 1 ? ' (+' . ($conflicts->count() - 1) . ' jadwal lainnya)' : '';

        return "Mobil sudah di-booking pada {$startLabel} s/d {$endLabel} ({$first->booking_code} • {$statusLabel}){$extra}. Silakan pilih tanggal/jam lain atau ganti unit mobil.";
    }

    /**
     * Dapatkan daftar mobil yang tersedia pada rentang waktu tertentu.
     */
    public function getAvailableCars($startDatetime, $endDatetime, array $filters = [])
    {
        $query = Car::with(['brand', 'category', 'features'])
            ->where('is_active', true);

        if (! empty($filters['brand_id'])) {
            $query->where('brand_id', $filters['brand_id']);
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (! empty($filters['transmission'])) {
            $query->where('transmission', $filters['transmission']);
        }

        if (! empty($filters['min_seat'])) {
            $query->where('seat', '>=', $filters['min_seat']);
        }

        return $query->get()->filter(
            fn (Car $car): bool => $this->isCarAvailable($car->id, $startDatetime, $endDatetime)
        )->values();
    }

    /**
     * Hitung rincian biaya sewa mobil.
     */
    public function calculatePricing(Car $car, $startDatetime, $endDatetime, string $rentalType = 'self_drive'): array
    {
        $start = Carbon::parse($startDatetime);
        $end = Carbon::parse($endDatetime);

        $hours = max(1, $start->diffInHours($end));
        $days = (int) ceil($hours / 24);
        if ($days < 1) {
            $days = 1;
        }

        $carPricePerDay = (float) $car->price_per_day;
        $driverPricePerDay = $rentalType === 'with_driver' ? (float) ($car->driver_price_per_day ?? 150000) : 0;

        $carSubtotal = $carPricePerDay * $days;
        $totalDriverFee = $driverPricePerDay * $days;
        $subtotal = $carSubtotal + $totalDriverFee;

        $depositAmount = $rentalType === 'self_drive' ? 500000 : 0;
        $totalAmount = $subtotal + $depositAmount;

        return [
            'total_hours' => $hours,
            'total_days' => $days,
            'price_per_day' => $carPricePerDay,
            'driver_price_per_day' => $driverPricePerDay,
            'car_subtotal' => $carSubtotal,
            'driver_fee' => $totalDriverFee,
            'subtotal' => $subtotal,
            'deposit_amount' => $depositAmount,
            'total_amount' => $totalAmount,
        ];
    }
}
