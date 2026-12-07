<x-filament-widgets::widget>
    <div class="rounded-[20px] border border-[#C6C6CB]/60 bg-white p-6 dark:border-[#46474B]/80 dark:bg-[#1A1B22]">
        {{-- Header & Brand Filter Bar --}}
        <div class="flex flex-col gap-4 border-b border-[#C6C6CB]/40 pb-5 dark:border-[#46474B]/60 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex h-2.5 w-2.5 rounded-full bg-[#F59E0B]"></span>
                    <h2 class="motive-headline text-xl font-normal text-[#1A1B22] dark:text-[#E3E1EC]">
                        Katalog Armada Aktif
                    </h2>
                </div>
                <p class="mt-1 text-sm text-[#46474B] dark:text-[#C6C6CB]">
                    Pantau unit mobil, tarif harian, dan status ketersediaan secara cepat.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <input
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama mobil atau plat..."
                    class="w-full rounded-xl border border-[#C6C6CB]/60 bg-[#F4F2FD] px-3.5 py-2 text-sm text-[#1A1B22] placeholder:text-[#76777B] focus:border-[#1A1C21] focus:bg-white focus:outline-none dark:border-[#46474B] dark:bg-[#1E1F26] dark:text-[#E3E1EC] dark:placeholder:text-[#909095] dark:focus:border-[#F59E0B] sm:w-56"
                />

                <a
                    href="{{ $this->createCarUrl }}"
                    wire:navigate
                    class="inline-flex items-center gap-1.5 rounded-xl bg-[#1A1C21] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#2E3036] dark:bg-[#F59E0B] dark:text-[#1A1C21] dark:hover:bg-[#D97707]"
                >
                    <x-heroicon-m-plus class="h-4 w-4" />
                    <span>Tambah Unit</span>
                </a>
            </div>
        </div>

        {{-- Brand Filter Chips (Motive Pill Style) --}}
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    wire:click="selectBrand('all')"
                    @class([
                        'rounded-full px-4 py-1.5 text-xs font-semibold transition',
                        'bg-[#1A1C21] text-white dark:bg-[#F59E0B] dark:text-[#1A1C21]' => $selectedBrand === 'all',
                        'border border-[#C6C6CB]/70 bg-white text-[#46474B] hover:border-[#1A1C21] hover:text-[#1A1B22] dark:border-[#46474B] dark:bg-[#1E1F26] dark:text-[#C6C6CB] dark:hover:border-[#F59E0B]' => $selectedBrand !== 'all',
                    ])
                >
                    Semua Brand
                </button>

                @foreach($this->brands as $brand)
                    <button
                        type="button"
                        wire:click="selectBrand('{{ $brand->slug }}')"
                        @class([
                            'rounded-full px-4 py-1.5 text-xs font-semibold transition',
                            'bg-[#1A1C21] text-white dark:bg-[#F59E0B] dark:text-[#1A1C21]' => $selectedBrand === $brand->slug,
                            'border border-[#C6C6CB]/70 bg-white text-[#46474B] hover:border-[#1A1C21] hover:text-[#1A1B22] dark:border-[#46474B] dark:bg-[#1E1F26] dark:text-[#C6C6CB] dark:hover:border-[#F59E0B]' => $selectedBrand !== $brand->slug,
                        ])
                    >
                        {{ $brand->name }}
                    </button>
                @endforeach
            </div>

            <a
                href="{{ $this->carsIndexUrl }}"
                wire:navigate
                class="text-xs font-semibold text-[#904D00] hover:underline dark:text-[#FFB77D]"
            >
                Lihat semua unit &rarr;
            </a>
        </div>

        {{-- Vehicle Cards Grid --}}
        @if($this->cars->isEmpty())
            <div class="mt-6 rounded-2xl border border-dashed border-[#C6C6CB] bg-[#F4F2FD]/60 py-10 text-center dark:border-[#46474B] dark:bg-[#1E1F26]/60">
                <p class="text-sm font-medium text-[#46474B] dark:text-[#C6C6CB]">
                    Tidak ada unit mobil yang cocok dengan filter saat ini.
                </p>
            </div>
        @else
            <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
                @foreach($this->cars as $car)
                    <article class="flex h-full flex-col justify-between gap-3.5 rounded-[18px] border border-[#C6C6CB]/60 bg-[#FBF8FF] p-4 transition hover:border-[#F59E0B] dark:border-[#46474B]/70 dark:bg-[#1E1F26] dark:hover:border-[#F59E0B]">
                        {{-- Card Header --}}
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <h3 class="truncate text-sm font-semibold text-[#1A1B22] dark:text-[#E3E1EC]" title="{{ $car->name }}">
                                    {{ $car->name }}
                                </h3>
                                <p class="text-xs text-[#46474B] dark:text-[#C6C6CB]">
                                    {{ $car->category?->name ?? 'Umum' }} &bull; {{ $car->year }}
                                </p>
                            </div>
                            <span @class([
                                'shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-semibold',
                                'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300' => $car->is_available,
                                'bg-rose-100 text-rose-800 dark:bg-rose-500/20 dark:text-rose-300' => ! $car->is_available,
                            ])>
                                {{ $car->is_available ? 'Tersedia' : 'Disewa' }}
                            </span>
                        </div>

                        {{-- Car Image Slider --}}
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
                            class="group/slider relative aspect-video overflow-hidden rounded-xl bg-[#EEEDF7] dark:bg-[#12131A]"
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
                                        class="h-full w-full object-cover"
                                        loading="lazy"
                                    />
                                </template>

                                <template x-if="slides.length > 1">
                                    <div>
                                        {{-- Counter Badge --}}
                                        <span class="motive-mono absolute right-2 top-2 rounded-full bg-black/60 px-2 py-0.5 text-[10px] font-medium text-white backdrop-blur-sm">
                                            <span x-text="active + 1"></span>/<span x-text="slides.length"></span>
                                        </span>

                                        {{-- Prev Button --}}
                                        <button
                                            type="button"
                                            @click.stop="prev()"
                                            aria-label="Foto sebelumnya"
                                            class="absolute left-2 top-1/2 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-full bg-black/55 text-white opacity-80 backdrop-blur-sm transition hover:bg-[#F59E0B] hover:text-[#1A1C21] group-hover/slider:opacity-100"
                                        >
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                        </button>

                                        {{-- Next Button --}}
                                        <button
                                            type="button"
                                            @click.stop="next()"
                                            aria-label="Foto berikutnya"
                                            class="absolute right-2 top-1/2 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-full bg-black/55 text-white opacity-80 backdrop-blur-sm transition hover:bg-[#F59E0B] hover:text-[#1A1C21] group-hover/slider:opacity-100"
                                        >
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                        </button>

                                        {{-- Dots --}}
                                        <div class="absolute bottom-2 left-1/2 flex -translate-x-1/2 items-center gap-1.5 rounded-full bg-black/45 px-2 py-1 backdrop-blur-sm">
                                            <template x-for="(_, idx) in slides" :key="idx">
                                                <button
                                                    type="button"
                                                    @click.stop="active = idx"
                                                    :class="active === idx ? 'w-4 bg-[#F59E0B]' : 'w-1.5 bg-white/60 hover:bg-white'"
                                                    class="h-1.5 rounded-full transition-all"
                                                    :aria-label="'Slide ' + (idx + 1)"
                                                ></button>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            @else
                                <div class="flex h-full w-full items-center justify-center text-xs text-[#76777B]">
                                    Belum ada foto
                                </div>
                            @endif
                        </div>

                        {{-- Price & Plate --}}
                        <div class="space-y-2">
                            <div class="flex items-baseline justify-between gap-2">
                                <span class="motive-mono rounded-md bg-[#EEEDF7] px-2 py-0.5 text-[11px] font-medium text-[#46474B] dark:bg-[#292931] dark:text-[#C6C6CB]">
                                    {{ $car->plate_number }}
                                </span>
                                <div class="text-right">
                                    <span class="motive-headline text-base text-[#1A1B22] dark:text-[#E3E1EC]">
                                        Rp {{ number_format((float) $car->price_per_day, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[11px] text-[#76777B] dark:text-[#909095]">/hari</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between border-t border-[#C6C6CB]/40 pt-2 text-[11px] text-[#46474B] dark:border-[#46474B]/60 dark:text-[#C6C6CB]">
                                <span class="capitalize">{{ $car->transmission }}</span>
                                <span class="capitalize">{{ $car->fuel_type ?? 'Bensin' }}</span>
                                <span>{{ $car->seat }} Kursi</span>
                            </div>
                        </div>

                        {{-- Card Action --}}
                        <a
                            href="{{ $this->getEditCarUrl($car) }}"
                            wire:navigate
                            class="inline-flex w-full items-center justify-center rounded-xl bg-[#1A1C21] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#2E3036] dark:bg-[#F59E0B] dark:text-[#1A1C21] dark:hover:bg-[#D97707]"
                        >
                            Kelola Unit
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</x-filament-widgets::widget>
