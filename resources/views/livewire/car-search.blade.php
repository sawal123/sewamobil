<div>
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-b from-slate-950 via-slate-900 to-slate-900 text-white pt-12 pb-24 overflow-hidden">
        @if($heroBackground && $heroBackground->image)
            <!-- Dynamic Hero Background Image (Default Opacity 50%) -->
            <img
                src="{{ asset('storage/' . $heroBackground->image) }}"
                alt="{{ $heroBackground->title }}"
                class="absolute inset-0 w-full h-full object-cover pointer-events-none"
                style="opacity: {{ ($heroBackground->opacity ?? 50) / 100 }};"
            >
            <div class="absolute inset-0 bg-gradient-to-b from-slate-950/60 via-slate-900/40 to-slate-900/80 pointer-events-none"></div>
        @else
            <!-- Default Background Pattern & Glow -->
            <div class="absolute inset-0 opacity-15 bg-[radial-gradient(#22c55e_1px,transparent_1px)] [background-size:20px_20px]"></div>
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-3/4 h-96 bg-brand-500/10 blur-[120px] rounded-full pointer-events-none"></div>
        @endif
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <!-- Trust Badge -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-500/10 border border-brand-500/30 text-brand-400 text-xs font-semibold uppercase tracking-wider mb-5 shadow-sm">
                <span class="flex h-2 w-2 rounded-full bg-brand-400 animate-ping"></span>
                <span>Rental Mobil Resmi & Nyaman #1 di Indonesia</span>
            </div>

            <!-- Main Heading -->
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight max-w-4xl mx-auto leading-tight">
                Sewa Mobil Mudah, Bebas Pilih <br class="hidden sm:inline" />
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-brand-400 to-teal-300">Lepas Kunci</span> atau <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-300 to-sky-400">Dengan Sopir</span>
            </h1>
            <p class="mt-4 text-slate-300 text-sm sm:text-base max-w-2xl mx-auto font-normal leading-relaxed">
                Armada terbaru tahun 2023–2024, terawat rutin di bengkel resmi, full asuransi, dan siap antar ke Bandara, Stasiun, Hotel, atau Rumah Anda 24 jam nonstop.
            </p>

            <!-- Key Trust Metric Highlights -->
            <div class="mt-6 flex flex-wrap items-center justify-center gap-6 text-xs text-slate-400">
                <div class="flex items-center gap-1.5">
                    <span class="text-amber-400 font-bold">★ 4.9/5</span>
                    <span>(12.000+ Pelanggan Puas)</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <span>Full Proteksi Asuransi</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Booking Instan &lt; 3 Menit</span>
                </div>
            </div>

            <!-- Search Bar Card -->
            <div class="mt-10 bg-white rounded-3xl p-6 sm:p-8 shadow-2xl text-slate-800 text-left border border-slate-100 max-w-5xl mx-auto">
                <!-- Service Switcher Tabs -->
                <div class="flex items-center gap-2 border-b border-slate-100 pb-5 mb-6">
                    <button 
                        type="button"
                        wire:click="$set('rental_type', 'self_drive')"
                        class="flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-sm transition-all {{ $rental_type === 'self_drive' ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                        Lepas Kunci (Self Drive)
                    </button>
                    <button 
                        type="button"
                        wire:click="$set('rental_type', 'with_driver')"
                        class="flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-sm transition-all {{ $rental_type === 'with_driver' ? 'bg-brand-600 text-white shadow-md shadow-brand-600/30' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Dengan Sopir (With Driver)
                    </button>
                </div>

                <!-- Input Fields -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Lokasi Pengambilan</label>
                        <div class="relative">
                            <input 
                                type="text" 
                                wire:model.defer="pickup_location" 
                                class="w-full pl-10 pr-4 py-3 bg-slate-50 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-brand-500 focus:outline-none"
                                placeholder="Kantor / Bandara / Alamat">
                            <svg class="w-5 h-5 text-slate-400 absolute left-3 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Mulai Sewa (Tgl & Jam)</label>
                        <input 
                            type="datetime-local" 
                            wire:model.live="start_datetime" 
                            class="w-full px-4 py-3 bg-slate-50 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Selesai Sewa (Tgl & Jam)</label>
                        <input 
                            type="datetime-local" 
                            wire:model.live="end_datetime" 
                            class="w-full px-4 py-3 bg-slate-50 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between text-xs text-slate-500 border-t border-slate-100 pt-3">
                    <span class="flex items-center gap-1.5 font-medium text-slate-700">
                        ⏱ Durasi Sewa: <strong class="text-brand-600 font-bold text-sm">{{ $totalDays }} Hari</strong>
                    </span>
                    <span class="text-slate-400">
                        {{ $rental_type === 'self_drive' ? '💡 Syarat lepas kunci: KTP & SIM A Asli' : '💡 Termasuk jasa driver profesional & ramah' }}
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us Section (Keunggulan) -->
    <section class="py-12 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="p-4">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="font-extrabold text-slate-900 text-sm">Armada Baru & Prima</h4>
                    <p class="text-xs text-slate-500 mt-1">Mobil tahun 2023+, service berkala dan selalu wangi saat diserahterimakan.</p>
                </div>
                <div class="p-4">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="font-extrabold text-slate-900 text-sm">Tarif Transparan</h4>
                    <p class="text-xs text-slate-500 mt-1">Tanpa biaya tersembunyi. Denda lembur dan deposit dihitung jelas di depan.</p>
                </div>
                <div class="p-4">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h4 class="font-extrabold text-slate-900 text-sm">Driver Berpengalaman</h4>
                    <p class="text-xs text-slate-500 mt-1">Sopir berseragam, hafal rute wisata dan protokol pelayanan ramah standar hotel.</p>
                </div>
                <div class="p-4">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h4 class="font-extrabold text-slate-900 text-sm">Bantuan Darurat 24/7</h4>
                    <p class="text-xs text-slate-500 mt-1">Layanan derek dan unit pengganti siap sedia jika terjadi kendala teknis di jalan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Fleet Section -->
    <section id="fleet" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Title & Filters -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-brand-600 block mb-1">Armada Pilihan</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Pilihan Unit Mobil Tersedia</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Daftar unit yang <span class="text-emerald-600 font-bold">100% siap digunakan</span> pada jadwal {{ \Carbon\Carbon::parse($start_datetime)->format('d M H:i') }} s.d {{ \Carbon\Carbon::parse($end_datetime)->format('d M H:i') }}.
                </p>
            </div>

            <!-- Filter Controls -->
            <div class="flex flex-wrap items-center gap-2">
                <select wire:model.live="selected_brand" class="px-3.5 py-2.5 bg-white rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 shadow-sm focus:ring-2 focus:ring-brand-500">
                    <option value="">Semua Brand</option>
                    @foreach($brands as $b)
                        <option value="{{ $b->id }}">{{ $b->name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="selected_category" class="px-3.5 py-2.5 bg-white rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 shadow-sm focus:ring-2 focus:ring-brand-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="selected_transmission" class="px-3.5 py-2.5 bg-white rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 shadow-sm focus:ring-2 focus:ring-brand-500">
                    <option value="">Semua Transmisi</option>
                    <option value="matic">Matic</option>
                    <option value="manual">Manual</option>
                </select>
            </div>
        </div>

        <!-- Car Cards Grid -->
        @if($cars->isEmpty())
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <h3 class="text-base font-bold text-slate-800">Tidak ada mobil yang cocok</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                    Seluruh unit pada tanggal yang dipilih mungkin sudah terbooking atau tidak sesuai filter. Coba ganti rentang tanggal atau reset filter.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($cars as $car)
                    @php
                        $carDailyPrice = (float) $car->price_per_day;
                        $driverDailyPrice = $rental_type === 'with_driver' ? (float) ($car->driver_price_per_day ?? 150000) : 0;
                        $totalDailyRate = $carDailyPrice + $driverDailyPrice;
                        $totalEst = $totalDailyRate * $totalDays;
                    @endphp
                    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-300 flex flex-col group">
                        <!-- Car Image Slider Box -->
                        @php
                            $slides = collect($car->all_images)->map(fn ($img) => asset('storage/' . $img))->values()->all();
                        @endphp
                        <div
                            x-data="{
                                active: 0,
                                slides: @js($slides),
                                touchStartX: 0,
                                next() { this.active = (this.active + 1) % this.slides.length },
                                prev() { this.active = (this.active - 1 + this.slides.length) % this.slides.length },
                                onTouchStart(e) { this.touchStartX = e.changedTouches[0].screenX },
                                onTouchEnd(e) {
                                    const diff = e.changedTouches[0].screenX - this.touchStartX;
                                    if (diff < -35) this.next();
                                    if (diff > 35) this.prev();
                                }
                            }"
                            @touchstart.passive="onTouchStart($event)"
                            @touchend.passive="onTouchEnd($event)"
                            class="relative h-56 bg-slate-100 overflow-hidden flex items-center justify-center"
                        >
                            @if(count($slides) > 0)
                                <template x-for="(src, idx) in slides" :key="idx">
                                    <img
                                        x-show="active === idx"
                                        x-transition:enter="transition ease-out duration-200"
                                        x-transition:enter-start="opacity-0"
                                        x-transition:enter-end="opacity-100"
                                        :src="src"
                                        alt="{{ $car->name }}"
                                        class="w-full h-full object-cover"
                                        loading="lazy"
                                    >
                                </template>

                                <template x-if="slides.length > 1">
                                    <div>
                                        <button
                                            type="button"
                                            @click.prevent="prev()"
                                            aria-label="Foto sebelumnya"
                                            class="absolute left-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-slate-900/60 hover:bg-amber-500 text-white flex items-center justify-center backdrop-blur-sm transition"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                        </button>
                                        <button
                                            type="button"
                                            @click.prevent="next()"
                                            aria-label="Foto berikutnya"
                                            class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-slate-900/60 hover:bg-amber-500 text-white flex items-center justify-center backdrop-blur-sm transition"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                        </button>
                                        <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-900/50 backdrop-blur-sm">
                                            <template x-for="(_, idx) in slides" :key="idx">
                                                <button
                                                    type="button"
                                                    @click.prevent="active = idx"
                                                    :class="active === idx ? 'w-4 bg-amber-400' : 'w-1.5 bg-white/70 hover:bg-white'"
                                                    class="h-1.5 rounded-full transition-all"
                                                ></button>
                                            </template>
                                        </div>
                                        <span class="absolute bottom-3 right-3 px-2 py-0.5 rounded-full bg-slate-900/65 text-white text-[10px] font-bold backdrop-blur-sm">
                                            <span x-text="active + 1"></span>/<span x-text="slides.length"></span>
                                        </span>
                                    </div>
                                </template>
                            @else
                                <div class="text-slate-300 flex flex-col items-center">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg>
                                    <span class="text-[11px] font-semibold mt-1">Foto Unit Mobil</span>
                                </div>
                            @endif

                            <!-- Badges -->
                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                <span class="px-2.5 py-1 bg-slate-900/80 backdrop-blur text-white text-[10px] font-bold rounded-lg shadow-sm">
                                    {{ $car->brand->name ?? 'Mobil' }}
                                </span>
                                <span class="px-2.5 py-1 bg-white/90 backdrop-blur text-slate-800 text-[10px] font-bold rounded-lg border border-slate-200">
                                    Tahun {{ $car->year }}
                                </span>
                            </div>

                            <div class="absolute top-3 right-3">
                                <span class="px-2.5 py-1 bg-emerald-500 text-white text-[10px] font-bold rounded-lg flex items-center gap-1.5 shadow-sm">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                    Siap Pakai
                                </span>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-base font-extrabold text-slate-900 group-hover:text-brand-600 transition">{{ $car->name }}</h3>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $car->category->name ?? 'Armada Reguler' }} &bull; Plat: {{ $car->plate_number }}</p>

                                <!-- Specs Matrix -->
                                <div class="grid grid-cols-4 gap-2 mt-4 py-3 border-y border-slate-100 text-center bg-slate-50/50 rounded-xl">
                                    <div class="flex flex-col items-center">
                                        <span class="text-slate-400 text-[10px] uppercase font-bold">Kursi</span>
                                        <span class="text-xs font-black text-slate-800 mt-0.5">{{ $car->seat }} Seat</span>
                                    </div>
                                    <div class="flex flex-col items-center">
                                        <span class="text-slate-400 text-[10px] uppercase font-bold">Transmisi</span>
                                        <span class="text-xs font-black text-slate-800 mt-0.5 capitalize">{{ $car->transmission }}</span>
                                    </div>
                                    <div class="flex flex-col items-center">
                                        <span class="text-slate-400 text-[10px] uppercase font-bold">Bagasi</span>
                                        <span class="text-xs font-black text-slate-800 mt-0.5">{{ $car->luggage_capacity ?? 2 }} Koper</span>
                                    </div>
                                    <div class="flex flex-col items-center">
                                        <span class="text-slate-400 text-[10px] uppercase font-bold">BBM</span>
                                        <span class="text-xs font-black text-slate-800 mt-0.5 capitalize">{{ $car->fuel_type ?? 'Bensin' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Price & Action -->
                            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                                <div>
                                    <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-wider">
                                        {{ $rental_type === 'self_drive' ? 'Lepas Kunci / Hari' : 'Unit + Driver / Hari' }}
                                    </span>
                                    <div class="flex items-baseline gap-1">
                                        <span class="text-xl font-black text-brand-600">Rp {{ number_format($totalDailyRate, 0, ',', '.') }}</span>
                                        <span class="text-[11px] text-slate-400">/ hari</span>
                                    </div>
                                    <span class="block text-[10px] text-slate-500 mt-0.5">
                                        Total ({{ $totalDays }} hari): <strong>Rp {{ number_format($totalEst, 0, ',', '.') }}</strong>
                                    </span>
                                </div>

                                <button 
                                    wire:click="bookCar({{ $car->id }})"
                                    class="px-5 py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-extrabold text-xs shadow-md shadow-brand-500/25 transition flex items-center gap-2 group-hover:scale-105">
                                    <span>Pilih Mobil</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Button Semua Armada -->
            <div class="mt-12 text-center">
                <a
                    href="{{ route('fleet.index') }}"
                    wire:navigate
                    class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-sm shadow-lg shadow-slate-900/15 border border-slate-800 transition group"
                >
                    <span>Semua Armada</span>
                    @if(($totalAvailableCount ?? 0) > 6)
                        <span class="px-2 py-0.5 rounded-full bg-amber-500 text-slate-900 text-xs font-black">{{ $totalAvailableCount }} Unit</span>
                    @endif
                    <svg class="w-4 h-4 text-amber-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        @endif
    </section>

    <!-- Auto-Sliding Customer Gallery Section -->
    @if(($galleries ?? collect())->isNotEmpty())
        <section class="bg-slate-50 border-y border-slate-200/80 py-16 overflow-hidden">
            <style>
                @keyframes motive-gallery-slide {
                    0% { transform: translateX(0); }
                    100% { transform: translateX(-50%); }
                }
                .motive-gallery-track {
                    display: flex;
                    width: max-content;
                    animation: motive-gallery-slide 34s linear infinite;
                }
                .motive-gallery-track:hover {
                    animation-play-state: paused;
                }
            </style>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-10">
                <span class="text-xs font-bold text-amber-600 uppercase tracking-widest block mb-1.5">Dokumentasi Pelanggan</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Galeri Serah Terima &amp; Perjalanan</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1.5 max-w-xl mx-auto">
                    Ribuan perjalanan sukses bersama pelanggan setia Motive.id. Arahkan kursor untuk menjeda slide.
                </p>
            </div>

            <!-- Seamless Infinite Auto-Slide Track -->
            <div class="relative w-full overflow-hidden">
                <div class="motive-gallery-track gap-6 px-3">
                    @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                        @foreach($galleries as $item)
                            <a
                                href="{{ route('gallery.index') }}"
                                wire:navigate
                                class="w-72 sm:w-80 shrink-0 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-amber-400 transition group flex flex-col"
                            >
                                <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
                                    <img
                                        src="{{ asset('storage/' . $item->image) }}"
                                        alt="{{ $item->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                        loading="lazy"
                                    >
                                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-slate-900/80 backdrop-blur text-white text-[10px] font-bold">
                                        {{ $item->category }}
                                    </span>
                                </div>
                                <div class="p-4 flex-1 flex flex-col justify-between gap-2">
                                    <h3 class="text-sm font-extrabold text-slate-900 group-hover:text-amber-600 transition line-clamp-1">
                                        {{ $item->title }}
                                    </h3>
                                    <div class="flex items-center justify-between text-[11px] text-slate-500">
                                        <span class="font-semibold text-slate-700 truncate">{{ $item->customer_name ?: 'Pelanggan Motive.id' }}</span>
                                        <span class="shrink-0">{{ $item->taken_at?->translatedFormat('d M Y') ?? '' }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    @endfor
                </div>
            </div>

            <!-- Button Semua Galeri -->
            <div class="mt-10 text-center">
                <a
                    href="{{ route('gallery.index') }}"
                    wire:navigate
                    class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-sm shadow-lg shadow-slate-900/15 border border-slate-800 transition group"
                >
                    <span>Semua Galeri</span>
                    <svg class="w-4 h-4 text-amber-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </section>
    @endif

    <!-- How It Works (4 Langkah Mudah) -->
    <section class="bg-slate-900 text-white py-20 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-bold text-brand-400 uppercase tracking-widest block mb-2">Alur Praktis</span>
                <h2 class="text-3xl font-black tracking-tight">4 Langkah Mudah Sewa Mobil</h2>
                <p class="text-sm text-slate-400 mt-2">Tanpa antre, tanpa birokrasi rumit. Selesai dalam hitungan menit.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="p-6 rounded-2xl bg-slate-800/60 border border-slate-700/80">
                    <span class="w-10 h-10 rounded-xl bg-brand-500/20 text-brand-400 font-black text-sm flex items-center justify-center mb-4">01</span>
                    <h3 class="font-bold text-base mb-2">Tentukan Jadwal & Mobil</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Pilih tanggal, jam sewa, jenis layanan (Lepas Kunci / Driver), serta tipe mobil sesuai kebutuhan Anda.</p>
                </div>
                <div class="p-6 rounded-2xl bg-slate-800/60 border border-slate-700/80">
                    <span class="w-10 h-10 rounded-xl bg-brand-500/20 text-brand-400 font-black text-sm flex items-center justify-center mb-4">02</span>
                    <h3 class="font-bold text-base mb-2">Isi Data & Dokumen</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Lengkapi identitas penyewa dan lampirkan foto KTP & SIM A secara aman melalui formulir checkout.</p>
                </div>
                <div class="p-6 rounded-2xl bg-slate-800/60 border border-slate-700/80">
                    <span class="w-10 h-10 rounded-xl bg-brand-500/20 text-brand-400 font-black text-sm flex items-center justify-center mb-4">03</span>
                    <h3 class="font-bold text-base mb-2">Bayar Instan & Aman</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Gunakan Virtual Account, QRIS instan via Midtrans Gateway atau transfer bank manual dengan bukti bayar.</p>
                </div>
                <div class="p-6 rounded-2xl bg-slate-800/60 border border-slate-700/80">
                    <span class="w-10 h-10 rounded-xl bg-brand-500/20 text-brand-400 font-black text-sm flex items-center justify-center mb-4">04</span>
                    <h3 class="font-bold text-base mb-2">Serah Terima Kendaraan</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Mobil bersih dan siap pakai akan diantar ke lokasi Anda atau siap diambil di pool rental kami.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials / Social Proof -->
    <section class="py-20 bg-slate-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold text-brand-600 uppercase tracking-widest block mb-2">Testimoni Penyewa</span>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Dipercaya Ribuan Pelanggan</h2>
                <p class="text-sm text-slate-500 mt-2">Simak pengalaman nyata penyewa yang menikmati perjalanan bersama kami.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="text-amber-400 text-sm mb-3">★★★★★</div>
                        <p class="text-xs text-slate-600 leading-relaxed italic">
                            "Sewa Innova Zenix untuk liburan keluarga ke Bandung. Mobilnya sangat mulus, interior wangi dan suspensi nyaman sekali. Proses booking online cepat tanpa ribet deposit aneh-aneh!"
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-brand-100 text-brand-700 font-bold flex items-center justify-center text-xs">DA</div>
                        <div>
                            <h4 class="font-bold text-xs text-slate-900">Dimas Anggoro</h4>
                            <span class="text-[10px] text-slate-400">Penyewa Lepas Kunci &bull; Jakarta</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="text-amber-400 text-sm mb-3">★★★★★</div>
                        <p class="text-xs text-slate-600 leading-relaxed italic">
                            "Pak Budi drivernya sangat sopan dan hafal jalan alternatif. Tamu kantor dari luar kota merasa sangat puas dengan pelayanan antar jemput bandara kami."
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center text-xs">SW</div>
                        <div>
                            <h4 class="font-bold text-xs text-slate-900">Siti Wulandari</h4>
                            <span class="text-[10px] text-slate-400">Corporate Client &bull; Surabaya</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="text-amber-400 text-sm mb-3">★★★★★</div>
                        <p class="text-xs text-slate-600 leading-relaxed italic">
                            "Pertama kali coba sewa mobil listrik Ioniq 5. Pengalaman luar biasa! Mobil diantar tepat waktu di lobi hotel dengan baterai 100%. Pasti langganan di sini lagi."
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-cyan-100 text-cyan-700 font-bold flex items-center justify-center text-xs">RP</div>
                        <div>
                            <h4 class="font-bold text-xs text-slate-900">Rian Pratama</h4>
                            <span class="text-[10px] text-slate-400">Penyewa EV &bull; Bali</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span class="text-xs font-bold text-brand-600 uppercase tracking-widest block mb-2">FAQ</span>
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Pertanyaan yang Sering Diajukan</h2>
                <p class="text-sm text-slate-500 mt-2">Semua hal yang perlu Anda ketahui sebelum menyewa mobil.</p>
            </div>

            <div class="space-y-4">
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200">
                    <h3 class="font-bold text-sm text-slate-900 mb-1.5">Apa saja syarat untuk sewa mobil Lepas Kunci?</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Anda hanya perlu menyiapkan KTP Asli, SIM A aktif, dan akun media sosial atau dokumen pendukung. Pada saat pengambilan unit, deposit jaminan diserahkan dan akan dikembalikan utuh saat mobil kembali tanpa kerusakan.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200">
                    <h3 class="font-bold text-sm text-slate-900 mb-1.5">Apakah bisa antar-jemput mobil di Bandara atau Stasiun?</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Bisa! Cantumkan lokasi penjemputan (contoh: Terminal 3 Bandara Soekarno Hatta atau Stasiun Gambir) pada formulir pemesanan. Petugas kami akan mengantarkan mobil tepat waktu sebelum Anda mendarat/tiba.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200">
                    <h3 class="font-bold text-sm text-slate-900 mb-1.5">Bagaimana jika waktu pengembalian mobil terlambat?</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Keterlambatan dihitung dengan tarif overtime per jam yang transparan (mulai Rp 35.000–100.000/jam tergantung jenis mobil). Jika keterlambatan melebihi 4 jam, akan dikenakan tarif sewa 1 hari penuh.
                    </p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200">
                    <h3 class="font-bold text-sm text-slate-900 mb-1.5">Kapan uang deposit jaminan dikembalikan?</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Uang jaminan / deposit dikembalikan paling lambat 1x24 jam setelah proses inspeksi fisik kendaraan selesai dan tidak ditemukan tilang elektronik (ETLE) selama masa sewa Anda.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Banner -->
    <section class="bg-gradient-to-r from-brand-700 via-brand-600 to-emerald-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl sm:text-4xl font-black tracking-tight">Siap Melakukan Perjalanan Tanpa Kendala?</h2>
            <p class="text-sm sm:text-base text-emerald-100 max-w-xl mx-auto mt-3">
                Pesan mobil impian Anda sekarang juga atau konsultasikan rute perjalanan dengan tim customer service kami.
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="#fleet" class="px-6 py-3.5 bg-white text-slate-900 hover:bg-slate-100 rounded-xl font-bold text-xs shadow-lg transition">
                    Pilih Mobil Sekarang
                </a>
                <a href="https://wa.me/6281234567890" target="_blank" class="px-6 py-3.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl font-bold text-xs shadow-lg transition flex items-center gap-2">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>Konsultasi WhatsApp (24 Jam)</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Dynamic Image Promotional Modal (Managed from Admin -> Banner Promosi) -->
    @if($promoBanner && $promoBanner->image)
        <div
            x-data="{
                open: false,
                bannerKey: 'motive_promo_seen_{{ $promoBanner->id }}_{{ $promoBanner->updated_at?->timestamp }}',
                init() {
                    if (!sessionStorage.getItem(this.bannerKey)) {
                        setTimeout(() => {
                            this.open = true;
                            sessionStorage.setItem(this.bannerKey, '1');
                        }, 800);
                    }
                }
            }"
            @keydown.escape.window="open = false"
        >
            <!-- Floating Reopen Promo Button (lifted above mobile bottom nav) -->
            <button
                type="button"
                x-show="!open"
                x-transition
                @click="open = true"
                class="fixed bottom-20 right-4 md:bottom-5 md:right-5 z-40 inline-flex items-center gap-2 rounded-full bg-slate-900 px-4 py-2.5 text-xs font-bold text-white shadow-xl shadow-slate-900/25 border border-amber-400/40 hover:bg-slate-800 transition"
            >
                <span class="flex h-2 w-2 rounded-full bg-amber-400 animate-ping"></span>
                <span>Promo</span>
            </button>

            <!-- Modal Backdrop & Image Container -->
            <div
                x-show="open"
                x-cloak
                x-transition:enter="transition ease-out duration-250"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/75 backdrop-blur-sm"
                @click.self="open = false"
            >
                <div
                    x-show="open"
                    x-transition:enter="transition ease-out duration-250"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-3"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="relative w-full max-w-md sm:max-w-lg"
                >
                    <!-- Floating Close Button -->
                    <button
                        type="button"
                        @click="open = false"
                        aria-label="Tutup banner promosi"
                        class="absolute -right-2 -top-2 z-20 flex h-9 w-9 items-center justify-center rounded-full bg-slate-900 text-white shadow-lg border-2 border-white hover:bg-amber-500 hover:text-slate-900 transition"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>

                    <!-- Banner Image (Optional Clickable Link) -->
                    <div class="overflow-hidden rounded-3xl shadow-2xl bg-slate-900 border border-white/10">
                        @if(filled($promoBanner->link_url))
                            <a
                                href="{{ $promoBanner->link_url }}"
                                @if($promoBanner->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                                @click="if ('{{ $promoBanner->link_url }}'.startsWith('#')) { open = false; }"
                                class="block group"
                            >
                                <img
                                    src="{{ asset('storage/' . $promoBanner->image) }}"
                                    alt="{{ $promoBanner->title }}"
                                    class="w-full h-auto max-h-[80vh] object-contain transition duration-300 group-hover:scale-[1.01]"
                                >
                            </a>
                        @else
                            <img
                                src="{{ asset('storage/' . $promoBanner->image) }}"
                                alt="{{ $promoBanner->title }}"
                                class="w-full h-auto max-h-[80vh] object-contain"
                            >
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
