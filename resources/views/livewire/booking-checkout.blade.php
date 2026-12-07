<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Breadcrumb -->
    <div class="mb-6 flex items-center gap-2 text-xs font-semibold text-slate-500">
        <a href="{{ route('home') }}" class="hover:text-brand-600 transition">Beranda</a>
        <span>/</span>
        <span class="text-slate-800">Checkout Pemesanan</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left: Checkout Form (8 Cols) -->
        <div class="lg:col-span-7 xl:col-span-8 space-y-6">
            <form wire:submit.prevent="submitBooking" class="space-y-6">
                <!-- Section 0: Jadwal Sewa & Cek Ketersediaan Real-time -->
                <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                    <div class="flex items-center gap-3 mb-5 pb-4 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 font-bold flex items-center justify-center text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Jadwal Sewa &amp; Ketersediaan Unit</h2>
                            <p class="text-xs text-slate-500">Pilih tanggal, bulan, tahun, dan jam sewa. Sistem otomatis mengecek bentrok jadwal.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Mulai Sewa (Tanggal &amp; Jam) *</label>
                            <input type="datetime-local" wire:model.live="start_datetime" class="w-full px-4 py-2.5 bg-slate-50 rounded-xl border {{ $conflictMessage ? 'border-rose-400 bg-rose-50/40' : 'border-slate-200' }} text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                            @error('start_datetime') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Selesai Sewa (Tanggal &amp; Jam) *</label>
                            <input type="datetime-local" wire:model.live="end_datetime" class="w-full px-4 py-2.5 bg-slate-50 rounded-xl border {{ $conflictMessage ? 'border-rose-400 bg-rose-50/40' : 'border-slate-200' }} text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                            @error('end_datetime') <span class="text-xs text-rose-600 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    @if($conflictMessage)
                        <div class="mt-4 rounded-xl border border-rose-300 bg-rose-50 p-4 flex items-start gap-3">
                            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <div class="text-xs text-rose-800 leading-relaxed">
                                <p class="font-extrabold text-sm text-rose-900">Peringatan: Mobil Tidak Tersedia di Jadwal Ini!</p>
                                <p class="mt-1">{{ $conflictMessage }}</p>
                            </div>
                        </div>
                    @else
                        <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50/70 px-4 py-2.5 flex items-center gap-2 text-xs font-semibold text-emerald-800">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Unit <strong>{{ $car->name }}</strong> tersedia pada jadwal yang Anda pilih.</span>
                        </div>
                    @endif
                </div>

                <!-- Section 1: Data Penyewa -->
                <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-lg bg-brand-100 text-brand-700 font-bold flex items-center justify-center text-sm">1</div>
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Identitas Penyewa</h2>
                            <p class="text-xs text-slate-500">Pastikan data sesuai dengan kartu identitas resmi (KTP/SIM).</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nama Lengkap (Sesuai KTP) *</label>
                            <input type="text" wire:model="customer_name" class="w-full px-4 py-2.5 bg-slate-50 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                            @error('customer_name') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nomor WhatsApp Aktif *</label>
                            <input type="tel" wire:model="customer_phone" placeholder="0812xxxxxxxx" class="w-full px-4 py-2.5 bg-slate-50 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                            @error('customer_phone') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Email Aktif *</label>
                            <input type="email" wire:model="customer_email" placeholder="nama@email.com" class="w-full px-4 py-2.5 bg-slate-50 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                            @error('customer_email') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nomor Identitas (NIK KTP / No SIM) *</label>
                            <input type="text" wire:model="customer_identity_number" placeholder="3201xxxxxxxxxxxx" class="w-full px-4 py-2.5 bg-slate-50 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                            @error('customer_identity_number') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-600 mb-1">Foto KTP / SIM A Asli (Opsional saat ini, dapat diserahkan saat serah terima)</label>
                            <input type="file" wire:model="customer_identity_photo" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
                            @error('customer_identity_photo') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-600 mb-1">Alamat Domisili Lengkap</label>
                            <textarea wire:model="customer_address" rows="2" placeholder="Nama jalan, RT/RW, Kelurahan, Kota" class="w-full px-4 py-2 bg-slate-50 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Titik Antar / Jemput -->
                <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-lg bg-brand-100 text-brand-700 font-bold flex items-center justify-center text-sm">2</div>
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Lokasi Penjemputan & Pengembalian</h2>
                            <p class="text-xs text-slate-500">Tentukan lokasi serah terima unit mobil.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Titik Pengambilan Unit *</label>
                            <input type="text" wire:model="pickup_location" class="w-full px-4 py-2.5 bg-slate-50 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                            @error('pickup_location') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Titik Pengembalian Unit *</label>
                            <input type="text" wire:model="return_location" class="w-full px-4 py-2.5 bg-slate-50 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none">
                            @error('return_location') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-600 mb-1">Catatan Tambahan untuk Petugas (Opsional)</label>
                            <textarea wire:model="notes" rows="2" placeholder="Contoh: Tolong siapkan mobil jam 8 pagi, serah terima di lobi kedatangan Terminal 3." class="w-full px-4 py-2 bg-slate-50 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-brand-500 focus:outline-none"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Pilihan Pembayaran -->
                <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-lg bg-brand-100 text-brand-700 font-bold flex items-center justify-center text-sm">3</div>
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Metode Pembayaran</h2>
                            <p class="text-xs text-slate-500">Pilih channel pembayaran yang paling praktis.</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label class="flex items-start gap-4 p-4 rounded-xl border-2 transition cursor-pointer {{ $payment_method === 'midtrans' ? 'border-brand-600 bg-brand-50/30' : 'border-slate-200 hover:bg-slate-50' }}">
                            <input type="radio" wire:model="payment_method" value="midtrans" class="mt-1 text-brand-600 focus:ring-brand-500">
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-sm text-slate-900">Online Gateway (Midtrans Instant)</span>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-brand-600 text-white uppercase tracking-wider">Otomatis Lunas</span>
                                </div>
                                <p class="text-xs text-slate-500 mt-0.5">BCA / Mandiri / BRI Virtual Account, QRIS (GoPay, OVO, ShopeePay), dan Kartu Kredit.</p>
                            </div>
                        </label>

                        <label class="flex items-start gap-4 p-4 rounded-xl border-2 transition cursor-pointer {{ $payment_method === 'transfer' ? 'border-brand-600 bg-brand-50/30' : 'border-slate-200 hover:bg-slate-50' }}">
                            <input type="radio" wire:model="payment_method" value="transfer" class="mt-1 text-brand-600 focus:ring-brand-500">
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-sm text-slate-900">Transfer Bank Manual (BCA)</span>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-200 text-slate-700">Verifikasi Admin</span>
                                </div>
                                <p class="text-xs text-slate-500 mt-0.5">Transfer langsung ke rekening resmi perusahaan & upload bukti bayar di voucher.</p>
                            </div>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-8 pt-6 border-t border-slate-100">
                        <button 
                            type="submit"
                            @disabled((bool) $conflictMessage)
                            class="w-full py-4 rounded-xl {{ $conflictMessage ? 'bg-slate-300 text-slate-500 cursor-not-allowed' : 'bg-brand-600 hover:bg-brand-700 text-white shadow-lg shadow-brand-600/30' }} font-extrabold text-base transition flex items-center justify-center gap-2">
                            <span>{{ $conflictMessage ? 'Jadwal Bentrok — Pilih Tanggal/Jam Lain' : 'Konfirmasi & Buat Pesanan' }}</span>
                            @if(! $conflictMessage)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            @endif
                        </button>
                        <p class="text-center text-[11px] text-slate-400 mt-3">
                            Dengan mengklik tombol di atas, Anda menyetujui Ketentuan Sewa & Privasi RentCar.id.
                        </p>
                    </div>
                </div>
            </form>
        </div>

        <!-- Right: Order Summary Sidebar (4 Cols) -->
        <div class="lg:col-span-5 xl:col-span-4 sticky top-28 space-y-6">
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                <h3 class="text-sm font-black text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100">
                    Ringkasan Pemesanan
                </h3>

                <!-- Car Preview Slider -->
                @php
                    $checkoutSlides = collect($car->all_images)->map(fn ($img) => asset('storage/' . $img))->values()->all();
                @endphp
                <div class="mt-4 space-y-3">
                    <div
                        x-data="{
                            active: 0,
                            slides: @js($checkoutSlides),
                            next() { this.active = (this.active + 1) % this.slides.length },
                            prev() { this.active = (this.active - 1 + this.slides.length) % this.slides.length }
                        }"
                        class="relative aspect-video bg-slate-100 rounded-xl overflow-hidden flex items-center justify-center"
                    >
                        @if(count($checkoutSlides) > 0)
                            <template x-for="(src, idx) in slides" :key="idx">
                                <img x-show="active === idx" :src="src" alt="{{ $car->name }}" class="w-full h-full object-cover">
                            </template>
                            <template x-if="slides.length > 1">
                                <div>
                                    <button type="button" @click="prev()" class="absolute left-2 top-1/2 -translate-y-1/2 w-7 h-7 rounded-full bg-slate-900/60 hover:bg-amber-500 text-white flex items-center justify-center transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                    </button>
                                    <button type="button" @click="next()" class="absolute right-2 top-1/2 -translate-y-1/2 w-7 h-7 rounded-full bg-slate-900/60 hover:bg-amber-500 text-white flex items-center justify-center transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                    </button>
                                    <div class="absolute bottom-2 left-1/2 -translate-x-1/2 flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-slate-900/50">
                                        <template x-for="(_, idx) in slides" :key="idx">
                                            <button type="button" @click="active = idx" :class="active === idx ? 'w-3.5 bg-amber-400' : 'w-1.5 bg-white/70'" class="h-1.5 rounded-full transition-all"></button>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        @else
                            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        @endif
                    </div>
                    <div>
                        <span class="text-[10px] font-bold text-brand-600 uppercase">{{ $car->brand->name ?? 'Mobil' }}</span>
                        <h4 class="font-extrabold text-slate-900 text-sm leading-snug">{{ $car->name }}</h4>
                        <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold {{ $rental_type === 'self_drive' ? 'bg-slate-100 text-slate-700' : 'bg-emerald-100 text-emerald-800' }}">
                            {{ $rental_type === 'self_drive' ? 'Lepas Kunci' : 'Dengan Sopir' }}
                        </span>
                    </div>
                </div>

                <!-- Schedule Breakdown -->
                <div class="mt-5 py-4 border-y border-slate-100 space-y-2 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Mulai Sewa:</span>
                        <strong class="text-slate-800">{{ \Carbon\Carbon::parse($start_datetime)->format('d M Y, H:i') }}</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Selesai Sewa:</span>
                        <strong class="text-slate-800">{{ \Carbon\Carbon::parse($end_datetime)->format('d M Y, H:i') }}</strong>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Durasi Sewa:</span>
                        <strong class="text-brand-600 font-bold">{{ $pricing['total_days'] }} Hari</strong>
                    </div>
                </div>

                <!-- Cost Breakdown -->
                <div class="mt-4 space-y-2.5 text-xs text-slate-600">
                    <div class="flex justify-between">
                        <span>Sewa Mobil ({{ $pricing['total_days'] }} hr x Rp {{ number_format($pricing['price_per_day'], 0, ',', '.') }})</span>
                        <span class="font-semibold text-slate-800">Rp {{ number_format($pricing['car_subtotal'], 0, ',', '.') }}</span>
                    </div>

                    @if($rental_type === 'with_driver')
                        <div class="flex justify-between">
                            <span>Jasa Sopir ({{ $pricing['total_days'] }} hr x Rp {{ number_format($pricing['driver_price_per_day'], 0, ',', '.') }})</span>
                            <span class="font-semibold text-slate-800">Rp {{ number_format($pricing['driver_fee'], 0, ',', '.') }}</span>
                        </div>
                    @endif

                    @if($pricing['deposit_amount'] > 0)
                        <div class="flex justify-between text-amber-700">
                            <span>Jaminan / Deposit (Dikembalikan saat unit kembali)</span>
                            <span class="font-semibold">Rp {{ number_format($pricing['deposit_amount'], 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="pt-3 border-t border-slate-100 flex justify-between items-baseline">
                        <span class="text-sm font-black text-slate-900">Total Biaya</span>
                        <span class="text-xl font-black text-brand-600">Rp {{ number_format($pricing['total_amount'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
