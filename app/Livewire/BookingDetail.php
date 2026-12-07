<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\Payment;
use App\Services\MidtransService;
use Livewire\Component;
use Livewire\WithFileUploads;

class BookingDetail extends Component
{
    use WithFileUploads;

    public Booking $booking;
    public ?Payment $payment = null;
    public $proof_upload;
    public ?string $snap_token = null;

    public function mount(string $booking_code, MidtransService $midtransService)
    {
        $this->booking = Booking::with(['car.brand', 'driver', 'payments'])->where('booking_code', $booking_code)->firstOrFail();
        $this->payment = $this->booking->payments()->latest()->first();

        // Jika payment method midtrans dan masih unpaid, buat Snap Token
        if ($this->payment && $this->payment->payment_method === 'midtrans' && $this->booking->payment_status === 'unpaid') {
            $this->snap_token = $midtransService->createSnapToken($this->booking, $this->payment);
        }
    }

    public function uploadPaymentProof()
    {
        $this->validate([
            'proof_upload' => 'required|image|max:3072',
        ]);

        $path = $this->proof_upload->store('payment_proofs', 'public');

        if ($this->payment) {
            $this->payment->update([
                'payment_proof' => $path,
                'status' => 'pending',
            ]);
        }

        session()->flash('success', 'Bukti transfer berhasil diunggah! Admin akan segera memverifikasi pesanan Anda.');
        $this->reset('proof_upload');
        $this->booking->refresh();
    }

    public function onPaymentSuccess()
    {
        // Callback saat Snap berhasil
        if ($this->payment) {
            $this->payment->update(['status' => 'success']);
        }
        $this->booking->update(['payment_status' => 'paid', 'status' => 'approved']);
        $this->booking->refresh();
        session()->flash('success', 'Pembayaran via Midtrans berhasil diverifikasi! Pemesanan Anda kini telah disetujui.');
    }

    public function render()
    {
        return view('livewire.booking-detail')
            ->layout('components.layouts.app', ['title' => 'E-Voucher Pemesanan ' . $this->booking->booking_code]);
    }
}
