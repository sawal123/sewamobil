<?php

use App\Http\Controllers\MidtransWebhookController;
use App\Livewire\BlogIndex;
use App\Livewire\BlogShow;
use App\Livewire\BookingCheckout;
use App\Livewire\BookingDetail;
use App\Livewire\BookingTrack;
use App\Livewire\CarSearch;
use App\Livewire\FleetIndex;
use App\Livewire\GalleryIndex;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - RentCar.id Customer Portal
|--------------------------------------------------------------------------
*/

// Beranda & Katalog Pencarian Mobil
Route::get('/', CarSearch::class)->name('home');

// Halaman Khusus Semua Armada
Route::get('/armada', FleetIndex::class)->name('fleet.index');

// Checkout Pemesanan Unit
Route::get('/checkout/{car}', BookingCheckout::class)->name('booking.checkout');

// E-Voucher & Status Pembayaran
Route::get('/booking/{booking_code}', BookingDetail::class)->name('booking.detail');

// Invoice Resmi (Export JPG, PDF & Print)
Route::get('/booking/{booking_code}/invoice', function (string $booking_code) {
    $booking = \App\Models\Booking::with(['car', 'driver', 'payments'])
        ->where('booking_code', $booking_code)
        ->firstOrFail();

    return view('invoice', compact('booking'));
})->name('booking.invoice');

// Pelacakan Status Pesanan
Route::get('/lacak', BookingTrack::class)->name('booking.track');

// Syarat & Ketentuan Sewa Mobil
Route::view('/syarat-ketentuan', 'terms')->name('terms');

// Blog & Artikel Perjalanan
Route::get('/blog', BlogIndex::class)->name('blog.index');
Route::get('/blog/{slug}', BlogShow::class)->name('blog.show');

// Galeri Dokumentasi Pelanggan
Route::get('/galeri', GalleryIndex::class)->name('gallery.index');

// Dynamic XML Sitemap untuk SEO Google
Route::get('/sitemap.xml', function () {
    $cars = \App\Models\Car::where('is_active', true)->latest('updated_at')->get(['id', 'updated_at']);
    $posts = \App\Models\BlogPost::published()->latest('published_at')->get(['slug', 'updated_at']);

    $urls = [
        ['loc' => route('home'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '1.0'],
        ['loc' => route('fleet.index'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '0.95'],
        ['loc' => route('blog.index'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'daily', 'priority' => '0.9'],
        ['loc' => route('gallery.index'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'weekly', 'priority' => '0.8'],
        ['loc' => route('terms'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'monthly', 'priority' => '0.7'],
        ['loc' => route('booking.track'), 'lastmod' => now()->toAtomString(), 'changefreq' => 'monthly', 'priority' => '0.6'],
    ];

    foreach ($cars as $car) {
        $urls[] = [
            'loc' => route('booking.checkout', ['car' => $car->id]),
            'lastmod' => ($car->updated_at ?? now())->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.8',
        ];
    }

    foreach ($posts as $post) {
        $urls[] = [
            'loc' => route('blog.show', ['slug' => $post->slug]),
            'lastmod' => ($post->updated_at ?? now())->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.8',
        ];
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;
    foreach ($urls as $u) {
        $xml .= '  <url>' . PHP_EOL;
        $xml .= '    <loc>' . e($u['loc']) . '</loc>' . PHP_EOL;
        $xml .= '    <lastmod>' . e($u['lastmod']) . '</lastmod>' . PHP_EOL;
        $xml .= '    <changefreq>' . e($u['changefreq']) . '</changefreq>' . PHP_EOL;
        $xml .= '    <priority>' . e($u['priority']) . '</priority>' . PHP_EOL;
        $xml .= '  </url>' . PHP_EOL;
    }
    $xml .= '</urlset>';

    return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

// Webhook Midtrans
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle'])->name('midtrans.webhook');
