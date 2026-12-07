<?php

namespace App\Livewire;

use App\Models\Booking;
use Livewire\Component;

class BookingTrack extends Component
{
    public string $query = '';

    public function search()
    {
        $this->validate([
            'query' => 'required|min:4',
        ]);

        $booking = Booking::where('booking_code', trim(strtoupper($this->query)))
            ->orWhere('customer_phone', trim($this->query))
            ->latest()
            ->first();

        if ($booking) {
            return redirect()->route('booking.detail', ['booking_code' => $booking->booking_code]);
        }

        session()->flash('error', 'Pesanan tidak ditemukan. Pastikan Anda memasukkan Kode Booking (contoh: BOOK-XXXXXX) atau Nomor HP yang benar.');
    }

    public function render()
    {
        return view('livewire.booking-track')
            ->layout('components.layouts.app', ['title' => 'Lacak Status Pemesanan Mobil']);
    }
}
