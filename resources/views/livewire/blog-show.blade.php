@php
    $articleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $post->title,
        'description' => $post->meta_description ?: ($post->excerpt ?: str(strip_tags($post->content))->limit(155)->toString()),
        'image' => $post->thumbnail ? asset('storage/' . $post->thumbnail) : asset('images/logo.png'),
        'datePublished' => ($post->published_at ?? $post->created_at)?->toAtomString(),
        'dateModified' => $post->updated_at?->toAtomString(),
        'author' => [
            '@type' => 'Person',
            'name' => $post->author?->name ?? 'Tim Motive.id',
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'Motive.id',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('images/logo.png'),
            ],
        ],
        'mainEntityOfPage' => url()->current(),
    ];
@endphp

<div>
    <script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        {{-- Breadcrumb --}}
        <nav class="flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-500 mb-6">
            <a href="{{ route('home') }}" wire:navigate class="hover:text-amber-600 transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('blog.index') }}" wire:navigate class="hover:text-amber-600 transition">Blog</a>
            @if($post->category)
                <span>/</span>
                <span class="text-slate-700">{{ $post->category->name }}</span>
            @endif
        </nav>

        {{-- Article Header --}}
        <header class="space-y-4">
            <div class="flex flex-wrap items-center gap-2.5 text-xs font-bold">
                @if($post->category)
                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800">{{ $post->category->name }}</span>
                @endif
                <span class="text-slate-500 font-medium">{{ $post->published_at?->translatedFormat('d F Y') }}</span>
                <span class="text-slate-300">&bull;</span>
                <span class="text-slate-500 font-medium">{{ $post->reading_time }} menit baca</span>
                <span class="text-slate-300">&bull;</span>
                <span class="text-slate-500 font-medium">{{ number_format((int) $post->views_count) }} kali dibaca</span>
            </div>

            <h1 class="text-2xl sm:text-4xl font-black text-slate-900 leading-tight tracking-tight">
                {{ $post->title }}
            </h1>

            @if($post->excerpt)
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    {{ $post->excerpt }}
                </p>
            @endif

            <div class="flex items-center justify-between gap-4 pt-3 border-t border-slate-200">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-slate-900 text-amber-400 font-extrabold text-xs flex items-center justify-center">
                        {{ strtoupper(substr($post->author?->name ?? 'M', 0, 1)) }}
                    </div>
                    <div class="text-xs">
                        <p class="font-bold text-slate-900">{{ $post->author?->name ?? 'Tim Editorial Motive.id' }}</p>
                        <p class="text-slate-500">Motive.id Official Blog</p>
                    </div>
                </div>

                {{-- Share Buttons --}}
                <div x-data="{ copied: false }" class="flex items-center gap-2">
                    <a
                        href="https://wa.me/?text={{ urlencode($post->title . ' - ' . url()->current()) }}"
                        target="_blank"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-bold border border-emerald-200 transition"
                    >
                        <span>Share WA</span>
                    </a>
                    <button
                        type="button"
                        @click="navigator.clipboard?.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000)"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-bold transition"
                    >
                        <span x-text="copied ? '✓ Tersalin' : 'Salin Link'"></span>
                    </button>
                </div>
            </div>
        </header>

        {{-- Cover Image --}}
        @if($post->thumbnail)
            <div class="mt-7 rounded-3xl overflow-hidden bg-slate-100 border border-slate-200 aspect-video shadow-sm">
                <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        {{-- Article Body --}}
        <div class="mt-8 bg-white rounded-3xl border border-slate-200 p-6 sm:p-10 shadow-sm text-slate-700 text-sm sm:text-base leading-relaxed space-y-4 [&_h2]:text-xl [&_h2]:sm:text-2xl [&_h2]:font-extrabold [&_h2]:text-slate-900 [&_h2]:mt-6 [&_h2]:mb-2 [&_h3]:text-lg [&_h3]:font-bold [&_h3]:text-slate-900 [&_h3]:mt-5 [&_ul]:list-disc [&_ul]:pl-6 [&_ul]:space-y-1.5 [&_ol]:list-decimal [&_ol]:pl-6 [&_ol]:space-y-1.5 [&_blockquote]:border-l-4 [&_blockquote]:border-amber-500 [&_blockquote]:pl-4 [&_blockquote]:italic [&_blockquote]:text-slate-600 [&_a]:text-amber-600 [&_a]:underline [&_img]:rounded-2xl [&_img]:my-4">
            {!! $post->content !!}
        </div>

        {{-- Rental Conversion CTA --}}
        <div class="mt-10 rounded-3xl bg-[#0F172A] text-white p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-400">Siap Jalan Bersama Motive.id</span>
                <h2 class="text-xl sm:text-2xl font-extrabold mt-1">Butuh Mobil Nyaman untuk Perjalanan Ini?</h2>
                <p class="text-xs sm:text-sm text-slate-300 mt-1">Armada terbaru 2023–2024, bisa lepas kunci atau dengan sopir berpengalaman.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('home') }}#fleet" class="px-5 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-900 font-extrabold text-xs sm:text-sm transition">
                    Lihat Pilihan Armada
                </a>
                <a href="https://wa.me/6281234567890" target="_blank" class="px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm border border-white/15 transition">
                    Chat WhatsApp
                </a>
            </div>
        </div>

        {{-- Related Articles --}}
        @if($relatedPosts->isNotEmpty())
            <section class="mt-14">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">Artikel Terkait Lainnya</h2>
                    <a href="{{ route('blog.index') }}" wire:navigate class="text-xs font-bold text-amber-600 hover:text-amber-700">
                        Semua Artikel &rarr;
                    </a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedPosts as $rel)
                        <a href="{{ route('blog.show', $rel->slug) }}" wire:navigate class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition group flex flex-col">
                            <div class="aspect-video bg-slate-100 overflow-hidden">
                                @if($rel->thumbnail)
                                    <img src="{{ asset('storage/' . $rel->thumbnail) }}" alt="{{ $rel->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                                @endif
                            </div>
                            <div class="p-4 flex-1 flex flex-col justify-between">
                                <div>
                                    <span class="text-[10px] font-bold text-amber-600 uppercase">{{ $rel->category?->name ?? 'Blog' }}</span>
                                    <h3 class="mt-1 text-sm font-extrabold text-slate-900 group-hover:text-amber-600 transition line-clamp-2">
                                        {{ $rel->title }}
                                    </h3>
                                </div>
                                <span class="mt-3 text-[11px] text-slate-400">{{ $rel->published_at?->translatedFormat('d M Y') }} &bull; {{ $rel->reading_time }} mnt</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
</div>
