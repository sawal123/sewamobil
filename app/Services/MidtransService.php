<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected string $serverKey;
    protected string $clientKey;
    protected bool $isProduction;
    protected string $snapApiUrl;

    public function __construct()
    {
        $this->serverKey = config('services.midtrans.server_key', '');
        $this->clientKey = config('services.midtrans.client_key', '');
        $this->isProduction = (bool) config('services.midtrans.is_production', false);

        $this->snapApiUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    /**
     * Buat Snap Token untuk transaksi Midtrans.
     */
    public function createSnapToken(Booking $booking, Payment $payment): ?string
    {
        // Jika server key belum diatur, return dummy/mock token untuk sandbox
        if (empty($this->serverKey) || str_starts_with($this->serverKey, 'SB-Mid-server-demo')) {
            Log::info("Midtrans Sandbox Mock: Token generated for {$payment->payment_code}");
            return 'demo-snap-token-' . $payment->payment_code;
        }

        $items = [
            [
                'id' => 'CAR-' . $booking->car_id,
                'price' => (int) $booking->subtotal,
                'quantity' => 1,
                'name' => 'Sewa ' . substr($booking->car->name, 0, 40),
            ]
        ];

        if ($booking->driver_fee > 0) {
            $items[] = [
                'id' => 'DRIVER-FEE',
                'price' => (int) $booking->driver_fee,
                'quantity' => 1,
                'name' => 'Jasa Driver (' . $booking->total_days . ' Hari)',
            ];
        }

        if ($booking->deposit_amount > 0) {
            $items[] = [
                'id' => 'DEPOSIT-SECURITY',
                'price' => (int) $booking->deposit_amount,
                'quantity' => 1,
                'name' => 'Deposit Jaminan (Refundable)',
            ];
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $payment->payment_code,
                'gross_amount' => (int) $payment->amount,
            ],
            'customer_details' => [
                'first_name' => $booking->customer_name,
                'email' => $booking->customer_email,
                'phone' => $booking->customer_phone,
            ],
            'item_details' => $items,
        ];

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->post($this->snapApiUrl, $payload);

            if ($response->successful()) {
                $data = $response->json();
                return $data['token'] ?? null;
            }

            Log::error('Midtrans Snap Error:', $response->json());
            return null;
        } catch (\Exception $e) {
            Log::error('Midtrans Exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Verifikasi & Tangani Notifikasi Webhook dari Midtrans.
     */
    public function handleWebhook(array $notification): bool
    {
        $orderId = $notification['order_id'] ?? null;
        $statusCode = $notification['status_code'] ?? null;
        $grossAmount = $notification['gross_amount'] ?? null;
        $signatureKey = $notification['signature_key'] ?? null;
        $transactionStatus = $notification['transaction_status'] ?? null;
        $fraudStatus = $notification['fraud_status'] ?? null;

        if (!$orderId) {
            return false;
        }

        // Verifikasi Signature jika bukan demo
        if (!empty($this->serverKey) && !str_starts_with($this->serverKey, 'SB-Mid-server-demo')) {
            $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);
            if ($signatureKey !== $expectedSignature) {
                Log::warning("Midtrans Webhook: Signature Mismatch for {$orderId}");
                return false;
            }
        }

        $payment = Payment::with('booking')->where('payment_code', $orderId)->first();
        if (!$payment) {
            Log::warning("Midtrans Webhook: Payment not found for {$orderId}");
            return false;
        }

        $transactionId = $notification['transaction_id'] ?? null;
        $payment->transaction_id = $transactionId;

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'accept') {
                $payment->status = 'success';
                $payment->booking->update(['payment_status' => 'paid', 'status' => 'approved']);
            }
        } elseif ($transactionStatus === 'settlement') {
            $payment->status = 'success';
            $payment->booking->update(['payment_status' => 'paid', 'status' => 'approved']);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $payment->status = 'failed';
        } elseif ($transactionStatus === 'pending') {
            $payment->status = 'pending';
        }

        $payment->save();
        return true;
    }
}
