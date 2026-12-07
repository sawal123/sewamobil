<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::where('email', 'admin@sewamobil.com')->first() ?? User::first();

        $catPanduan = BlogCategory::firstOrCreate(
            ['slug' => 'panduan-sewa'],
            ['name' => 'Panduan Sewa', 'description' => 'Tips dan panduan praktis menyewa mobil lepas kunci maupun dengan sopir.']
        );
        $catWisata = BlogCategory::firstOrCreate(
            ['slug' => 'rekomendasi-wisata'],
            ['name' => 'Rekomendasi Wisata', 'description' => 'Inspirasi destinasi wisata dan rute road trip terbaik di Indonesia.']
        );
        $catReview = BlogCategory::firstOrCreate(
            ['slug' => 'review-armada'],
            ['name' => 'Review Armada', 'description' => 'Perbandingan dan ulasan unit mobil rental terbaru.']
        );
        $catTips = BlogCategory::firstOrCreate(
            ['slug' => 'tips-perjalanan'],
            ['name' => 'Tips Perjalanan', 'description' => 'Tips aman, hemat, dan nyaman selama berkendara jarak jauh.']
        );

        $posts = [
            [
                'category_id' => $catPanduan->id,
                'title' => 'Panduan Lengkap Sewa Mobil Lepas Kunci: Syarat, Tips & Cara Cek Unit',
                'slug' => 'panduan-lengkap-sewa-mobil-lepas-kunci',
                'excerpt' => 'Ingin sewa mobil lepas kunci tanpa ribet? Simak syarat dokumen wajib, aturan BBM, hingga checklist inspeksi fisik kendaraan sebelum berangkat.',
                'source_image' => 'toyota-avanza.jpg',
                'thumbnail_file' => 'panduan-lepas-kunci.jpg',
                'published_at' => now()->subDays(1),
                'views_count' => 342,
                'meta_keywords' => 'sewa mobil lepas kunci, syarat rental mobil, tips sewa mobil',
                'content' => <<<'HTML'
<p>Menyewa mobil <strong>lepas kunci (self drive)</strong> memberikan kebebasan penuh untuk mengatur rute, jam keberangkatan, dan privasi bersama keluarga atau rekan bisnis. Agar proses serah terima berjalan lancar, ada beberapa hal penting yang perlu Anda siapkan sejak awal.</p>
<h2>1. Siapkan Dokumen Identitas Asli</h2>
<p>Sebagian besar penyedia rental mobil resmi di Indonesia mewajibkan dokumen verifikasi berikut:</p>
<ul>
    <li><strong>e-KTP asli</strong> atas nama penyewa yang masih berlaku.</li>
    <li><strong>SIM A aktif</strong> milik pengemudi utama.</li>
    <li>Dokumen pendukung seperti ID karyawan, NPWP, atau tiket perjalanan/reservasi hotel bagi wisatawan luar kota.</li>
</ul>
<h2>2. Lakukan Inspeksi Fisik Bersama Petugas</h2>
<p>Saat serah terima kunci, luangkan waktu 3–5 menit untuk mendokumentasikan kondisi kendaraan bersama petugas:</p>
<ol>
    <li>Foto keliling bodi mobil (depan, belakang, samping kiri &amp; kanan) untuk mencatat jika ada goresan awal.</li>
    <li>Catat angka odometer dan posisi jarum/bar <strong>BBM awal</strong> (berlaku aturan <em>Same-to-Same</em>).</li>
    <li>Cek fungsi AC, lampu utama, wiper, ban serep, dan kelengkapan STNK.</li>
</ol>
<blockquote>Tip: Pesan minimal H-2 sebelum keberangkatan agar Anda bebas memilih unit tahun terbaru (2023–2024) sesuai kebutuhan kapasitas penumpang.</blockquote>
HTML,
            ],
            [
                'category_id' => $catReview->id,
                'title' => 'Toyota Avanza vs Mitsubishi Xpander: Mana Lebih Nyaman untuk Luar Kota?',
                'slug' => 'toyota-avanza-vs-mitsubishi-xpander-luar-kota',
                'excerpt' => 'Bingung memilih MPV 7 penumpang untuk perjalanan keluarga? Bandingkan kenyamanan suspensi, efisiensi BBM, dan tarif sewa harian keduanya.',
                'source_image' => 'mitsubishi-xpander.jpg',
                'thumbnail_file' => 'avanza-vs-xpander.jpg',
                'published_at' => now()->subDays(4),
                'views_count' => 278,
                'meta_keywords' => 'sewa avanza, sewa xpander, perbandingan mpv keluarga',
                'content' => <<<'HTML'
<p>Di kelas MPV 7-seater, <strong>Toyota Avanza</strong> dan <strong>Mitsubishi Xpander</strong> selalu menjadi dua pilihan terpopuler pelanggan Motive.id. Keduanya sama-sama tangguh, namun memiliki karakter yang sedikit berbeda.</p>
<h2>Kenyamanan Kabin &amp; Suspensi</h2>
<p>Mitsubishi Xpander Ultimate CVT unggul pada bantingan suspensi yang empuk serta peredaman kabin yang senyap — sangat cocok untuk perjalanan tol panjang berjam-jam bersama anak kecil atau orang tua.</p>
<h2>Efisiensi &amp; Harga Sewa Harian</h2>
<p>Toyota Avanza 1.3 G menawarkan tarif sewa yang lebih ekonomis (mulai <strong>Rp 350.000/hari</strong>) dengan konsumsi BBM sangat irit dan dimensi ringkas untuk bermanuver di jalanan kota yang padat.</p>
<h2>Kesimpulan Pilihan</h2>
<ul>
    <li>Pilih <strong>Toyota Avanza</strong> jika fokus pada efisiensi anggaran dan mobilitas lincah di dalam kota.</li>
    <li>Pilih <strong>Mitsubishi Xpander</strong> jika mengutamakan kenyamanan suspensi premium dan bagasi ekstra lega untuk perjalanan luar kota.</li>
</ul>
HTML,
            ],
            [
                'category_id' => $catWisata->id,
                'title' => '5 Destinasi Road Trip Malang & Batu Terbaik untuk Liburan Akhir Pekan',
                'slug' => '5-destinasi-road-trip-malang-batu-terbaik',
                'excerpt' => 'Rencanakan itinerary akhir pekan seru bersama keluarga di Malang dan Batu. Mulai dari jalur pegunungan sejuk hingga pantai selatan eksotis.',
                'source_image' => 'toyota-fortuner.jpg',
                'thumbnail_file' => 'road-trip-malang-batu.jpg',
                'published_at' => now()->subDays(9),
                'views_count' => 415,
                'meta_keywords' => 'wisata malang batu, sewa mobil malang, road trip jawa timur',
                'content' => <<<'HTML'
<p>Kawasan Malang Raya dan Kota Batu menawarkan kombinasi wisata pegunungan, taman hiburan modern, dan deretan pantai selatan yang memukau. Menggunakan mobil sewaan membuat Anda bebas berpindah lokasi tanpa terikat jadwal transportasi umum.</p>
<h2>Rekomendasi Rute Populer</h2>
<ol>
    <li><strong>Kawasan Gunung Bromo (Via Tumpang):</strong> Cocok menggunakan SUV bertenaga seperti Toyota Fortuner atau Pajero Sport hingga titik transit jeep.</li>
    <li><strong>Coban Rondo &amp; Pujon Kidul:</strong> Nikmati udara sejuk dan kafe sawah bersama keluarga.</li>
    <li><strong>Jatim Park 2 &amp; Museum Angkut:</strong> Destinasi wajib ramah anak di pusat Kota Batu.</li>
    <li><strong>Pantai Balekambang &amp; Tiga Warna:</strong> Jalur lintas selatan kini semakin mulus untuk perjalanan harian.</li>
    <li><strong>Kawasan Heritage Kayutangan:</strong> Kuliner malam dan arsitektur kolonial di jantung Kota Malang.</li>
</ol>
<p>Jika ingin bersantai penuh tanpa lelah menyetir di tanjakan, paket <strong>Dengan Sopir</strong> kami siap mengantar Anda dengan pengemudi lokal berpengalaman.</p>
HTML,
            ],
            [
                'category_id' => $catTips->id,
                'title' => 'Keuntungan Sewa Mobil Listrik Hyundai Ioniq 5 untuk Perjalanan Bisnis',
                'slug' => 'keuntungan-sewa-mobil-listrik-hyundai-ioniq-5',
                'excerpt' => 'Bebas ganjil-genap, kabin futuristik super senyap, dan akselerasi instan. Simak mengapa mobil listrik makin diminati untuk tamu VIP & dinas.',
                'source_image' => 'hyundai-ioniq-5.jpg',
                'thumbnail_file' => 'sewa-mobil-listrik-ioniq5.jpg',
                'published_at' => now()->subDays(14),
                'views_count' => 196,
                'meta_keywords' => 'sewa mobil listrik, sewa hyundai ioniq 5, rental mobil vip',
                'content' => <<<'HTML'
<p>Tren kendaraan listrik (EV) kini semakin populer di kalangan eksekutif dan pebisnis. <strong>Hyundai Ioniq 5 Signature Long Range</strong> menghadirkan pengalaman berkendara yang benar-benar berbeda dibanding mobil konvensional.</p>
<h2>Keunggulan Utama Hyundai Ioniq 5</h2>
<ul>
    <li><strong>Bebas Ganjil-Genap:</strong> Mobilitas meeting di pusat kota jauh lebih fleksibel tanpa khawatir pembatasan plat nomor.</li>
    <li><strong>Kabin Senyap &amp; Lega:</strong> Lantai kabin rata memberikan ruang kaki ekstra nyaman untuk berdiskusi atau bekerja di dalam mobil.</li>
    <li><strong>Fast Charging:</strong> Pengisian daya di SPKLU ultra-fast charging hanya memerlukan waktu singkat dari 20% ke 80%.</li>
</ul>
<p>Ingin merasakan langsung sensasi berkendara mobil listrik? Unit Hyundai Ioniq 5 kami tersedia untuk sewa harian lepas kunci maupun dengan sopir profesional.</p>
HTML,
            ],
        ];

        $carImagesDir = database_path('seeders/images/cars');

        foreach ($posts as $item) {
            $thumbPath = null;
            $sourceFile = $carImagesDir . DIRECTORY_SEPARATOR . $item['source_image'];
            if (File::exists($sourceFile)) {
                $thumbPath = 'blog/' . $item['thumbnail_file'];
                Storage::disk('public')->put($thumbPath, File::get($sourceFile));
            }

            BlogPost::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'blog_category_id' => $item['category_id'],
                    'author_id' => $author?->id,
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'content' => $item['content'],
                    'thumbnail' => $thumbPath,
                    'status' => 'published',
                    'published_at' => $item['published_at'],
                    'views_count' => $item['views_count'],
                    'meta_keywords' => $item['meta_keywords'],
                ]
            );
        }
    }
}
