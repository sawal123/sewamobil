@php
    $seo = \App\Models\SeoSetting::current();
    $pageTitle = isset($title) && filled($title)
        ? $title . ' - ' . ($seo->site_name ?? 'Motive.id')
        : ($seo->meta_title ?? 'Sewa Mobil Lepas Kunci & Dengan Sopir Terpercaya | Motive.id');
    $pageDescription = $metaDescription ?? $seo->meta_description ?? 'Rental mobil lepas kunci & dengan sopir armada terbaru 2023–2024.';
    $pageKeywords = $metaKeywords ?? $seo->meta_keywords ?? 'sewa mobil, rental mobil, lepas kunci, dengan sopir';
    $pageOgImage = $ogImage ?? ($seo->og_image ? asset('storage/' . $seo->og_image) : asset('images/logo.png'));
    $canonicalUrl = url()->current();

    $schemaData = [
        '@context' => 'https://schema.org',
        '@type' => 'AutoRental',
        'name' => $seo->site_name ?? 'Motive.id',
        'description' => $pageDescription,
        'url' => url('/'),
        'logo' => asset('images/logo.png'),
        'image' => $pageOgImage,
        'telephone' => $seo->schema_phone ?? '+62-812-3456-7890',
        'priceRange' => $seo->schema_price_range ?? 'Rp 300.000 - Rp 2.500.000',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $seo->schema_address ?? 'Kantor Rental Utama Motive.id',
            'addressLocality' => $seo->schema_city ?? 'Malang',
            'addressCountry' => 'ID',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>

    <!-- Primary SEO Meta Tags -->
    <meta name="title" content="{{ $pageTitle }}">
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="keywords" content="{{ $pageKeywords }}">
    <meta name="robots" content="{{ $seo->robots ?? 'index, follow' }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    @if(filled($seo->google_site_verification))
        <meta name="google-site-verification" content="{{ $seo->google_site_verification }}">
    @endif

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $seo->site_name ?? 'Motive.id' }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:image" content="{{ $pageOgImage }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ $canonicalUrl }}">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $pageOgImage }}">

    <!-- Structured Data JSON-LD (AutoRental) -->
    <script type="application/ld+json">{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    @if(filled($seo->google_analytics_id))
        <!-- Google Analytics 4 -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $seo->google_analytics_id }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $seo->google_analytics_id }}');
        </script>
    @endif

    <!-- Favicon & PWA Meta -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#F59E0B">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Motive">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN for instant styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Alpine.js & Livewire Assets -->
    @livewireStyles
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased flex flex-col min-h-screen">
    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Motive Logo" class="w-10 h-10 rounded-xl object-contain shadow-sm">
                <div>
                    <span class="text-xl font-black tracking-tight text-slate-900">Motive<span class="text-amber-500">.id</span></span>
                    <span class="block text-[10px] font-semibold tracking-wider text-slate-500 uppercase -mt-1">Sewa Mobil Terpercaya</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-600">
                <a href="{{ route('home') }}" wire:navigate class="{{ request()->routeIs('home') ? 'text-amber-600 font-bold' : 'hover:text-amber-600' }} transition">Beranda</a>
                <a href="{{ route('fleet.index') }}" wire:navigate class="{{ request()->routeIs('fleet.*') ? 'text-amber-600 font-bold' : 'hover:text-amber-600' }} transition">Armada</a>
                <a href="{{ route('gallery.index') }}" wire:navigate class="{{ request()->routeIs('gallery.*') ? 'text-amber-600 font-bold' : 'hover:text-amber-600' }} transition">Galeri</a>
                <a href="{{ route('blog.index') }}" wire:navigate class="{{ request()->routeIs('blog.*') ? 'text-amber-600 font-bold' : 'hover:text-amber-600' }} transition">Blog</a>
                <a href="{{ route('booking.track') }}" wire:navigate class="{{ request()->routeIs('booking.track') ? 'text-amber-600 font-bold' : 'hover:text-amber-600' }} transition">Lacak</a>
                <a href="{{ route('terms') }}" wire:navigate class="{{ request()->routeIs('terms') ? 'text-amber-600 font-bold' : 'hover:text-amber-600' }} transition">Syarat &amp; Ketentuan</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ route('gallery.index') }}" wire:navigate class="inline-flex items-center gap-1 px-2.5 py-2 text-xs font-bold rounded-xl {{ request()->routeIs('gallery.*') ? 'bg-amber-100 text-amber-800 border-amber-300' : 'bg-slate-100 text-slate-700 border-slate-200' }} border hover:bg-amber-50 transition md:hidden">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Galeri</span>
                </a>
                <a href="https://wa.me/6281234567890" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition md:hidden">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>CS 24/7</span>
                </a>
                <a href="/admin" class="hidden md:inline-flex items-center gap-2 px-4 py-2 text-xs font-bold rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Portal Admin
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 text-sm mt-20 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.png') }}" alt="Motive Logo" class="w-9 h-9 rounded-xl object-contain">
                    <span class="text-lg font-black text-white">Motive<span class="text-amber-400">.id</span></span>
                </div>
                <p class="text-xs leading-relaxed text-slate-400">
                    Solusi transportasi terpercaya untuk kebutuhan pribadi, wisata, maupun operasional bisnis. Layanan Lepas Kunci dan Dengan Sopir profesional.
                </p>
            </div>
            <div>
                <h4 class="text-white font-bold text-sm mb-4">Layanan Sewa</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#" class="hover:text-white transition">Sewa Mobil Lepas Kunci</a></li>
                    <li><a href="#" class="hover:text-white transition">Sewa Mobil dengan Sopir</a></li>
                    <li><a href="#" class="hover:text-white transition">Antar Jemput Bandara</a></li>
                    <li><a href="#" class="hover:text-white transition">Rental Korporat / Bulanan</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold text-sm mb-4">Bantuan & Syarat</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('booking.track') }}" wire:navigate class="hover:text-white transition">Cek Status Pemesanan</a></li>
                    <li><a href="{{ route('terms') }}#refund" class="hover:text-white transition">Kebijakan Pembatalan &amp; Refund</a></li>
                    <li><a href="{{ route('terms') }}" wire:navigate class="hover:text-white transition">Syarat Lepas Kunci (KTP &amp; SIM)</a></li>
                    <li><a href="{{ route('terms') }}#overtime" class="hover:text-white transition">Ketentuan Overtime / Keterlambatan</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold text-sm mb-4">Hubungi Kami</h4>
                <p class="text-xs text-slate-400 mb-2">Layanan Pelanggan 24/7:</p>
                <a href="https://wa.me/6281234567890" target="_blank" class="inline-flex items-center gap-2 px-3 py-2 bg-emerald-700/50 hover:bg-emerald-700 text-emerald-200 text-xs font-semibold rounded-lg transition border border-emerald-600/50">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    WhatsApp: 0812-3456-7890
                </a>
            </div>
        </div>
        <div class="border-t border-slate-800/80 py-6 pb-24 md:pb-6 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Motive.id. Hak Cipta Dilindungi Undang-Undang.
        </div>
    </footer>

    <!-- Mobile App-Style Fixed Bottom Navigation -->
    <nav
        aria-label="Navigasi Mobile"
        class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white/95 backdrop-blur-md border-t border-slate-200/90 shadow-[0_-6px_24px_rgba(15,23,42,0.08)]"
        style="padding-bottom: env(safe-area-inset-bottom);"
    >
        <div class="grid grid-cols-5 h-16 max-w-md mx-auto px-1">
            {{-- Beranda --}}
            <a
                href="{{ route('home') }}"
                wire:navigate
                class="relative flex flex-col items-center justify-center gap-0.5 text-[10px] font-bold transition {{ request()->routeIs('home') ? 'text-amber-600' : 'text-slate-500 hover:text-slate-900' }}"
            >
                @if(request()->routeIs('home'))
                    <span class="absolute top-0 w-8 h-0.5 rounded-full bg-amber-500"></span>
                @endif
                <svg class="w-5 h-5" fill="{{ request()->routeIs('home') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Beranda</span>
            </a>

            {{-- Armada --}}
            <a
                href="{{ route('fleet.index') }}"
                wire:navigate
                class="relative flex flex-col items-center justify-center gap-0.5 text-[10px] font-bold transition {{ request()->routeIs('fleet.*') ? 'text-amber-600' : 'text-slate-500 hover:text-slate-900' }}"
            >
                @if(request()->routeIs('fleet.*'))
                    <span class="absolute top-0 w-8 h-0.5 rounded-full bg-amber-500"></span>
                @endif
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l1.5-4.5A2 2 0 018.4 7h7.2a2 2 0 011.9 1.5L19 13m-14 0h14m-14 0v5a1 1 0 001 1h1a1 1 0 001-1v-1h8v1a1 1 0 001 1h1a1 1 0 001-1v-5M7.5 16h.01M16.5 16h.01"/>
                </svg>
                <span>Armada</span>
            </a>

            {{-- Lacak --}}
            <a
                href="{{ route('booking.track') }}"
                wire:navigate
                class="relative flex flex-col items-center justify-center gap-0.5 text-[10px] font-bold transition {{ request()->routeIs('booking.track') ? 'text-amber-600' : 'text-slate-500 hover:text-slate-900' }}"
            >
                @if(request()->routeIs('booking.track'))
                    <span class="absolute top-0 w-8 h-0.5 rounded-full bg-amber-500"></span>
                @endif
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                <span>Lacak</span>
            </a>

            {{-- Syarat --}}
            <a
                href="{{ route('terms') }}"
                wire:navigate
                class="relative flex flex-col items-center justify-center gap-0.5 text-[10px] font-bold transition {{ request()->routeIs('terms') ? 'text-amber-600' : 'text-slate-500 hover:text-slate-900' }}"
            >
                @if(request()->routeIs('terms'))
                    <span class="absolute top-0 w-8 h-0.5 rounded-full bg-amber-500"></span>
                @endif
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Syarat</span>
            </a>

            {{-- Blog (menggantikan tab Admin di mobile bottom bar) --}}
            <a
                href="{{ route('blog.index') }}"
                wire:navigate
                class="relative flex flex-col items-center justify-center gap-0.5 text-[10px] font-bold transition {{ request()->routeIs('blog.*') ? 'text-amber-600' : 'text-slate-500 hover:text-slate-900' }}"
            >
                @if(request()->routeIs('blog.*'))
                    <span class="absolute top-0 w-8 h-0.5 rounded-full bg-amber-500"></span>
                @endif
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
                <span>Blog</span>
            </a>
        </div>
    </nav>

    @livewireScripts
    @stack('scripts')
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }
    </script>
</body>
</html>
