@php
    $record = $getRecord();
@endphp

@if($record instanceof \App\Models\Payment)
    @php
        $statusMap = [
            'success' => ['label' => 'Berhasil (Lunas)', 'bg' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300', 'dot' => 'bg-emerald-500'],
            'pending' => ['label' => 'Menunggu', 'bg' => 'bg-amber-100 text-amber-800 dark:bg-amber-500/15 dark:text-amber-300', 'dot' => 'bg-amber-500'],
            'failed'  => ['label' => 'Gagal', 'bg' => 'bg-rose-100 text-rose-800 dark:bg-rose-500/15 dark:text-rose-300', 'dot' => 'bg-rose-500'],
            'expired' => ['label' => 'Kadaluwarsa', 'bg' => 'bg-slate-100 text-slate-700 dark:bg-slate-700/50 dark:text-slate-300', 'dot' => 'bg-slate-400'],
        ];
        $st = $statusMap[$record->status] ?? ['label' => ucfirst((string) $record->status), 'bg' => 'bg-slate-100 text-slate-700', 'dot' => 'bg-slate-400'];

        $methodStyle = match ($record->payment_method) {
            'midtrans', 'xendit' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-500/15 dark:text-indigo-300',
            'cash' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300',
            default => 'bg-amber-100 text-amber-800 dark:bg-amber-500/15 dark:text-amber-300',
        };
    @endphp
    <div class="flex flex-col gap-4">
        <div class="flex items-center justify-between gap-2">
            <span class="motive-card-header-id motive-mono text-xs font-semibold tracking-tight text-[#1A1B22] dark:text-[#E3E1EC]">
                {{ $record->payment_code }}
            </span>
            <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $st['bg'] }}">
                <span class="h-1.5 w-1.5 rounded-full {{ $st['dot'] }}"></span>
                {{ $st['label'] }}
            </span>
        </div>

        <div class="flex flex-col gap-0.5">
            <span class="text-[11px] font-medium text-[#76777B] dark:text-[#909095]">Total Pembayaran</span>
            <p class="motive-headline text-2xl font-normal tabular-nums text-[#1A1B22] dark:text-[#E3E1EC]">
                IDR {{ number_format((float) $record->amount, 0, ',', '.') }}
            </p>
        </div>

        <dl class="grid grid-cols-2 gap-x-3 gap-y-2.5 border-t border-[#C6C6CB]/50 pt-3 dark:border-[#46474B]/70">
            <div class="col-span-2 flex items-center justify-between gap-2">
                <dt class="text-[11px] font-medium text-[#76777B] dark:text-[#909095]">Pelanggan</dt>
                <dd class="truncate text-right text-xs font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">
                    {{ $record->booking?->customer_name ?? '-' }}
                </dd>
            </div>
            <div class="flex flex-col gap-0.5">
                <dt class="text-[11px] font-medium text-[#76777B] dark:text-[#909095]">Kode Booking</dt>
                <dd class="motive-mono text-xs font-medium text-[#1A1B22] dark:text-[#E3E1EC]">
                    {{ $record->booking?->booking_code ?? '-' }}
                </dd>
            </div>
            <div class="flex flex-col items-end gap-0.5">
                <dt class="text-[11px] font-medium text-[#76777B] dark:text-[#909095]">Metode</dt>
                <dd>
                    <span class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-semibold capitalize {{ $methodStyle }}">
                        {{ $record->payment_method }}
                    </span>
                </dd>
            </div>
        </dl>

        <div class="flex items-center justify-between border-t border-[#C6C6CB]/40 pt-2.5 text-[11px] tabular-nums text-[#76777B] dark:border-[#46474B]/60 dark:text-[#909095]">
            <span>{{ $record->created_at?->translatedFormat('d M Y · H:i') }}</span>
            @if($record->booking?->car?->name)
                <span class="truncate max-w-[55%] text-right">{{ $record->booking->car->name }}</span>
            @endif
        </div>
    </div>

@elseif($record instanceof \App\Models\Booking)
    @php
        $bookingStatus = [
            'ongoing'   => ['label' => 'Berjalan', 'bg' => 'bg-amber-100 text-amber-800 dark:bg-amber-500/15 dark:text-amber-300', 'dot' => 'bg-amber-500'],
            'approved'  => ['label' => 'Disetujui', 'bg' => 'bg-sky-100 text-sky-800 dark:bg-sky-500/15 dark:text-sky-300', 'dot' => 'bg-sky-500'],
            'completed' => ['label' => 'Selesai', 'bg' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300', 'dot' => 'bg-emerald-500'],
            'pending'   => ['label' => 'Pending', 'bg' => 'bg-orange-100 text-orange-800 dark:bg-orange-500/15 dark:text-orange-300', 'dot' => 'bg-orange-500'],
            'rejected'  => ['label' => 'Ditolak', 'bg' => 'bg-rose-100 text-rose-800 dark:bg-rose-500/15 dark:text-rose-300', 'dot' => 'bg-rose-500'],
            'canceled'  => ['label' => 'Dibatalkan', 'bg' => 'bg-slate-100 text-slate-700 dark:bg-slate-700/50 dark:text-slate-300', 'dot' => 'bg-slate-400'],
        ];
        $st = $bookingStatus[$record->status] ?? ['label' => ucfirst((string) $record->status), 'bg' => 'bg-slate-100 text-slate-700', 'dot' => 'bg-slate-400'];

        $payBadge = match ($record->payment_status) {
            'paid' => ['label' => 'Lunas', 'class' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300'],
            'partial' => ['label' => 'DP', 'class' => 'bg-amber-100 text-amber-800 dark:bg-amber-500/15 dark:text-amber-300'],
            'refunded' => ['label' => 'Refund', 'class' => 'bg-slate-100 text-slate-700 dark:bg-slate-700/50 dark:text-slate-300'],
            default => ['label' => 'Belum Bayar', 'class' => 'bg-rose-100 text-rose-800 dark:bg-rose-500/15 dark:text-rose-300'],
        };
    @endphp
    <div class="flex flex-col gap-4">
        <div class="flex items-center justify-between gap-2">
            <span class="motive-card-header-id motive-mono text-xs font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">
                {{ $record->booking_code }}
            </span>
            <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $st['bg'] }}">
                <span class="h-1.5 w-1.5 rounded-full {{ $st['dot'] }}"></span>
                {{ $st['label'] }}
            </span>
        </div>

        <div class="flex flex-col gap-0.5">
            <span class="text-[11px] font-medium text-[#76777B] dark:text-[#909095]">Total Biaya Sewa</span>
            <p class="motive-headline text-2xl font-normal tabular-nums text-[#1A1B22] dark:text-[#E3E1EC]">
                IDR {{ number_format((float) $record->total_amount, 0, ',', '.') }}
            </p>
        </div>

        <dl class="grid grid-cols-2 gap-x-3 gap-y-2.5 border-t border-[#C6C6CB]/50 pt-3 dark:border-[#46474B]/70">
            <div class="col-span-2 flex items-center justify-between gap-2">
                <dt class="text-[11px] font-medium text-[#76777B] dark:text-[#909095]">Penyewa</dt>
                <dd class="truncate text-right text-xs font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">
                    {{ $record->customer_name }}
                </dd>
            </div>
            <div class="col-span-2 flex items-center justify-between gap-2">
                <dt class="text-[11px] font-medium text-[#76777B] dark:text-[#909095]">Unit Mobil</dt>
                <dd class="truncate text-right text-xs font-medium text-[#46474B] dark:text-[#C6C6CB]">
                    {{ $record->car?->name ?? '-' }}
                </dd>
            </div>
            <div class="flex flex-col gap-0.5">
                <dt class="text-[11px] font-medium text-[#76777B] dark:text-[#909095]">Durasi &amp; Layanan</dt>
                <dd class="text-xs font-medium text-[#1A1B22] dark:text-[#E3E1EC]">
                    {{ $record->total_days }} Hari &bull; {{ $record->rental_type === 'with_driver' ? 'Sopir' : 'Lepas Kunci' }}
                </dd>
            </div>
            <div class="flex flex-col items-end gap-0.5">
                <dt class="text-[11px] font-medium text-[#76777B] dark:text-[#909095]">Pembayaran</dt>
                <dd>
                    <span class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $payBadge['class'] }}">
                        {{ $payBadge['label'] }}
                    </span>
                </dd>
            </div>
        </dl>

        <div class="flex items-center justify-between border-t border-[#C6C6CB]/40 pt-2.5 text-[11px] tabular-nums text-[#76777B] dark:border-[#46474B]/60 dark:text-[#909095]">
            <span>{{ $record->start_date?->format('d M Y') }} &rarr; {{ $record->end_date?->format('d M Y') }}</span>
            <span>{{ $record->customer_phone }}</span>
        </div>
    </div>

@elseif($record instanceof \App\Models\Car)
    @php
        $imgCount = count($record->all_images);
    @endphp
    <div class="flex flex-col gap-3.5">
        <div class="flex items-center justify-between gap-2">
            <span class="motive-card-header-id motive-mono text-xs font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">
                {{ $record->plate_number }}
            </span>
            <span @class([
                'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold',
                'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300' => $record->is_available,
                'bg-rose-100 text-rose-800 dark:bg-rose-500/15 dark:text-rose-300' => ! $record->is_available,
            ])>
                <span @class(['h-1.5 w-1.5 rounded-full', 'bg-emerald-500' => $record->is_available, 'bg-rose-500' => ! $record->is_available])></span>
                {{ $record->is_available ? 'Tersedia' : 'Disewa' }}
            </span>
        </div>

        <div class="relative aspect-video overflow-hidden rounded-xl bg-[#EEEDF7] dark:bg-[#12131A]">
            @if($record->image)
                <img src="{{ asset('storage/' . $record->image) }}" alt="{{ $record->name }}" class="h-full w-full object-cover" loading="lazy">
            @else
                <div class="flex h-full w-full items-center justify-center text-xs text-[#76777B]">Belum ada foto</div>
            @endif
            @if($imgCount > 1)
                <span class="motive-mono absolute right-2 top-2 rounded-full bg-black/60 px-2 py-0.5 text-[10px] font-medium text-white">
                    {{ $imgCount }} foto
                </span>
            @endif
        </div>

        <div class="flex flex-col gap-0.5">
            <span class="text-[11px] font-medium text-[#76777B] dark:text-[#909095]">{{ $record->brand?->name ?? '-' }} &bull; {{ $record->year }}</span>
            <h3 class="truncate text-sm font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">{{ $record->name }}</h3>
            <p class="motive-headline mt-0.5 text-xl font-normal tabular-nums text-[#1A1B22] dark:text-[#E3E1EC]">
                IDR {{ number_format((float) $record->price_per_day, 0, ',', '.') }}
                <span class="font-sans text-[11px] text-[#76777B] dark:text-[#909095]">/hari</span>
            </p>
        </div>

        <dl class="grid grid-cols-2 gap-x-3 gap-y-2 border-t border-[#C6C6CB]/50 pt-3 text-xs dark:border-[#46474B]/70">
            <div>
                <dt class="text-[11px] text-[#76777B] dark:text-[#909095]">Kategori</dt>
                <dd class="font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">{{ $record->category?->name ?? '-' }}</dd>
            </div>
            <div class="text-right">
                <dt class="text-[11px] text-[#76777B] dark:text-[#909095]">Spesifikasi</dt>
                <dd class="font-medium capitalize text-[#1A1B22] dark:text-[#E3E1EC]">{{ $record->transmission }} &bull; {{ $record->seat }} Kursi</dd>
            </div>
        </dl>
    </div>

@elseif($record instanceof \App\Models\PromoBanner)
    <div class="flex flex-col gap-3.5">
        <div class="flex items-center justify-between gap-2">
            <span class="motive-card-header-id truncate text-sm font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">
                {{ $record->title }}
            </span>
            <span @class([
                'inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold',
                'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300' => $record->is_active,
                'bg-slate-100 text-slate-700 dark:bg-slate-700/50 dark:text-slate-300' => ! $record->is_active,
            ])>
                <span @class(['h-1.5 w-1.5 rounded-full', 'bg-emerald-500' => $record->is_active, 'bg-slate-400' => ! $record->is_active])></span>
                {{ $record->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>

        <div class="aspect-video overflow-hidden rounded-xl bg-[#EEEDF7] dark:bg-[#12131A]">
            @if($record->image)
                <img src="{{ asset('storage/' . $record->image) }}" alt="{{ $record->title }}" class="h-full w-full object-cover" loading="lazy">
            @endif
        </div>

        <dl class="grid grid-cols-2 gap-x-3 gap-y-2 border-t border-[#C6C6CB]/50 pt-3 text-xs dark:border-[#46474B]/70">
            <div class="col-span-2 flex items-center justify-between gap-2">
                <dt class="text-[11px] text-[#76777B] dark:text-[#909095]">Link Tujuan</dt>
                <dd class="truncate text-right font-medium text-[#1A1B22] dark:text-[#E3E1EC]">
                    {{ $record->link_url ?: 'Tanpa Link' }}
                </dd>
            </div>
            <div>
                <dt class="text-[11px] text-[#76777B] dark:text-[#909095]">Periode</dt>
                <dd class="font-medium text-[#1A1B22] dark:text-[#E3E1EC]">
                    {{ $record->start_date?->format('d M Y') ?? 'Mulai sekarang' }}
                </dd>
            </div>
            <div class="text-right">
                <dt class="text-[11px] text-[#76777B] dark:text-[#909095]">Prioritas</dt>
                <dd class="motive-mono font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">#{{ $record->sort_order }}</dd>
            </div>
        </dl>
    </div>

@elseif($record instanceof \App\Models\HeroBackground)
    <div class="flex flex-col gap-3.5">
        <div class="flex items-center justify-between gap-2">
            <span class="motive-card-header-id truncate text-sm font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">
                {{ $record->title }}
            </span>
            <span @class([
                'inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold',
                'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300' => $record->is_active,
                'bg-slate-100 text-slate-700 dark:bg-slate-700/50 dark:text-slate-300' => ! $record->is_active,
            ])>
                <span @class(['h-1.5 w-1.5 rounded-full', 'bg-emerald-500' => $record->is_active, 'bg-slate-400' => ! $record->is_active])></span>
                {{ $record->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>

        <div class="aspect-video overflow-hidden rounded-xl bg-slate-900">
            @if($record->image)
                <img src="{{ asset('storage/' . $record->image) }}" alt="{{ $record->title }}" class="h-full w-full object-cover" style="opacity: {{ ($record->opacity ?? 50) / 100 }};" loading="lazy">
            @else
                <div class="flex h-full w-full items-center justify-center text-xs text-slate-400">Default Background</div>
            @endif
        </div>

        <dl class="grid grid-cols-2 gap-x-3 gap-y-2 border-t border-[#C6C6CB]/50 pt-3 text-xs dark:border-[#46474B]/70">
            <div>
                <dt class="text-[11px] text-[#76777B] dark:text-[#909095]">Opacity</dt>
                <dd class="motive-mono font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">{{ $record->opacity ?? 50 }}%</dd>
            </div>
            <div class="text-right">
                <dt class="text-[11px] text-[#76777B] dark:text-[#909095]">Prioritas</dt>
                <dd class="motive-mono font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">#{{ $record->sort_order }}</dd>
            </div>
        </dl>
    </div>

@elseif($record instanceof \App\Models\BlogPost)
    <div class="flex flex-col gap-3.5">
        <div class="flex items-center justify-between gap-2">
            <span class="motive-card-header-id truncate text-xs font-semibold text-[#76777B] dark:text-[#909095]">
                {{ $record->category?->name ?? 'Artikel' }}
            </span>
            <span @class([
                'inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold',
                'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300' => $record->status === 'published',
                'bg-slate-100 text-slate-700 dark:bg-slate-700/50 dark:text-slate-300' => $record->status !== 'published',
            ])>
                <span @class(['h-1.5 w-1.5 rounded-full', 'bg-emerald-500' => $record->status === 'published', 'bg-slate-400' => $record->status !== 'published'])></span>
                {{ $record->status === 'published' ? 'Published' : 'Draft' }}
            </span>
        </div>

        <div class="aspect-video overflow-hidden rounded-xl bg-[#EEEDF7] dark:bg-[#12131A]">
            @if($record->thumbnail)
                <img src="{{ asset('storage/' . $record->thumbnail) }}" alt="{{ $record->title }}" class="h-full w-full object-cover" loading="lazy">
            @else
                <div class="flex h-full w-full items-center justify-center text-xs text-[#76777B]">Tanpa Cover</div>
            @endif
        </div>

        <div class="flex flex-col gap-1">
            <h3 class="line-clamp-2 text-sm font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">{{ $record->title }}</h3>
            @if($record->excerpt)
                <p class="line-clamp-2 text-xs text-[#46474B] dark:text-[#C6C6CB]">{{ $record->excerpt }}</p>
            @endif
        </div>

        <div class="flex items-center justify-between border-t border-[#C6C6CB]/40 pt-2.5 text-[11px] tabular-nums text-[#76777B] dark:border-[#46474B]/60 dark:text-[#909095]">
            <span>{{ $record->published_at?->translatedFormat('d M Y') ?? 'Draft' }}</span>
            <span>{{ number_format((int) $record->views_count) }} views &bull; {{ $record->reading_time }} mnt</span>
        </div>
    </div>

@elseif($record instanceof \App\Models\Gallery)
    <div class="flex flex-col gap-3.5">
        <div class="flex items-center justify-between gap-2">
            <span class="motive-card-header-id motive-mono text-xs font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">
                Urutan #{{ $record->sort_order }}
            </span>
            <span @class([
                'inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold',
                'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300' => $record->is_active,
                'bg-slate-100 text-slate-700 dark:bg-slate-700/50 dark:text-slate-300' => ! $record->is_active,
            ])>
                <span @class(['h-1.5 w-1.5 rounded-full', 'bg-emerald-500' => $record->is_active, 'bg-slate-400' => ! $record->is_active])></span>
                {{ $record->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>

        <div class="relative aspect-video overflow-hidden rounded-xl bg-[#EEEDF7] dark:bg-[#12131A]">
            @if($record->image)
                <img src="{{ asset('storage/' . $record->image) }}" alt="{{ $record->title }}" class="h-full w-full object-cover" loading="lazy">
            @endif
            <span class="absolute left-2 top-2 rounded-full bg-black/60 px-2.5 py-0.5 text-[10px] font-semibold text-white">
                {{ $record->category }}
            </span>
        </div>

        <div class="flex flex-col gap-0.5">
            <h3 class="line-clamp-1 text-sm font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">{{ $record->title }}</h3>
            <p class="text-xs text-[#46474B] dark:text-[#C6C6CB]">{{ $record->customer_name ?: 'Pelanggan Motive.id' }}</p>
        </div>

        <div class="flex items-center justify-between border-t border-[#C6C6CB]/40 pt-2.5 text-[11px] tabular-nums text-[#76777B] dark:border-[#46474B]/60 dark:text-[#909095]">
            <span>{{ $record->taken_at?->translatedFormat('d M Y') ?? '-' }}</span>
            <span>{{ $record->category }}</span>
        </div>
    </div>

@elseif($record instanceof \App\Models\User)
    <div class="flex flex-col gap-4">
        <div class="flex items-center justify-between gap-2">
            <span class="motive-card-header-id truncate text-sm font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">{{ $record->name }}</span>
            <span @class([
                'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold',
                'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/15 dark:text-emerald-300' => $record->is_active,
                'bg-slate-100 text-slate-700 dark:bg-slate-700/50 dark:text-slate-300' => ! $record->is_active,
            ])>
                <span @class(['h-1.5 w-1.5 rounded-full', 'bg-emerald-500' => $record->is_active, 'bg-slate-400' => ! $record->is_active])></span>
                {{ $record->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>

        <div class="flex flex-col gap-0.5">
            <span class="text-[11px] font-medium text-[#76777B] dark:text-[#909095]">Email Akun</span>
            <p class="truncate text-sm font-medium text-[#1A1B22] dark:text-[#E3E1EC]">{{ $record->email }}</p>
        </div>

        <dl class="grid grid-cols-2 gap-x-3 gap-y-2 border-t border-[#C6C6CB]/50 pt-3 dark:border-[#46474B]/70">
            <div>
                <dt class="text-[11px] text-[#76777B] dark:text-[#909095]">WhatsApp / HP</dt>
                <dd class="motive-mono text-xs font-medium text-[#1A1B22] dark:text-[#E3E1EC]">{{ $record->phone ?? '-' }}</dd>
            </div>
            <div class="text-right">
                <dt class="text-[11px] text-[#76777B] dark:text-[#909095]">Role</dt>
                <dd class="mt-0.5 flex flex-wrap justify-end gap-1">
                    @forelse($record->roles as $role)
                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-semibold capitalize text-amber-800 dark:bg-amber-500/15 dark:text-amber-300">
                            {{ $role->name }}
                        </span>
                    @empty
                        <span class="text-xs text-[#76777B]">-</span>
                    @endforelse
                </dd>
            </div>
        </dl>
    </div>

@else
    <div class="flex flex-col gap-3">
        <div class="flex items-center justify-between gap-2">
            <span class="motive-card-header-id text-base font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">{{ $record->name ?? ('#' . $record->getKey()) }}</span>
            @if(! empty($record->slug))
                <span class="motive-mono rounded-full bg-[#EEEDF7] px-2.5 py-0.5 text-[11px] font-medium text-[#46474B] dark:bg-[#292931] dark:text-[#C6C6CB]">
                    {{ $record->slug }}
                </span>
            @endif
        </div>

        <div class="flex items-center justify-between border-t border-[#C6C6CB]/40 pt-2.5 text-[11px] tabular-nums text-[#76777B] dark:border-[#46474B]/60 dark:text-[#909095]">
            <span>Dibuat: {{ $record->created_at?->translatedFormat('d M Y · H:i') ?? '-' }}</span>
            @if(method_exists($record, 'cars'))
                <span class="font-semibold text-[#1A1B22] dark:text-[#E3E1EC]">{{ $record->cars()->count() }} Unit</span>
            @endif
        </div>
    </div>
@endif
