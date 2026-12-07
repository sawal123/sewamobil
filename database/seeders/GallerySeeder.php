<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'sort_order' => 1,
                'title' => 'Serah Terima Toyota Alphard HEV — Tamu VIP Bandara',
                'category' => 'Wedding & VIP',
                'customer_name' => 'PT Nusantara Energi',
                'caption' => 'Penjemputan direksi di Bandara Juanda tepat waktu dengan unit bersih dan sopir profesional.',
                'source_image' => 'toyota-alphard.jpg',
                'dest_file' => 'galeri-alphard-vip.jpg',
                'taken_at' => now()->subDays(2)->toDateString(),
            ],
            [
                'sort_order' => 2,
                'title' => 'Road Trip Bromo & Batu — Keluarga Bpk. Hendra',
                'category' => 'Wisata & Road Trip',
                'customer_name' => 'Bpk. Hendra Wijaya',
                'caption' => 'Liburan 3 hari sangat nyaman pakai Innova Zenix Hybrid. Kabin lega dan bensin super irit!',
                'source_image' => 'toyota-innova-zenix.jpg',
                'dest_file' => 'galeri-zenix-wisata.jpg',
                'taken_at' => now()->subDays(5)->toDateString(),
            ],
            [
                'sort_order' => 3,
                'title' => 'Serah Terima Lepas Kunci Honda Brio RS',
                'category' => 'Serah Terima',
                'customer_name' => 'Nadia Kusuma',
                'caption' => 'Proses verifikasi cepat di bawah 5 menit, unit mulus tahun terbaru siap keliling kota.',
                'source_image' => 'honda-brio.jpg',
                'dest_file' => 'galeri-brio-serah-terima.jpg',
                'taken_at' => now()->subDays(8)->toDateString(),
            ],
            [
                'sort_order' => 4,
                'title' => 'Kunjungan Proyek Luar Kota — Toyota Fortuner GR Sport',
                'category' => 'Korporat',
                'customer_name' => 'Tim Survey Proyek Jatim',
                'caption' => 'Performa mesin diesel 2.8L sangat mantap melewati jalur menanjak dan proyek lapangan.',
                'source_image' => 'toyota-fortuner.jpg',
                'dest_file' => 'galeri-fortuner-korporat.jpg',
                'taken_at' => now()->subDays(12)->toDateString(),
            ],
            [
                'sort_order' => 5,
                'title' => 'Perjalanan Eksekutif Mobil Listrik Hyundai Ioniq 5',
                'category' => 'Korporat',
                'customer_name' => 'Clarissa Tan',
                'caption' => 'Pengalaman sewa mobil listrik pertama yang luar biasa senyap dan futuristik.',
                'source_image' => 'hyundai-ioniq-5.jpg',
                'dest_file' => 'galeri-ioniq5-eksekutif.jpg',
                'taken_at' => now()->subDays(16)->toDateString(),
            ],
            [
                'sort_order' => 6,
                'title' => 'Serah Terima Mitsubishi Xpander Ultimate — Liburan Keluarga',
                'category' => 'Serah Terima',
                'customer_name' => 'Ibu Rina Marlina',
                'caption' => 'Suspensi empuk, anak-anak nyaman sepanjang perjalanan. Pasti repeat order lagi!',
                'source_image' => 'mitsubishi-xpander.jpg',
                'dest_file' => 'galeri-xpander-keluarga.jpg',
                'taken_at' => now()->subDays(20)->toDateString(),
            ],
        ];

        $carImagesDir = database_path('seeders/images/cars');

        foreach ($items as $item) {
            $sourceFile = $carImagesDir . DIRECTORY_SEPARATOR . $item['source_image'];
            $storagePath = 'galleries/' . $item['dest_file'];

            if (File::exists($sourceFile)) {
                Storage::disk('public')->put($storagePath, File::get($sourceFile));
            }

            Gallery::updateOrCreate(
                ['title' => $item['title']],
                [
                    'category' => $item['category'],
                    'customer_name' => $item['customer_name'],
                    'caption' => $item['caption'],
                    'image' => $storagePath,
                    'taken_at' => $item['taken_at'],
                    'is_active' => true,
                    'sort_order' => $item['sort_order'],
                ]
            );
        }
    }
}
