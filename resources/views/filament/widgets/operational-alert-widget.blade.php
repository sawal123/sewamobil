<x-filament-widgets::widget>
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-3">
        {{-- Card 1: Sedang Berjalan & Alert Overtime --}}
        <div class="rounded-[20px] border border-[#C6C6CB]/60 bg-white p-5 dark:border-[#46474B]/80 dark:bg-[#1A1B22]">
            <div class="flex items-center justify-between border-b border-[#C6C6CB]/40 pb-3 dark:border-[#46474B]/60">
                <div class="flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-[#F59E0B]"></span>
                    <h3 class="motive-headline text-base text-[#1A1B22] dark:text-[#E3E1EC]">
                        Sedang Berjalan (Ongoing)
                    </h3>
                </div>
                <span class="rounded-full bg-[#F59E0B]/15 px-2.5 py-0.5 text-xs font-semibold text-[#D97707] dark:text-[#F59E0B]">
                    {{ $this->ongoingBookings->count() }} Unit
                </span>
            </div>

            <div class="mt-3 space-y-2.5">
                @forelse($this->ongoingBookings as $booking)
                    @php
                        $isOvertime = $booking->end_date && $booking->end_date->isPast();
                    @endphp
                    <a
                        href="{{ $this->getBookingUrl($booking) }}"
                        wire:navigate
                        class="block rounded-xl border border-[#C6C6CB]/40 bg-[#F4F2FD]/60 p-3 transition hover:border-[#F59E0B] dark:border-[#46474B]/60 dark:bg-[#14151C] dark:hover:border-[#F59E0B]"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">
                                    {{ $booking->car?->name ?? 'Unit' }}
                                </p>
                                <p class="text-xs text-[#46474B] dark:text-[#C6C6CB]">
                                    {{ $booking->customer_name }} &bull; <span class="motive-mono">{{ $booking->booking_code }}</span>
                                </p>
                            </div>
                            @if($isOvertime)
                                <span class="shrink-0 rounded-full bg-rose-500/15 px-2 py-0.5 text-[11px] font-semibold text-rose-500">
                                    Overtime!
                                </span>
                            @else
                                <span class="shrink-0 rounded-full bg-emerald-500/15 px-2 py-0.5 text-[11px] font-semibold text-emerald-500">
                                    Aktif
                                </span>
                            @endif
                        </div>
                        <p class="mt-1.5 text-[11px] text-[#76777B] dark:text-[#909095]">
                            Kembali: {{ $booking->end_date?->format('d M Y') }}
                            @if($booking->rental_type === 'with_driver')
                                &bull; Dengan Sopir
                            @else
                                &bull; Lepas Kunci
                            @endif
                        </p>
                    </a>
                @empty
                    <p class="py-6 text-center text-xs text-[#76777B]">Belum ada sewa yang sedang berjalan.</p>
                @endforelse
            </div>
        </div>

        {{-- Card 2: Sudah Di-booking / Jadwal Pick-up --}}
        <div class="rounded-[20px] border border-[#C6C6CB]/60 bg-white p-5 dark:border-[#46474B]/80 dark:bg-[#1A1B22]">
            <div class="flex items-center justify-between border-b border-[#C6C6CB]/40 pb-3 dark:border-[#46474B]/60">
                <div class="flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-sky-500"></span>
                    <h3 class="motive-headline text-base text-[#1A1B22] dark:text-[#E3E1EC]">
                        Terjadwal & Menunggu
                    </h3>
                </div>
                <span class="rounded-full bg-sky-500/15 px-2.5 py-0.5 text-xs font-semibold text-sky-500">
                    {{ $this->upcomingBookings->count() }} Jadwal
                </span>
            </div>

            <div class="mt-3 space-y-2.5">
                @forelse($this->upcomingBookings as $booking)
                    <a
                        href="{{ $this->getBookingUrl($booking) }}"
                        wire:navigate
                        class="block rounded-xl border border-[#C6C6CB]/40 bg-[#F4F2FD]/60 p-3 transition hover:border-sky-500 dark:border-[#46474B]/60 dark:bg-[#14151C] dark:hover:border-sky-500"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">
                                    {{ $booking->car?->name ?? 'Unit' }}
                                </p>
                                <p class="text-xs text-[#46474B] dark:text-[#C6C6CB]">
                                    {{ $booking->customer_name }} &bull; {{ $booking->total_days }} hari
                                </p>
                            </div>
                            <span @class([
                                'shrink-0 rounded-full px-2 py-0.5 text-[11px] font-semibold',
                                'bg-sky-500/15 text-sky-500' => $booking->status === 'approved',
                                'bg-amber-500/15 text-amber-500' => $booking->status === 'pending',
                            ])>
                                {{ $booking->status === 'approved' ? 'Approved' : 'Pending' }}
                            </span>
                        </div>
                        <p class="mt-1.5 text-[11px] text-[#76777B] dark:text-[#909095]">
                            Pick-up: {{ $booking->start_date?->format('d M Y') }} &bull; {{ $booking->pickup_location ?? 'Kantor Utama' }}
                        </p>
                    </a>
                @empty
                    <p class="py-6 text-center text-xs text-[#76777B]">Belum ada jadwal booking mendatang.</p>
                @endforelse
            </div>
        </div>

        {{-- Card 3: Pembayaran Pending Verifikasi --}}
        <div class="rounded-[20px] border border-[#C6C6CB]/60 bg-white p-5 dark:border-[#46474B]/80 dark:bg-[#1A1B22]">
            <div class="flex items-center justify-between border-b border-[#C6C6CB]/40 pb-3 dark:border-[#46474B]/60">
                <div class="flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                    <h3 class="motive-headline text-base text-[#1A1B22] dark:text-[#E3E1EC]">
                        Verifikasi Pembayaran
                    </h3>
                </div>
                <span class="rounded-full bg-rose-500/15 px-2.5 py-0.5 text-xs font-semibold text-rose-500">
                    {{ $this->pendingPayments->count() }} Pending
                </span>
            </div>

            <div class="mt-3 space-y-2.5">
                @forelse($this->pendingPayments as $payment)
                    <a
                        href="{{ $this->getPaymentUrl($payment) }}"
                        wire:navigate
                        class="block rounded-xl border border-[#C6C6CB]/40 bg-[#F4F2FD]/60 p-3 transition hover:border-rose-500 dark:border-[#46474B]/60 dark:bg-[#14151C] dark:hover:border-rose-500"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">
                                    Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                                </p>
                                <p class="text-xs text-[#46474B] dark:text-[#C6C6CB]">
                                    {{ $payment->booking?->customer_name ?? '-' }} &bull; {{ strtoupper($payment->payment_method) }}
                                </p>
                            </div>
                            <span class="shrink-0 rounded-full bg-rose-500/15 px-2 py-0.5 text-[11px] font-semibold text-rose-500">
                                Cek Bukti
                            </span>
                        </div>
                        <p class="mt-1.5 motive-mono text-[11px] text-[#76777B] dark:text-[#909095]">
                            {{ $payment->payment_code }} &bull; {{ $payment->booking?->car?->name ?? '-' }}
                        </p>
                    </a>
                @empty
                    <p class="py-6 text-center text-xs text-[#76777B]">Semua pembayaran sudah terverifikasi.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
