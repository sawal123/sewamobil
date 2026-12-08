<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Feedback Alert -->
    @if(session()->has('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200 flex items-center gap-2">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- E-Voucher Container -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden">
        <!-- Voucher Header -->
        <div class="bg-slate-900 text-white p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded bg-brand-500/20 text-brand-400 font-bold text-[10px] uppercase tracking-wider mb-2">
                    E-Voucher Pemesanan Mobil
                </span>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight">{{ $booking->booking_code }}</h1>
                <p class="text-xs text-slate-400 mt-1">Dibuat pada {{ $booking->created_at->format('d M Y, H:i') }} WIB</p>
            </div>

            <div class="flex flex-col sm:items-end gap-2">
                <div class="flex items-center gap-2">
                    <!-- Status Sewa -->
                    <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider
                        @if($booking->status === 'approved') bg-emerald-500 text-white
                        @elseif($booking->status === 'ongoing') bg-blue-500 text-white
                        @elseif($booking->status === 'completed') bg-purple-500 text-white
                        @elseif($booking->status === 'rejected' || $booking->status === 'canceled') bg-red-500 text-white
                        @else bg-amber-500 text-white @endif">
                        Status: {{ strtoupper($booking->status) }}
                    </span>

                    <!-- Status Bayar -->
                    <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider
                        @if($booking->payment_status === 'paid') bg-emerald-600 text-white
                        @elseif($booking->payment_status === 'partial') bg-amber-600 text-white
                        @else bg-rose-600 text-white @endif">
                        {{ $booking->payment_status === 'paid' ? 'Lunas' : ($booking->payment_status === 'partial' ? 'DP' : 'Belum Lunas') }}
                    </span>
                </div>

                <a
                    href="{{ route('booking.invoice', ['booking_code' => $booking->booking_code]) }}"
                    target="_blank"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-extrabold text-xs transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Invoice (JPG / PDF / Print)</span>
                </a>
            </div>
        </div>

        <!-- Voucher Body -->
        <div class="p-6 sm:p-8 space-y-8">
            <!-- 1. Detail Mobil & Waktu -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-50 p-6 rounded-2xl border border-slate-200/80">
                <div class="flex gap-4">
                    <div class="w-24 h-24 bg-white rounded-xl overflow-hidden border border-slate-200 flex items-center justify-center flex-shrink-0">
                        @if($booking->car->image)
                            <img src="{{ asset('storage/' . $booking->car->image) }}" class="w-full h-full object-cover">
                        @else
                            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        @endif
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase">{{ $booking->car->brand->name ?? 'Mobil' }}</span>
                        <h3 class="text-base font-extrabold text-slate-900 leading-snug">{{ $booking->car->name }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Plat: <span class="font-bold text-slate-800">{{ $booking->car->plate_number }}</span></p>
                        <span class="inline-block mt-2 px-2.5 py-0.5 rounded text-[10px] font-bold {{ $booking->rental_type === 'self_drive' ? 'bg-slate-200 text-slate-700' : 'bg-emerald-100 text-emerald-800' }}">
                            {{ $booking->rental_type === 'self_drive' ? 'Lepas Kunci' : 'Dengan Sopir' }}
                        </span>
                    </div>
                </div>

                <div class="space-y-2 text-xs border-t md:border-t-0 md:border-l border-slate-200 pt-4 md:pt-0 md:pl-6 flex flex-col justify-center">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Mulai Sewa:</span>
                        <strong class="text-slate-900">{{ $booking->start_date ? \Carbon\Carbon::parse($booking->start_date)->format('d M Y, H:i') : '-' }} WIB</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Selesai Sewa:</span>
                        <strong class="text-slate-900">{{ $booking->end_date ? \Carbon\Carbon::parse($booking->end_date)->format('d M Y, H:i') : '-' }} WIB</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Durasi:</span>
                        <strong class="text-brand-600 font-bold">{{ $booking->total_days }} Hari</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Titik Serah Terima:</span>
                        <strong class="text-slate-900 text-right">{{ $booking->pickup_location }}</strong>
                    </div>
                </div>
            </div>

            <!-- 2. Data Pelanggan -->
            <div>
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Informasi Penyewa</h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs bg-white p-4 rounded-xl border border-slate-200">
                    <div>
                        <span class="block text-slate-400 text-[10px]">Nama Penyewa</span>
                        <span class="font-bold text-slate-800">{{ $booking->customer_name }}</span>
                    </div>
                    <div>
                        <span class="block text-slate-400 text-[10px]">WhatsApp</span>
                        <span class="font-bold text-slate-800">{{ $booking->customer_phone }}</span>
                    </div>
                    <div>
                        <span class="block text-slate-400 text-[10px]">Email</span>
                        <span class="font-bold text-slate-800">{{ $booking->customer_email }}</span>
                    </div>
                    <div>
                        <span class="block text-slate-400 text-[10px]">Nomor KTP / SIM</span>
                        <span class="font-bold text-slate-800">{{ $booking->customer_identity_number }}</span>
                    </div>
                </div>
            </div>

            <!-- 3. Rincian Tagihan Biaya -->
            <div>
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Rincian Pembayaran</h3>
                <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 space-y-2 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Sewa Kendaraan ({{ $booking->total_days }} Hari)</span>
                        <span class="font-semibold text-slate-900">Rp {{ number_format($booking->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($booking->driver_fee > 0)
                        <div class="flex justify-between text-slate-600">
                            <span>Jasa Driver Tambahan</span>
                            <span class="font-semibold text-slate-900">Rp {{ number_format($booking->driver_fee, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if($booking->deposit_amount > 0)
                        <div class="flex justify-between text-amber-700">
                            <span>Deposit Jaminan (Akan dikembalikan setelah mobil selesai disewa)</span>
                            <span class="font-semibold">Rp {{ number_format($booking->deposit_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if($booking->late_fee_amount > 0)
                        <div class="flex justify-between text-red-600">
                            <span>Denda Keterlambatan / Biaya Tambahan</span>
                            <span class="font-semibold">Rp {{ number_format($booking->late_fee_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="pt-3 border-t border-slate-200 flex justify-between items-baseline text-sm font-black">
                        <span class="text-slate-900">Total Tagihan:</span>
                        <span class="text-xl text-brand-600">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- 4. Instruksi Pembayaran (Jika Belum Bayar) -->
            @if($booking->payment_status === 'unpaid')
                <div class="p-6 rounded-2xl bg-amber-50/70 border border-amber-200">
                    <div class="flex items-center gap-2 mb-3">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <h3 class="font-extrabold text-amber-900 text-sm">Menunggu Pembayaran</h3>
                    </div>

                    @if($payment && $payment->payment_method === 'midtrans')
                        <!-- Midtrans Online Pay -->
                        <div class="space-y-4">
                            <p class="text-xs text-amber-800">
                                Klik tombol di bawah untuk membayar instan dengan <strong>QRIS, Virtual Account BCA/Mandiri/BRI</strong> atau Kartu Kredit.
                            </p>
                            @if($snap_token)
                                <button 
                                    id="pay-button" 
                                    class="px-6 py-3.5 bg-brand-600 hover:bg-brand-700 text-white font-extrabold text-sm rounded-xl shadow-lg shadow-brand-600/30 transition flex items-center gap-2">
                                    <span>Bayar Sekarang (Midtrans Instant)</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </button>
                            @else
                                <div class="p-3 bg-white rounded-lg border border-amber-300 text-xs text-slate-700">
                                    Token Midtrans sedang disiapkan atau gateway dalam mode sandbox. Silakan konfirmasi juga via WhatsApp ke admin jika ingin transfer manual.
                                </div>
                            @endif
                        </div>
                    @else
                        <!-- Transfer Bank Manual -->
                        <div class="space-y-4">
                            <p class="text-xs text-slate-700">
                                Silakan transfer nominal tepat <strong>Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</strong> ke rekening resmi berikut:
                            </p>
                            <div class="bg-white p-4 rounded-xl border border-amber-200 text-xs space-y-1">
                                <span class="block text-slate-400 font-semibold text-[10px]">Bank Tujuan:</span>
                                <strong class="text-sm text-slate-900 font-extrabold">Bank Central Asia (BCA)</strong>
                                <div class="flex items-center gap-3 pt-1">
                                    <span class="text-slate-500">No. Rekening:</span>
                                    <span class="font-mono text-base font-bold text-brand-600">8820-1928-391</span>
                                </div>
                                <span class="text-slate-500 block">Atas Nama: <strong>PT RENTCAR MOBIL NUSANTARA</strong></span>
                            </div>

                            <!-- Upload Proof -->
                            <form wire:submit.prevent="uploadPaymentProof" class="mt-4 pt-4 border-t border-amber-200/80">
                                <label class="block text-xs font-bold text-slate-700 mb-2">Unggah Bukti Transfer:</label>
                                <div class="flex items-center gap-3">
                                    <input type="file" wire:model="proof_upload" class="text-xs text-slate-600 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-600 file:text-white hover:file:bg-brand-700">
                                    <button type="submit" class="px-4 py-2 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-slate-800 transition">
                                        Kirim Bukti
                                    </button>
                                </div>
                                @error('proof_upload') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                            </form>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Direct Contact WhatsApp -->
            <div class="pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 transition">
                    &larr; Kembali ke Beranda
                </a>

                @php
                    $waText = urlencode("Halo Admin RentCar.id, saya ingin konfirmasi pesanan sewa mobil.\nKode Booking: {$booking->booking_code}\nNama: {$booking->customer_name}\nUnit: {$booking->car->name}\nTotal: Rp " . number_format($booking->total_amount, 0, ',', '.'));
                @endphp
                <a href="https://wa.me/6281234567890?text={{ $waText }}" target="_blank" class="w-full sm:w-auto px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20 transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    Konfirmasi WhatsApp ke Operator
                </a>
            </div>
        </div>
    </div>
</div>

@if($snap_token)
    @push('scripts')
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const payButton = document.getElementById('pay-button');
                if (payButton) {
                    payButton.onclick = function () {
                        window.snap.pay('{{ $snap_token }}', {
                            onSuccess: function (result) {
                                @this.call('onPaymentSuccess');
                            },
                            onPending: function (result) {
                                alert('Pembayaran sedang diproses.');
                                location.reload();
                            },
                            onError: function (result) {
                                alert('Pembayaran gagal atau dibatalkan.');
                            }
                        });
                    };
                }
            });
        </script>
    @endpush
@endif
