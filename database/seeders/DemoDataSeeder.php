<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Car;
use App\Models\Category;
use App\Models\Feature;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        Role::firstOrCreate(['name' => 'driver']);

        // 2. Sample Drivers
        $driver1 = User::firstOrCreate(
            ['email' => 'driver.budi@sewamobil.com'],
            [
                'name' => 'Budi Santoso (Driver)',
                'phone' => '081299887711',
                'password' => Hash::make('password'),
                'is_active' => true,
                'sim_number' => 'SIM-A-98127391',
                'sim_verified_at' => now(),
            ]
        );
        if (!$driver1->hasRole('driver')) {
            $driver1->assignRole('driver');
        }

        $driver2 = User::firstOrCreate(
            ['email' => 'driver.agus@sewamobil.com'],
            [
                'name' => 'Agus Supriyadi (Driver)',
                'phone' => '081299887722',
                'password' => Hash::make('password'),
                'is_active' => true,
                'sim_number' => 'SIM-A-98127392',
                'sim_verified_at' => now(),
            ]
        );
        if (!$driver2->hasRole('driver')) {
            $driver2->assignRole('driver');
        }

        // 3. Brands
        $toyota = Brand::firstOrCreate(['name' => 'Toyota'], ['slug' => 'toyota']);
        $honda = Brand::firstOrCreate(['name' => 'Honda'], ['slug' => 'honda']);
        $mitsubishi = Brand::firstOrCreate(['name' => 'Mitsubishi'], ['slug' => 'mitsubishi']);
        $hyundai = Brand::firstOrCreate(['name' => 'Hyundai'], ['slug' => 'hyundai']);

        // 4. Categories
        $mpv = Category::firstOrCreate(['name' => 'MPV Family'], ['slug' => 'mpv-family']);
        $suv = Category::firstOrCreate(['name' => 'SUV Tangguh'], ['slug' => 'suv-tangguh']);
        $city = Category::firstOrCreate(['name' => 'City Car'], ['slug' => 'city-car']);
        $ev = Category::firstOrCreate(['name' => 'Electric Car (EV)'], ['slug' => 'electric-car']);
        $luxury = Category::firstOrCreate(['name' => 'Luxury / VIP'], ['slug' => 'luxury-vip']);

        // 5. Features
        $fAc = Feature::firstOrCreate(['name' => 'AC Double Blower']);
        $fBt = Feature::firstOrCreate(['name' => 'Bluetooth Audio']);
        $fCam = Feature::firstOrCreate(['name' => 'Kamera Mundur']);
        $fUsb = Feature::firstOrCreate(['name' => 'USB Fast Charging']);
        $fCc = Feature::firstOrCreate(['name' => 'Cruise Control']);
        $fSunroof = Feature::firstOrCreate(['name' => 'Panoramic Sunroof']);
        $fLeather = Feature::firstOrCreate(['name' => 'Captain / Leather Seat']);
        $fCarplay = Feature::firstOrCreate(['name' => 'Apple CarPlay & Android Auto']);

        // 6. Cars (beserta gambar dan daftar harga)
        $carsData = [
            [
                'brand_id' => $toyota->id,
                'category_id' => $mpv->id,
                'name' => 'Toyota Avanza 1.3 G M/T',
                'slug' => 'toyota-avanza-13-g-mt',
                'year' => 2023,
                'plate_number' => 'B 1421 RFS',
                'seat' => 7,
                'luggage_capacity' => 2,
                'transmission' => 'manual',
                'fuel_type' => 'bensin',
                'price_per_day' => 350000,
                'driver_price_per_day' => 150000,
                'overtime_rate_per_hour' => 40000,
                'description' => 'Mobil keluarga paling populer di Indonesia. Irit bahan bakar, nyaman untuk 7 penumpang, dan sangat handal di segala medan perjalanan.',
                'image_file' => 'toyota-avanza.jpg',
                'gallery_files' => ['toyota-avanza-2.jpg', 'toyota-avanza-3.jpg'],
                'is_available' => true,
                'is_active' => true,
                'feature_ids' => [$fAc->id, $fBt->id, $fCam->id, $fUsb->id],
            ],
            [
                'brand_id' => $mitsubishi->id,
                'category_id' => $mpv->id,
                'name' => 'Mitsubishi Xpander Ultimate CVT',
                'slug' => 'mitsubishi-xpander-ultimate-cvt',
                'year' => 2024,
                'plate_number' => 'B 2341 TZX',
                'seat' => 7,
                'luggage_capacity' => 3,
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'price_per_day' => 450000,
                'driver_price_per_day' => 150000,
                'overtime_rate_per_hour' => 50000,
                'description' => 'MPV premium dengan suspensi senyaman sedan, kabin ekstra senyap, fitur keselamatan lengkap dan interior mewah.',
                'image_file' => 'mitsubishi-xpander.jpg',
                'gallery_files' => ['mitsubishi-xpander-2.jpg', 'mitsubishi-xpander-3.jpg'],
                'is_available' => true,
                'is_active' => true,
                'feature_ids' => [$fAc->id, $fBt->id, $fCam->id, $fUsb->id, $fCc->id, $fCarplay->id],
            ],
            [
                'brand_id' => $honda->id,
                'category_id' => $city->id,
                'name' => 'Honda Brio RS CVT',
                'slug' => 'honda-brio-rs-cvt',
                'year' => 2023,
                'plate_number' => 'B 3192 KLA',
                'seat' => 5,
                'luggage_capacity' => 2,
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'price_per_day' => 300000,
                'driver_price_per_day' => 150000,
                'overtime_rate_per_hour' => 35000,
                'description' => 'Lincah, bertenaga, dan sangat pas untuk keliling kota atau jalanan padat dengan konsumsi bensin yang sangat irit.',
                'image_file' => 'honda-brio.jpg',
                'gallery_files' => ['honda-brio-2.jpg', 'honda-brio-3.jpg'],
                'is_available' => true,
                'is_active' => true,
                'feature_ids' => [$fBt->id, $fCam->id, $fUsb->id, $fCarplay->id],
            ],
            [
                'brand_id' => $toyota->id,
                'category_id' => $mpv->id,
                'name' => 'Toyota Innova Zenix Hybrid Q CVT',
                'slug' => 'toyota-innova-zenix-hybrid-q-cvt',
                'year' => 2024,
                'plate_number' => 'B 1109 RZY',
                'seat' => 7,
                'luggage_capacity' => 4,
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'price_per_day' => 850000,
                'driver_price_per_day' => 200000,
                'overtime_rate_per_hour' => 80000,
                'description' => 'Kemewahan Innova generasi terbaru dengan teknologi Hybrid bertenaga, panoramic sunroof, captain seat, dan kenyamanan kelas atas.',
                'image_file' => 'toyota-innova-zenix.jpg',
                'gallery_files' => ['toyota-innova-zenix-2.jpg', 'toyota-innova-zenix-3.jpg'],
                'is_available' => true,
                'is_active' => true,
                'feature_ids' => [$fAc->id, $fBt->id, $fCam->id, $fUsb->id, $fCc->id, $fSunroof->id, $fLeather->id, $fCarplay->id],
            ],
            [
                'brand_id' => $hyundai->id,
                'category_id' => $ev->id,
                'name' => 'Hyundai Ioniq 5 Signature Long Range',
                'slug' => 'hyundai-ioniq-5-signature-long-range',
                'year' => 2024,
                'plate_number' => 'B 1001 EVN',
                'seat' => 5,
                'luggage_capacity' => 3,
                'transmission' => 'matic',
                'fuel_type' => 'listrik',
                'price_per_day' => 1250000,
                'driver_price_per_day' => 250000,
                'overtime_rate_per_hour' => 100000,
                'description' => 'Mobil listrik futuristik dengan akselerasi instan, bebas ganjil-genap, ultra fast-charging, dan teknologi mutakhir.',
                'image_file' => 'hyundai-ioniq-5.jpg',
                'gallery_files' => ['hyundai-ioniq-5-2.jpg', 'hyundai-ioniq-5-3.jpg'],
                'is_available' => true,
                'is_active' => true,
                'feature_ids' => [$fAc->id, $fBt->id, $fCam->id, $fUsb->id, $fCc->id, $fSunroof->id, $fLeather->id, $fCarplay->id],
            ],
            [
                'brand_id' => $toyota->id,
                'category_id' => $suv->id,
                'name' => 'Toyota Fortuner 2.8 VRZ GR Sport A/T',
                'slug' => 'toyota-fortuner-28-vrz-gr-sport-at',
                'year' => 2024,
                'plate_number' => 'B 2801 GRT',
                'seat' => 7,
                'luggage_capacity' => 4,
                'transmission' => 'matic',
                'fuel_type' => 'solar',
                'price_per_day' => 1100000,
                'driver_price_per_day' => 200000,
                'overtime_rate_per_hour' => 90000,
                'description' => 'SUV gagah bermesin diesel 2.8L bertenaga besar. Cocok untuk perjalanan dinas, luar kota, maupun medan menanjak dengan kenyamanan maksimal.',
                'image_file' => 'toyota-fortuner.jpg',
                'gallery_files' => ['toyota-fortuner-2.jpg', 'toyota-fortuner-3.jpg'],
                'is_available' => true,
                'is_active' => true,
                'feature_ids' => [$fAc->id, $fBt->id, $fCam->id, $fUsb->id, $fCc->id, $fLeather->id, $fCarplay->id],
            ],
            [
                'brand_id' => $mitsubishi->id,
                'category_id' => $suv->id,
                'name' => 'Mitsubishi Pajero Sport Dakar 4x2 A/T',
                'slug' => 'mitsubishi-pajero-sport-dakar-4x2-at',
                'year' => 2024,
                'plate_number' => 'B 2490 DKR',
                'seat' => 7,
                'luggage_capacity' => 4,
                'transmission' => 'matic',
                'fuel_type' => 'solar',
                'price_per_day' => 1150000,
                'driver_price_per_day' => 200000,
                'overtime_rate_per_hour' => 95000,
                'description' => 'SUV diesel legendaris dengan torsi melimpah, sunroof elektrik, ground clearance tinggi, dan tampilan eksekutif yang berwibawa.',
                'image_file' => 'mitsubishi-pajero-sport.jpg',
                'gallery_files' => ['mitsubishi-pajero-sport-2.jpg', 'mitsubishi-pajero-sport-3.jpg'],
                'is_available' => true,
                'is_active' => true,
                'feature_ids' => [$fAc->id, $fBt->id, $fCam->id, $fUsb->id, $fCc->id, $fSunroof->id, $fLeather->id, $fCarplay->id],
            ],
            [
                'brand_id' => $toyota->id,
                'category_id' => $luxury->id,
                'name' => 'Toyota Alphard 2.5 HEV CVT',
                'slug' => 'toyota-alphard-25-hev-cvt',
                'year' => 2024,
                'plate_number' => 'B 1 VIP',
                'seat' => 7,
                'luggage_capacity' => 4,
                'transmission' => 'matic',
                'fuel_type' => 'bensin',
                'price_per_day' => 2500000,
                'driver_price_per_day' => 300000,
                'overtime_rate_per_hour' => 200000,
                'description' => 'MPV mewah kelas VVIP untuk tamu penting, pernikahan, dan perjalanan bisnis eksekutif dengan captain seat elektrik dan kabin super senyap.',
                'image_file' => 'toyota-alphard.jpg',
                'gallery_files' => ['toyota-alphard-2.jpg', 'toyota-alphard-3.jpg'],
                'is_available' => true,
                'is_active' => true,
                'feature_ids' => [$fAc->id, $fBt->id, $fCam->id, $fUsb->id, $fCc->id, $fSunroof->id, $fLeather->id, $fCarplay->id],
            ],
        ];

        $sourceDir = database_path('seeders/images/cars');

        foreach ($carsData as $data) {
            $imageFile = $data['image_file'];
            $galleryFiles = $data['gallery_files'] ?? [];
            $featureIds = $data['feature_ids'];
            unset($data['image_file'], $data['gallery_files'], $data['feature_ids']);

            $storagePath = 'cars/' . $imageFile;
            $sourcePath = $sourceDir . DIRECTORY_SEPARATOR . $imageFile;

            if (File::exists($sourcePath)) {
                Storage::disk('public')->put($storagePath, File::get($sourcePath));
                $data['image'] = $storagePath;
            }

            $galleryPaths = [];
            foreach ($galleryFiles as $gFile) {
                $gSource = $sourceDir . DIRECTORY_SEPARATOR . $gFile;
                $gStorage = 'cars/' . $gFile;
                if (File::exists($gSource)) {
                    Storage::disk('public')->put($gStorage, File::get($gSource));
                    $galleryPaths[] = $gStorage;
                }
            }
            $data['gallery'] = $galleryPaths;

            $car = Car::updateOrCreate(['slug' => $data['slug']], $data);
            $car->features()->sync($featureIds);
        }
    }
}
