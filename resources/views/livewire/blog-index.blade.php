<div>
    {{-- Hero Banner --}}
    <section class="relative overflow-hidden bg-[#0F172A] text-white">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(245,158,11,0.22),transparent_48%),radial-gradient(circle_at_bottom_left,rgba(16,185,129,0.14),transparent_45%)]"></div>
        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 md:py-20 text-center">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-500/15 border border-amber-400/30 text-amber-300 text-xs font-bold tracking-wider uppercase mb-4">
                Blog &amp; Inspirasi Perjalanan
            </span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight">
                Panduan, Tips &amp; Review <span class="text-amber-400">Armada</span>
            </h1>
            <p class="mt-3 text-slate-300 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Temukan tips sewa mobil lepas kunci, rekomendasi rute wisata terbaik, hingga perbandingan unit terbaru agar perjalanan Anda makin nyaman.
            </p>

            {{-- Live Search Input --}}
            <div class="mt-7 max-w-xl mx-auto">
                <div class="relative">
                    <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input
                        type="search"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Cari artikel tips sewa, wisata, atau review mobil..."
                        class="w-full pl-12 pr-4 py-3.5 rounded-2xl bg-white/10 border border-white/15 text-sm text-white placeholder:text-slate-400 backdrop-blur focus:bg-white/15 focus:border-amber-400 focus:outline-none transition"
                    >
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
        {{-- Category Filter Chips --}}
        <div class="flex flex-wrap items-center justify-center gap-2">
            <button
                type="button"
                wire:click="selectCategory('all')"
                class="px-4 py-2 rounded-full text-xs font-bold transition {{ $selectedCategory === 'all' ? 'bg-slate-900 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:border-amber-500 hover:text-slate-900' }}"
            >
                Semua Artikel
            </button>

            @foreach($categories as $cat)
                <button
                    type="button"
                    wire:click="selectCategory('{{ $cat->slug }}')"
                    class="px-4 py-2 rounded-full text-xs font-bold transition {{ $selectedCategory === $cat->slug ? 'bg-slate-900 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:border-amber-500 hover:text-slate-900' }}"
                >
                    {{ $cat->name }}
                    <span class="ml-1 opacity-70">({{ $cat->posts_count }})</span>
                </button>
            @endforeach
        </div>

        {{-- Featured Article --}}
        @if($featuredPost)
            <article class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl transition grid grid-cols-1 lg:grid-cols-12">
                <a href="{{ route('blog.show', $featuredPost->slug) }}" wire:navigate class="lg:col-span-6 aspect-video lg:aspect-auto bg-slate-100 overflow-hidden block">
                    @if($featuredPost->thumbnail)
                        <img src="{{ asset('storage/' . $featuredPost->thumbnail) }}" alt="{{ $featuredPost->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">Motive Blog</div>
                    @endif
                </a>
                <div class="lg:col-span-6 p-6 sm:p-8 flex flex-col justify-between gap-5">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                            <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800">Artikel Terbaru</span>
                            @if($featuredPost->category)
                                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700">{{ $featuredPost->category->name }}</span>
                            @endif
                            <span class="text-slate-400 font-medium">{{ $featuredPost->reading_time }} mnt baca</span>
                        </div>
                        <a href="{{ route('blog.show', $featuredPost->slug) }}" wire:navigate class="block mt-3">
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-snug hover:text-amber-600 transition">
                                {{ $featuredPost->title }}
                            </h2>
                        </a>
                        <p class="mt-3 text-sm text-slate-600 leading-relaxed line-clamp-3">
                            {{ $featuredPost->excerpt ?: str(strip_tags($featuredPost->content))->limit(180) }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                        <div class="text-xs text-slate-500">
                            <span class="font-bold text-slate-800">{{ $featuredPost->author?->name ?? 'Tim Motive.id' }}</span>
                            &bull; {{ $featuredPost->published_at?->translatedFormat('d M Y') }}
                        </div>
                        <a href="{{ route('blog.show', $featuredPost->slug) }}" wire:navigate class="inline-flex items-center gap-1.5 text-xs font-extrabold text-amber-600 hover:text-amber-700">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </div>
            </article>
        @endif

        {{-- Article Grid --}}
        @if($posts->isEmpty() && ! $featuredPost)
            <div class="bg-white rounded-3xl border border-dashed border-slate-300 py-16 px-6 text-center">
                <p class="text-base font-bold text-slate-800">Belum ada artikel yang cocok.</p>
                <p class="text-xs text-slate-500 mt-1">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
            </div>
        @elseif($posts->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($posts as $post)
                    <article class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl transition flex flex-col justify-between group">
                        <div>
                            <a href="{{ route('blog.show', $post->slug) }}" wire:navigate class="block aspect-video bg-slate-100 overflow-hidden relative">
                                @if($post->thumbnail)
                                    <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-400 text-xs">Motive Blog</div>
                                @endif
                                @if($post->category)
                                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-slate-900/80 backdrop-blur text-white text-[10px] font-bold">
                                        {{ $post->category->name }}
                                    </span>
                                @endif
                            </a>

                            <div class="p-6">
                                <div class="flex items-center gap-2 text-[11px] text-slate-400 font-medium">
                                    <span>{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $post->reading_time }} mnt baca</span>
                                </div>
                                <a href="{{ route('blog.show', $post->slug) }}" wire:navigate class="block mt-2">
                                    <h3 class="text-base font-extrabold text-slate-900 leading-snug group-hover:text-amber-600 transition line-clamp-2">
                                        {{ $post->title }}
                                    </h3>
                                </a>
                                <p class="mt-2 text-xs text-slate-600 leading-relaxed line-clamp-3">
                                    {{ $post->excerpt ?: str(strip_tags($post->content))->limit(130) }}
                                </p>
                            </div>
                        </div>

                        <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500 font-medium">{{ number_format((int) $post->views_count) }} dibaca</span>
                            <a href="{{ route('blog.show', $post->slug) }}" wire:navigate class="font-extrabold text-amber-600 hover:text-amber-700">
                                Baca &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pt-4">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
</div>
