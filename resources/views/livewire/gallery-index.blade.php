@php
    $lightboxItems = $items->map(fn ($item) => [
        'src' => asset('storage/' . $item->image),
        'title' => $item->title,
        'category' => $item->category,
        'customer' => $item->customer_name ?: 'Pelanggan Motive.id',
        'caption' => $item->caption ?: '',
        'date' => $item->taken_at?->translatedFormat('d M Y') ?? '',
    ])->values()->all();
@endphp

<div
    x-data="{
        open: false,
        activeIndex: 0,
        photos: @js($lightboxItems),
        openModal(idx) {
            this.activeIndex = idx;
            this.open = true;
        },
        next() {
            if (!this.photos.length) return;
            this.activeIndex = (this.activeIndex + 1) % this.photos.length;
        },
        prev() {
            if (!this.photos.length) return;
            this.activeIndex = (this.activeIndex - 1 + this.photos.length) % this.photos.length;
        }
    }"
    @keydown.escape.window="open = false"
    @keydown.arrow-right.window="if (open) next()"
    @keydown.arrow-left.window="if (open) prev()"
>
    {{-- Hero Banner --}}
    <section class="relative overflow-hidden bg-[#0F172A] text-white">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(245,158,11,0.22),transparent_48%),radial-gradient(circle_at_bottom_left,rgba(16,185,129,0.14),transparent_45%)]"></div>
        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 md:py-20 text-center">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-500/15 border border-amber-400/30 text-amber-300 text-xs font-bold tracking-wider uppercase mb-4">
                Dokumentasi &amp; Bukti Kepercayaan
            </span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight">
                Galeri <span class="text-amber-400">Pelanggan</span> Motive.id
            </h1>
            <p class="mt-3 text-slate-300 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Momen serah terima armada, perjalanan wisata keluarga, acara pernikahan VIP, hingga perjalanan dinas korporat bersama pelanggan setia kami.
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        {{-- Category Filter Chips --}}
        <div class="flex flex-wrap items-center justify-center gap-2">
            <button
                type="button"
                wire:click="selectCategory('all')"
                class="px-4 py-2 rounded-full text-xs font-bold transition {{ $selectedCategory === 'all' ? 'bg-slate-900 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:border-amber-500 hover:text-slate-900' }}"
            >
                Semua Dokumentasi
            </button>
            @foreach($categories as $cat)
                <button
                    type="button"
                    wire:click="selectCategory('{{ $cat }}')"
                    class="px-4 py-2 rounded-full text-xs font-bold transition {{ $selectedCategory === $cat ? 'bg-slate-900 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:border-amber-500 hover:text-slate-900' }}"
                >
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        {{-- Photo Grid --}}
        @if($items->isEmpty())
            <div class="bg-white rounded-3xl border border-dashed border-slate-300 py-16 px-6 text-center">
                <p class="text-base font-bold text-slate-800">Belum ada dokumentasi di kategori ini.</p>
                <p class="text-xs text-slate-500 mt-1">Foto dokumentasi pelanggan dapat ditambahkan melalui Admin &rarr; Galeri Pelanggan.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($items as $index => $item)
                    <article
                        @click="openModal({{ $index }})"
                        class="group cursor-pointer bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl transition flex flex-col"
                    >
                        <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
                            <img
                                src="{{ asset('storage/' . $item->image) }}"
                                alt="{{ $item->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                loading="lazy"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition flex items-end justify-between p-4">
                                <span class="text-xs font-bold text-white">Klik untuk perbesar</span>
                                <span class="w-8 h-8 rounded-full bg-amber-500 text-slate-900 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                                </span>
                            </div>
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-slate-900/80 backdrop-blur text-white text-[10px] font-bold">
                                {{ $item->category }}
                            </span>
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between gap-3">
                            <div>
                                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-amber-600 transition line-clamp-1">
                                    {{ $item->title }}
                                </h2>
                                @if($item->caption)
                                    <p class="mt-1 text-xs text-slate-600 leading-relaxed line-clamp-2">{{ $item->caption }}</p>
                                @endif
                            </div>

                            <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-[11px] text-slate-500">
                                <span class="font-bold text-slate-700">{{ $item->customer_name ?: 'Pelanggan Motive.id' }}</span>
                                <span>{{ $item->taken_at?->translatedFormat('d M Y') ?? '' }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Lightbox Modal --}}
    <div
        x-show="open"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/90 backdrop-blur-sm"
        @click.self="open = false"
    >
        <div class="relative w-full max-w-4xl">
            <button
                type="button"
                @click="open = false"
                aria-label="Tutup lightbox"
                class="absolute -top-11 right-0 flex h-9 w-9 items-center justify-center rounded-full bg-white/15 text-white hover:bg-amber-500 hover:text-slate-900 transition"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="relative rounded-3xl overflow-hidden bg-slate-900 border border-white/10 shadow-2xl">
                <template x-if="photos[activeIndex]">
                    <div>
                        <div class="relative bg-black flex items-center justify-center max-h-[70vh] overflow-hidden">
                            <img :src="photos[activeIndex].src" :alt="photos[activeIndex].title" class="w-full max-h-[70vh] object-contain">

                            <template x-if="photos.length > 1">
                                <div>
                                    <button type="button" @click="prev()" class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/60 hover:bg-amber-500 text-white hover:text-slate-900 flex items-center justify-center transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                    </button>
                                    <button type="button" @click="next()" class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/60 hover:bg-amber-500 text-white hover:text-slate-900 flex items-center justify-center transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                    </button>
                                </div>
                            </template>
                        </div>

                        <div class="p-5 sm:p-6 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-400" x-text="photos[activeIndex].category"></span>
                                <h3 class="text-base sm:text-lg font-extrabold mt-0.5" x-text="photos[activeIndex].title"></h3>
                                <p class="text-xs text-slate-300 mt-1" x-show="photos[activeIndex].caption" x-text="photos[activeIndex].caption"></p>
                            </div>
                            <div class="text-xs text-slate-400 sm:text-right shrink-0">
                                <p class="font-bold text-white" x-text="photos[activeIndex].customer"></p>
                                <p x-text="photos[activeIndex].date"></p>
                                <p class="mt-1 text-[11px] font-mono text-amber-400" x-text="(activeIndex + 1) + ' / ' + photos.length"></p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
