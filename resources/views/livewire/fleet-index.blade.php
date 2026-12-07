<div>
    {{-- Hero Banner --}}
    <section class="relative overflow-hidden bg-[#0F172A] text-white">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(245,158,11,0.22),transparent_48%),radial-gradient(circle_at_bottom_left,rgba(16,185,129,0.14),transparent_45%)]"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
            <div class="text-center max-w-3xl mx-auto">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-500/15 border border-amber-400/30 text-amber-300 text-xs font-bold tracking-wider uppercase mb-3">
                    Katalog Armada Lengkap
                </span>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight">
                    Semua <span class="text-amber-400">Armada</span> Siap Sewa
                </h1>
                <p class="mt-3 text-slate-300 text-sm sm:text-base">
                    Bandingkan seluruh unit MPV, SUV, City Car, Electric Car, hingga Luxury VIP. Ketersediaan dicek real-time sesuai tanggal &amp; jam pilihan Anda.
                </p>
            </div>

            {{-- Schedule & Service Mode Bar --}}
            <div class="mt-8 bg-white rounded-3xl p-5 sm:p-6 text-slate-800 shadow-2xl border border-slate-100">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4 mb-4">
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            wire:click="$set('rental_type', 'self_drive')"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $rental_type === 'self_drive' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
                        >
                            Lepas Kunci (Self Drive)
                        </button>
                        <button
                            type="button"
                            wire:click="$set('rental_type', 'with_driver')"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $rental_type === 'with_driver' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
                        >
                            Dengan Sopir (With Driver)
                        </button>
                    </div>
                    <span class="text-xs font-semibold text-slate-500">
                        Durasi terhitung: <strong class="text-slate-900">{{ $totalDays }} Hari</strong>
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Cari Mobil / Brand</label>
                        <input
                            type="search"
                            wire:model.live.debounce.300ms="search"
                            placeholder="Contoh: Avanza, Xpander, Alphard..."
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:border-amber-500 focus:bg-white focus:outline-none"
                        >
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Mulai Sewa (Tgl &amp; Jam)</label>
                        <input
                            type="datetime-local"
                            wire:model.live="start_datetime"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:border-amber-500 focus:bg-white focus:outline-none"
                        >
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Selesai Sewa (Tgl &amp; Jam)</label>
                        <input
                            type="datetime-local"
                            wire:model.live="end_datetime"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:border-amber-500 focus:bg-white focus:outline-none"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Filters & Full Fleet Grid --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        {{-- Filter Row --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <select wire:model.live="selected_brand" class="px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 focus:border-amber-500 focus:outline-none">
                    <option value="">Semua Brand</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="selected_category" class="px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 focus:border-amber-500 focus:outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="selected_transmission" class="px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 focus:border-amber-500 focus:outline-none">
                    <option value="">Semua Transmisi</option>
                    <option value="matic">Matic</option>
                    <option value="manual">Manual</option>
                </select>

                <select wire:model.live="sort_by" class="px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 focus:border-amber-500 focus:outline-none">
                    <option value="latest">Urutkan: Terbaru</option>
                    <option value="price_asc">Harga: Termurah</option>
                    <option value="price_desc">Harga: Termahal</option>
                </select>

                @if($search || $selected_brand || $selected_category || $selected_transmission || $sort_by !== 'latest')
                    <button
                        type="button"
                        wire:click="resetFilters"
                        class="px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition"
                    >
                        Reset Filter
                    </button>
                @endif
            </div>

            <p class="text-xs font-semibold text-slate-500">
                Menampilkan <strong class="text-slate-900">{{ $cars->count() }}</strong> unit tersedia
            </p>
        </div>

        {{-- Car Cards Grid --}}
        @if($cars->isEmpty())
            <div class="bg-white rounded-3xl border border-dashed border-slate-300 py-16 px-6 text-center">
                <p class="text-base font-extrabold text-slate-800">Tidak ada unit yang cocok pada jadwal/filter ini.</p>
                <p class="text-xs text-slate-500 mt-1">Coba ubah tanggal sewa atau reset filter di atas.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($cars as $car)
                    @php
                        $carDailyPrice = (float) $car->price_per_day;
                        $driverDailyPrice = $rental_type === 'with_driver' ? (float) ($car->driver_price_per_day ?? 150000) : 0;
                        $totalDailyRate = $carDailyPrice + $driverDailyPrice;
                        $totalEst = $totalDailyRate * $totalDays;
                        $slides = collect($car->all_images)->map(fn ($img) => asset('storage/' . $img))->values()->all();
                    @endphp
                    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-300 flex flex-col group">
                        {{-- Multi-Image Slider --}}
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
                                        x-transition.opacity
                                        :src="src"
                                        alt="{{ $car->name }}"
                                        class="w-full h-full object-cover"
                                        loading="lazy"
                                    >
                                </template>

                                <template x-if="slides.length > 1">
                                    <div>
                                        <button type="button" @click.prevent="prev()" class="absolute left-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-slate-900/60 hover:bg-amber-500 text-white flex items-center justify-center backdrop-blur-sm transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                        </button>
                                        <button type="button" @click.prevent="next()" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-slate-900/60 hover:bg-amber-500 text-white flex items-center justify-center backdrop-blur-sm transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                        </button>
                                        <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-900/50 backdrop-blur-sm">
                                            <template x-for="(_, idx) in slides" :key="idx">
                                                <button type="button" @click.prevent="active = idx" :class="active === idx ? 'w-4 bg-amber-400' : 'w-1.5 bg-white/70'" class="h-1.5 rounded-full transition-all"></button>
                                            </template>
                                        </div>
                                        <span class="absolute bottom-3 right-3 px-2 py-0.5 rounded-full bg-slate-900/65 text-white text-[10px] font-bold">
                                            <span x-text="active + 1"></span>/<span x-text="slides.length"></span>
                                        </span>
                                    </div>
                                </template>
                            @else
                                <span class="text-xs text-slate-400">Foto Unit Mobil</span>
                            @endif

                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                <span class="px-2.5 py-1 bg-slate-900/80 backdrop-blur text-white text-[10px] font-bold rounded-lg">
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

                        {{-- Card Body --}}
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h2 class="text-base font-extrabold text-slate-900 group-hover:text-brand-600 transition">{{ $car->name }}</h2>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $car->category->name ?? 'Armada Reguler' }} &bull; Plat: {{ $car->plate_number }}</p>

                                <div class="mt-4 grid grid-cols-4 gap-2 py-3 px-2 rounded-2xl bg-slate-50 border border-slate-100 text-center">
                                    <div>
                                        <span class="text-slate-400 text-[10px] uppercase font-bold block">Kursi</span>
                                        <span class="text-xs font-black text-slate-800">{{ $car->seat }} Seat</span>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 text-[10px] uppercase font-bold block">Transmisi</span>
                                        <span class="text-xs font-black text-slate-800 capitalize">{{ $car->transmission }}</span>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 text-[10px] uppercase font-bold block">Bagasi</span>
                                        <span class="text-xs font-black text-slate-800">{{ $car->luggage_capacity ?? 2 }} Koper</span>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 text-[10px] uppercase font-bold block">BBM</span>
                                        <span class="text-xs font-black text-slate-800 capitalize">{{ $car->fuel_type ?? 'Bensin' }}</span>
                                    </div>
                                </div>
                            </div>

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
                                    class="px-5 py-3 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-extrabold text-xs shadow-md shadow-brand-500/25 transition flex items-center gap-2"
                                >
                                    <span>Pilih Mobil</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>
