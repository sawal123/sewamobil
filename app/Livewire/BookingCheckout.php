<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Payment;
use App\Services\CarAvailabilityService;
use App\Services\MidtransService;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class BookingCheckout extends Component
{
    use WithFileUploads;

    public Car $car;
    public string $rental_type = 'self_drive';
    public string $start_datetime = '';
    public string $end_datetime = '';
    public string $pickup_location = '';
    public string $return_location = '';

    // Customer Form Data
    public string $customer_name = '';
    public string $customer_phone = '';
    public string $customer_email = '';
    public string $customer_identity_number = '';
    public string $customer_address = '';
    public $customer_identity_photo;
    public string $notes = '';

    // Payment Selection
    public string $payment_method = 'midtrans'; // 'midtrans' or 'transfer'

    protected function rules()
    {
        return [
            'start_datetime' => 'required|date',
            'end_datetime' => 'required|date|after:start_datetime',
            'customer_name' => 'required|min:3',
            'customer_phone' => 'required|min:10',
            'customer_email' => 'required|email',
            'customer_identity_number' => 'required|min:8',
            'customer_identity_photo' => 'nullable|image|max:3072',
            'pickup_location' => 'required',
            'return_location' => 'required',
        ];
    }

    public function updatedStartDatetime(): void
    {
        if (filled($this->start_datetime) && filled($this->end_datetime)) {
            if (Carbon::parse($this->end_datetime)->lte(Carbon::parse($this->start_datetime))) {
                $this->end_datetime = Carbon::parse($this->start_datetime)->addDay()->format('Y-m-d\TH:i');
            }
        }
    }

    public function mount(Car $car)
    {
        $this->car = $car;
        $this->rental_type = request()->query('rental_type', 'self_drive');
        $this->start_datetime = request()->query('start', Carbon::tomorrow()->setTime(9, 0)->format('Y-m-d\TH:i'));
        $this->end_datetime = request()->query('end', Carbon::tomorrow()->addDays(2)->setTime(9, 0)->format('Y-m-d\TH:i'));
        $this->pickup_location = request()->query('pickup', 'Kantor Rental Utama');
        $this->return_location = $this->pickup_location;
    }

    public function submitBooking(CarAvailabilityService $availabilityService, MidtransService $midtransService)
    {
        $this->validate();

        // 1. Validasi ketersediaan mobil lagi sebelum lock
        $conflicts = $availabilityService->getConflictingBookings($this->car->id, $this->start_datetime, $this->end_datetime);
        if ($conflicts->isNotEmpty()) {
            $this->addError('start_datetime', $availabilityService->formatConflictMessage($conflicts));
            return;
        }

        // 2. Hitung biaya
        $pricing = $availabilityService->calculatePricing(
            $this->car,
            $this->start_datetime,
            $this->end_datetime,
            $this->rental_type
        );

        // 3. Upload KTP / SIM jika ada
        $photoPath = null;
        if ($this->customer_identity_photo) {
            $photoPath = $this->customer_identity_photo->store('identities', 'public');
        }

        // 4. Generate Kode Booking Unik
        $bookingCode = 'BOOK-' . strtoupper(Str::random(6));

        // 5. Simpan Booking
        $booking = Booking::create([
            'booking_code' => $bookingCode,
            'car_id' => $this->car->id,
            'user_id' => auth()->id(),
            'rental_type' => $this->rental_type,
            'customer_name' => $this->customer_name,
            'customer_email' => $this->customer_email,
            'customer_phone' => $this->customer_phone,
            'customer_identity_number' => $this->customer_identity_number,
            'customer_identity_photo' => $photoPath,
            'customer_address' => $this->customer_address,
            'start_date' => $this->start_datetime,
            'end_date' => $this->end_datetime,
            'total_days' => $pricing['total_days'],
            'price_per_day' => $pricing['price_per_day'],
            'driver_fee' => $pricing['driver_fee'],
            'subtotal' => $pricing['subtotal'],
            'deposit_amount' => $pricing['deposit_amount'],
            'late_fee_amount' => 0,
            'total_amount' => $pricing['total_amount'],
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'pickup_location' => $this->pickup_location,
            'return_location' => $this->return_location,
            'notes' => $this->notes,
        ]);

        // 6. Buat Record Payment
        $paymentCode = 'PAY-' . strtoupper(Str::random(8));
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'payment_code' => $paymentCode,
            'payment_method' => $this->payment_method,
            'amount' => $pricing['total_amount'],
            'status' => 'pending',
        ]);

        return redirect()->route('booking.detail', ['booking_code' => $booking->booking_code]);
    }

    public function render(CarAvailabilityService $availabilityService)
    {
        $conflicts = $availabilityService->getConflictingBookings(
            $this->car->id,
            $this->start_datetime,
            $this->end_datetime
        );

        $pricing = $availabilityService->calculatePricing(
            $this->car,
            $this->start_datetime,
            $this->end_datetime,
            $this->rental_type
        );

        return view('livewire.booking-checkout', [
            'pricing' => $pricing,
            'conflicts' => $conflicts,
            'conflictMessage' => $conflicts->isNotEmpty()
                ? $availabilityService->formatConflictMessage($conflicts)
                : null,
        ])->layout('components.layouts.app', [
            'title' => 'Sewa ' . $this->car->name . ' Mulai Rp ' . number_format((float) $this->car->price_per_day, 0, ',', '.') . '/hari',
            'metaDescription' => 'Pesan ' . $this->car->name . ' (' . $this->car->year . ', ' . ucfirst((string) $this->car->transmission) . ', ' . $this->car->seat . ' kursi) lepas kunci atau dengan sopir. ' . str((string) $this->car->description)->limit(110),
            'ogImage' => $this->car->image ? asset('storage/' . $this->car->image) : null,
        ]);
    }
}
