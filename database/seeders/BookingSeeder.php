<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $cars = Car::all()->keyBy('slug');
        if ($cars->isEmpty()) {
            $this->command?->warn('Data mobil belum ada. Jalankan DemoDataSeeder terlebih dahulu.');
            return;
        }

        $admin = User::where('email', 'admin@sewamobil.com')->first() ?? User::first();
        $drivers = User::role('driver')->get();
        $driver1 = $drivers->get(0);
        $driver2 = $drivers->get(1) ?? $driver1;

        $now = Carbon::now();

        $bookingsData = [
            // =================================================================
            // 1. SEDANG BERJALAN (ONGOING) — 3 Transaksi (termasuk 1 Overtime)
            // =================================================================
            [
                'booking_code' => 'BOOK-ONG001',
                'car_slug' => 'toyota-innova-zenix-hybrid-q-cvt',
                'rental_type' => 'with_driver',
                'driver_id' => $driver1?->id,
                'customer_name' => 'Hendra Wijaya',
                'customer_email' => 'hendra.wijaya@gmail.com',
                'customer_phone' => '081234509811',
                'customer_identity_number' => '3573011204880001',
                'customer_address' => 'Jl. Ijen No. 45, Klojen, Malang',
                'start_date' => $now->copy()->subDays(1)->toDateString(),
                'end_date' => $now->copy()->addDays(2)->toDateString(),
                'total_days' => 3,
                'deposit_amount' => 500000,
                'late_fee_amount' => 0,
                'status' => 'ongoing',
                'payment_status' => 'paid',
                'pickup_location' => 'Bandara Abdul Rachman Saleh, Malang',
                'return_location' => 'Hotel Tugu Malang',
                'notes' => 'Perjalanan dinas korporat 3 hari.',
                'payment_method' => 'transfer',
                'payment_record_status' => 'success',
                'timestamp' => $now->copy()->subDays(2),
            ],
            [
                'booking_code' => 'BOOK-ONG002',
                'car_slug' => 'honda-brio-rs-cvt',
                'rental_type' => 'self_drive',
                'driver_id' => null,
                'customer_name' => 'Nadia Kusuma',
                'customer_email' => 'nadia.kusuma@gmail.com',
                'customer_phone' => '085678901234',
                'customer_identity_number' => '3573045609950004',
                'customer_address' => 'Jl. Soekarno Hatta No. 18, Lowokwaru, Malang',
                'start_date' => $now->copy()->subDays(1)->toDateString(),
                'end_date' => $now->copy()->addDays(1)->toDateString(),
                'total_days' => 2,
                'deposit_amount' => 300000,
                'late_fee_amount' => 0,
                'status' => 'ongoing',
                'payment_status' => 'paid',
                'pickup_location' => 'Kantor Utama Motive Malang',
                'return_location' => 'Kantor Utama Motive Malang',
                'notes' => 'Lepas kunci keliling kota Batu & Malang.',
                'payment_method' => 'midtrans',
                'payment_record_status' => 'success',
                'timestamp' => $now->copy()->subDays(1),
            ],
            [
                'booking_code' => 'BOOK-ONG003',
                'car_slug' => 'toyota-avanza-13-g-mt',
                'rental_type' => 'self_drive',
                'driver_id' => null,
                'customer_name' => 'Dimas Pratama',
                'customer_email' => 'dimas.pratama@gmail.com',
                'customer_phone' => '081398765432',
                'customer_identity_number' => '3573021807910002',
                'customer_address' => 'Jl. Borobudur No. 12, Blimbing, Malang',
                'start_date' => $now->copy()->subDays(4)->toDateString(),
                'end_date' => $now->copy()->subDays(1)->toDateString(), // Overtime!
                'total_days' => 3,
                'deposit_amount' => 300000,
                'late_fee_amount' => 160000,
                'status' => 'ongoing',
                'payment_status' => 'partial',
                'pickup_location' => 'Stasiun Malang Kota Baru',
                'return_location' => 'Kantor Utama Motive Malang',
                'notes' => 'Penyewa menginfokan perpanjangan mendadak (Overtime).',
                'payment_method' => 'transfer',
                'payment_record_status' => 'success',
                'timestamp' => $now->copy()->subDays(4),
            ],

            // =================================================================
            // 2. SUDAH DI-BOOKING / TERJADWAL (APPROVED & PENDING) — 4 Transaksi
            // =================================================================
            [
                'booking_code' => 'BOOK-APR001',
                'car_slug' => 'toyota-alphard-25-hev-cvt',
                'rental_type' => 'with_driver',
                'driver_id' => $driver2?->id,
                'customer_name' => 'PT Nusantara Energi (Bpk. Surya)',
                'customer_email' => 'surya@nusantaraenergi.co.id',
                'customer_phone' => '081122334455',
                'customer_identity_number' => '3174011005800009',
                'customer_address' => 'Jl. Jenderal Sudirman Kav. 52, Jakarta',
                'start_date' => $now->copy()->addDays(2)->toDateString(),
                'end_date' => $now->copy()->addDays(4)->toDateString(),
                'total_days' => 2,
                'deposit_amount' => 1000000,
                'late_fee_amount' => 0,
                'status' => 'approved',
                'payment_status' => 'paid',
                'pickup_location' => 'Bandara Juanda Surabaya (VIP)',
                'return_location' => 'Bandara Juanda Surabaya (VIP)',
                'notes' => 'Penjemputan tamu VIP direksi, wajib unit bersih & wangi.',
                'payment_method' => 'transfer',
                'payment_record_status' => 'success',
                'timestamp' => $now->copy()->subHours(10),
            ],
            [
                'booking_code' => 'BOOK-APR002',
                'car_slug' => 'mitsubishi-xpander-ultimate-cvt',
                'rental_type' => 'self_drive',
                'driver_id' => null,
                'customer_name' => 'Rina Marlina',
                'customer_email' => 'rina.marlina@yahoo.com',
                'customer_phone' => '082144556677',
                'customer_identity_number' => '3578054408930003',
                'customer_address' => 'Perum Araya Blok C-12, Malang',
                'start_date' => $now->copy()->addDays(3)->toDateString(),
                'end_date' => $now->copy()->addDays(6)->toDateString(),
                'total_days' => 3,
                'deposit_amount' => 400000,
                'late_fee_amount' => 0,
                'status' => 'approved',
                'payment_status' => 'partial',
                'pickup_location' => 'Kantor Utama Motive Malang',
                'return_location' => 'Kantor Utama Motive Malang',
                'notes' => 'DP 50% sudah masuk, pelunasan saat serah terima kunci.',
                'payment_method' => 'transfer',
                'payment_record_status' => 'success',
                'timestamp' => $now->copy()->subHours(6),
            ],
            [
                'booking_code' => 'BOOK-PND001',
                'car_slug' => 'toyota-fortuner-28-vrz-gr-sport-at',
                'rental_type' => 'with_driver',
                'driver_id' => $driver1?->id,
                'customer_name' => 'Arif Budiman',
                'customer_email' => 'arif.budiman@gmail.com',
                'customer_phone' => '081988776655',
                'customer_identity_number' => '3573032101890005',
                'customer_address' => 'Jl. Dieng Raya No. 88, Sukun, Malang',
                'start_date' => $now->copy()->addDays(1)->toDateString(),
                'end_date' => $now->copy()->addDays(3)->toDateString(),
                'total_days' => 2,
                'deposit_amount' => 500000,
                'late_fee_amount' => 0,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'pickup_location' => 'Hotel Grand Mercure Malang',
                'return_location' => 'Hotel Grand Mercure Malang',
                'notes' => 'Wisata Bromo & Batu — menunggu verifikasi bukti transfer.',
                'payment_method' => 'transfer',
                'payment_record_status' => 'pending',
                'timestamp' => $now->copy()->subHours(2),
            ],
            [
                'booking_code' => 'BOOK-PND002',
                'car_slug' => 'hyundai-ioniq-5-signature-long-range',
                'rental_type' => 'self_drive',
                'driver_id' => null,
                'customer_name' => 'Kevin Gunawan',
                'customer_email' => 'kevin.g@startup.id',
                'customer_phone' => '081766554433',
                'customer_identity_number' => '3173061503970007',
                'customer_address' => 'Jl. Raya Tidar No. 22, Malang',
                'start_date' => $now->copy()->addDays(4)->toDateString(),
                'end_date' => $now->copy()->addDays(6)->toDateString(),
                'total_days' => 2,
                'deposit_amount' => 1000000,
                'late_fee_amount' => 0,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'pickup_location' => 'Kantor Utama Motive Malang',
                'return_location' => 'Kantor Utama Motive Malang',
                'notes' => 'Test experience mobil listrik — bukti transfer baru diupload.',
                'payment_method' => 'transfer',
                'payment_record_status' => 'pending',
                'timestamp' => $now->copy()->subMinutes(45),
            ],

            // =================================================================
            // 3. SUDAH SELESAI (COMPLETED) — 8 Transaksi (6 Bulan Terakhir)
            // =================================================================
            [
                'booking_code' => 'BOOK-CMP001',
                'car_slug' => 'mitsubishi-pajero-sport-dakar-4x2-at',
                'rental_type' => 'with_driver',
                'driver_id' => $driver1?->id,
                'customer_name' => 'Dr. Bambang Sutrisno',
                'customer_email' => 'bambang.s@rsud.go.id',
                'customer_phone' => '081230001122',
                'customer_identity_number' => '3573010101750001',
                'customer_address' => 'Jl. Bandung No. 10, Klojen, Malang',
                'start_date' => $now->copy()->subDays(10)->toDateString(),
                'end_date' => $now->copy()->subDays(7)->toDateString(),
                'total_days' => 3,
                'deposit_amount' => 500000,
                'late_fee_amount' => 0,
                'status' => 'completed',
                'payment_status' => 'paid',
                'pickup_location' => 'Kantor Utama Motive Malang',
                'return_location' => 'Kantor Utama Motive Malang',
                'notes' => 'Selesai tepat waktu, kondisi unit sangat baik.',
                'payment_method' => 'transfer',
                'payment_record_status' => 'success',
                'timestamp' => $now->copy()->subDays(10),
            ],
            [
                'booking_code' => 'BOOK-CMP002',
                'car_slug' => 'toyota-alphard-25-hev-cvt',
                'rental_type' => 'with_driver',
                'driver_id' => $driver2?->id,
                'customer_name' => 'Dewi Kartika (Wedding EO)',
                'customer_email' => 'dewi@kartikaeo.com',
                'customer_phone' => '081333444555',
                'customer_identity_number' => '3573055504900002',
                'customer_address' => 'Jl. Kawi Atas No. 31, Malang',
                'start_date' => $now->copy()->subMonth()->startOfMonth()->addDays(5)->toDateString(),
                'end_date' => $now->copy()->subMonth()->startOfMonth()->addDays(7)->toDateString(),
                'total_days' => 2,
                'deposit_amount' => 1000000,
                'late_fee_amount' => 0,
                'status' => 'completed',
                'payment_status' => 'paid',
                'pickup_location' => 'Hotel Shalimar Malang',
                'return_location' => 'Hotel Shalimar Malang',
                'notes' => 'Mobil pengantin + dekorasi pita.',
                'payment_method' => 'transfer',
                'payment_record_status' => 'success',
                'timestamp' => $now->copy()->subMonth()->startOfMonth()->addDays(5),
            ],
            [
                'booking_code' => 'BOOK-CMP003',
                'car_slug' => 'toyota-fortuner-28-vrz-gr-sport-at',
                'rental_type' => 'self_drive',
                'driver_id' => null,
                'customer_name' => 'Fajar Nugroho',
                'customer_email' => 'fajar.n@gmail.com',
                'customer_phone' => '081555666777',
                'customer_identity_number' => '3573022209870006',
                'customer_address' => 'Jl. Sulfat Agung No. 7, Malang',
                'start_date' => $now->copy()->subMonth()->startOfMonth()->addDays(14)->toDateString(),
                'end_date' => $now->copy()->subMonth()->startOfMonth()->addDays(18)->toDateString(),
                'total_days' => 4,
                'deposit_amount' => 500000,
                'late_fee_amount' => 90000,
                'status' => 'completed',
                'payment_status' => 'paid',
                'pickup_location' => 'Kantor Utama Motive Malang',
                'return_location' => 'Kantor Utama Motive Malang',
                'notes' => 'Terlambat 1 jam saat pengembalian, denda lunas tunai.',
                'payment_method' => 'midtrans',
                'payment_record_status' => 'success',
                'timestamp' => $now->copy()->subMonth()->startOfMonth()->addDays(14),
            ],
            [
                'booking_code' => 'BOOK-CMP004',
                'car_slug' => 'hyundai-ioniq-5-signature-long-range',
                'rental_type' => 'with_driver',
                'driver_id' => $driver1?->id,
                'customer_name' => 'Clarissa Tan',
                'customer_email' => 'clarissa.tan@gmail.com',
                'customer_phone' => '081888999000',
                'customer_identity_number' => '3578016011940008',
                'customer_address' => 'Citraland Surabaya Barat',
                'start_date' => $now->copy()->subMonths(2)->startOfMonth()->addDays(8)->toDateString(),
                'end_date' => $now->copy()->subMonths(2)->startOfMonth()->addDays(11)->toDateString(),
                'total_days' => 3,
                'deposit_amount' => 1000000,
                'late_fee_amount' => 0,
                'status' => 'completed',
                'payment_status' => 'paid',
                'pickup_location' => 'Bandara Juanda Surabaya',
                'return_location' => 'Bandara Juanda Surabaya',
                'notes' => 'Trip eksekutif Surabaya – Malang.',
                'payment_method' => 'xendit',
                'payment_record_status' => 'success',
                'timestamp' => $now->copy()->subMonths(2)->startOfMonth()->addDays(8),
            ],
            [
                'booking_code' => 'BOOK-CMP005',
                'car_slug' => 'toyota-innova-zenix-hybrid-q-cvt',
                'rental_type' => 'with_driver',
                'driver_id' => $driver2?->id,
                'customer_name' => 'Bagus Setiawan',
                'customer_email' => 'bagus.setiawan@gmail.com',
                'customer_phone' => '081211223344',
                'customer_identity_number' => '3573041103860004',
                'customer_address' => 'Jl. Veteran No. 19, Malang',
                'start_date' => $now->copy()->subMonths(2)->startOfMonth()->addDays(19)->toDateString(),
                'end_date' => $now->copy()->subMonths(2)->startOfMonth()->addDays(23)->toDateString(),
                'total_days' => 4,
                'deposit_amount' => 500000,
                'late_fee_amount' => 0,
                'status' => 'completed',
                'payment_status' => 'paid',
                'pickup_location' => 'Stasiun Malang',
                'return_location' => 'Stasiun Malang',
                'notes' => 'Liburan keluarga besar ke Batu.',
                'payment_method' => 'transfer',
                'payment_record_status' => 'success',
                'timestamp' => $now->copy()->subMonths(2)->startOfMonth()->addDays(19),
            ],
            [
                'booking_code' => 'BOOK-CMP006',
                'car_slug' => 'mitsubishi-xpander-ultimate-cvt',
                'rental_type' => 'self_drive',
                'driver_id' => null,
                'customer_name' => 'Siti Rahmawati',
                'customer_email' => 'siti.rahma@gmail.com',
                'customer_phone' => '085233445566',
                'customer_identity_number' => '3573054806920001',
                'customer_address' => 'Jl. Sawojajar Raya Blok G-5, Malang',
                'start_date' => $now->copy()->subMonths(3)->startOfMonth()->addDays(10)->toDateString(),
                'end_date' => $now->copy()->subMonths(3)->startOfMonth()->addDays(15)->toDateString(),
                'total_days' => 5,
                'deposit_amount' => 400000,
                'late_fee_amount' => 0,
                'status' => 'completed',
                'payment_status' => 'paid',
                'pickup_location' => 'Kantor Utama Motive Malang',
                'return_location' => 'Kantor Utama Motive Malang',
                'notes' => 'Mudik luar kota, kondisi unit mulus.',
                'payment_method' => 'transfer',
                'payment_record_status' => 'success',
                'timestamp' => $now->copy()->subMonths(3)->startOfMonth()->addDays(10),
            ],
            [
                'booking_code' => 'BOOK-CMP007',
                'car_slug' => 'mitsubishi-pajero-sport-dakar-4x2-at',
                'rental_type' => 'with_driver',
                'driver_id' => $driver1?->id,
                'customer_name' => 'Reza Mahendra',
                'customer_email' => 'reza.mahendra@gmail.com',
                'customer_phone' => '081344556677',
                'customer_identity_number' => '3573011708850003',
                'customer_address' => 'Jl. Raya Langsep No. 5, Malang',
                'start_date' => $now->copy()->subMonths(4)->startOfMonth()->addDays(12)->toDateString(),
                'end_date' => $now->copy()->subMonths(4)->startOfMonth()->addDays(15)->toDateString(),
                'total_days' => 3,
                'deposit_amount' => 500000,
                'late_fee_amount' => 0,
                'status' => 'completed',
                'payment_status' => 'paid',
                'pickup_location' => 'Kantor Utama Motive Malang',
                'return_location' => 'Kantor Utama Motive Malang',
                'notes' => 'Survey proyek luar kota.',
                'payment_method' => 'cash',
                'payment_record_status' => 'success',
                'timestamp' => $now->copy()->subMonths(4)->startOfMonth()->addDays(12),
            ],
            [
                'booking_code' => 'BOOK-CMP008',
                'car_slug' => 'toyota-avanza-13-g-mt',
                'rental_type' => 'self_drive',
                'driver_id' => null,
                'customer_name' => 'Yusuf Hidayat',
                'customer_email' => 'yusuf.h@gmail.com',
                'customer_phone' => '081900112233',
                'customer_identity_number' => '3573030902900005',
                'customer_address' => 'Jl. Gadang Bumiayu No. 14, Malang',
                'start_date' => $now->copy()->subMonths(5)->startOfMonth()->addDays(7)->toDateString(),
                'end_date' => $now->copy()->subMonths(5)->startOfMonth()->addDays(12)->toDateString(),
                'total_days' => 5,
                'deposit_amount' => 300000,
                'late_fee_amount' => 0,
                'status' => 'completed',
                'payment_status' => 'paid',
                'pickup_location' => 'Kantor Utama Motive Malang',
                'return_location' => 'Kantor Utama Motive Malang',
                'notes' => 'Sewa mingguan keluarga.',
                'payment_method' => 'transfer',
                'payment_record_status' => 'success',
                'timestamp' => $now->copy()->subMonths(5)->startOfMonth()->addDays(7),
            ],
        ];

        // Reset availability semua mobil dulu, lalu tandai mobil yg ongoing sebagai tidak tersedia
        Car::query()->update(['is_available' => true]);

        foreach ($bookingsData as $item) {
            $car = $cars->get($item['car_slug']) ?? $cars->first();
            $pricePerDay = (float) $car->price_per_day;
            $driverFee = $item['rental_type'] === 'with_driver'
                ? (float) $car->driver_price_per_day * $item['total_days']
                : 0;
            $subtotal = $pricePerDay * $item['total_days'];
            $lateFee = (float) $item['late_fee_amount'];
            $totalAmount = $subtotal + $driverFee + $lateFee;

            $createdAt = $item['timestamp'];

            $booking = Booking::updateOrCreate(
                ['booking_code' => $item['booking_code']],
                [
                    'car_id' => $car->id,
                    'approved_by' => in_array($item['status'], ['approved', 'ongoing', 'completed']) ? $admin?->id : null,
                    'driver_id' => $item['driver_id'],
                    'rental_type' => $item['rental_type'],
                    'customer_name' => $item['customer_name'],
                    'customer_email' => $item['customer_email'],
                    'customer_phone' => $item['customer_phone'],
                    'customer_identity_number' => $item['customer_identity_number'],
                    'customer_address' => $item['customer_address'],
                    'start_date' => $item['start_date'],
                    'end_date' => $item['end_date'],
                    'actual_return_datetime' => $item['status'] === 'completed'
                        ? Carbon::parse($item['end_date'])->setTime(17, 0)
                        : null,
                    'total_days' => $item['total_days'],
                    'price_per_day' => $pricePerDay,
                    'driver_fee' => $driverFee,
                    'subtotal' => $subtotal,
                    'deposit_amount' => $item['deposit_amount'],
                    'late_fee_amount' => $lateFee,
                    'total_amount' => $totalAmount,
                    'status' => $item['status'],
                    'payment_status' => $item['payment_status'],
                    'pickup_location' => $item['pickup_location'],
                    'return_location' => $item['return_location'],
                    'notes' => $item['notes'],
                ]
            );

            $booking->timestamps = false;
            $booking->forceFill([
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ])->save();

            // Tandai mobil yang sedang ongoing agar status di katalog akurat
            if ($item['status'] === 'ongoing') {
                $car->update(['is_available' => false]);
            }

            // Buat record pembayaran terkait
            $paidAmount = match ($item['payment_status']) {
                'partial' => round($totalAmount * 0.5),
                default => $totalAmount,
            };

            $paymentCode = 'PAY-' . str_replace('BOOK-', '', $item['booking_code']);
            $payment = Payment::updateOrCreate(
                ['payment_code' => $paymentCode],
                [
                    'booking_id' => $booking->id,
                    'payment_method' => $item['payment_method'],
                    'verified_by' => $item['payment_record_status'] === 'success' ? $admin?->id : null,
                    'transaction_id' => 'TRX-' . strtoupper(substr(md5($paymentCode), 0, 10)),
                    'amount' => $paidAmount,
                    'status' => $item['payment_record_status'],
                ]
            );

            $payment->timestamps = false;
            $payment->forceFill([
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ])->save();
        }
    }
}
