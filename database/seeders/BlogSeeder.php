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
            ['name' => 'Rekomendasi Wisata', 'description' => 'Inspirasi destinasi wisata Sumatera Utara dan rute road trip terbaik di Indonesia.']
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
            // =================================================================
            // 10 ARTIKEL PARIWISATA SUMATERA UTARA
            // =================================================================
            [
                'category_id' => $catWisata->id,
                'title' => 'Panduan Road Trip Medan ke Danau Toba via Tol: Rute, Waktu & Pilihan Mobil',
                'slug' => 'road-trip-medan-danau-toba-parapat-via-tol',
                'excerpt' => 'Perjalanan dari Bandara Kualanamu atau Kota Medan menuju Parapat Danau Toba kini makin singkat lewat Tol Tebing Tinggi–Sinaksak. Simak rute & pilihan mobil terbaiknya.',
                'source_dir' => 'blog',
                'source_image' => 'sumut-danau-toba.jpg',
                'thumbnail_file' => 'sumut-danau-toba.jpg',
                'published_at' => now()->subDays(1),
                'views_count' => 628,
                'meta_keywords' => 'wisata danau toba, sewa mobil medan danau toba, road trip parapat, pariwisata sumatera utara',
                'content' => <<<'HTML'
<p><strong>Danau Toba</strong> adalah ikon pariwisata kebanggaan Sumatera Utara sekaligus danau vulkanik terbesar di Asia Tenggara. Berkat tersambungnya ruas Tol Medan–Tebing Tinggi–Sinaksak, waktu tempuh dari Kota Medan ke Parapat kini hanya sekitar <strong>3 hingga 3,5 jam</strong> saja.</p>
<h2>Rute Terbaik Menuju Parapat</h2>
<ol>
    <li>Berangkat dari Medan / Bandara Kualanamu masuk melalui Gerbang Tol Kualanamu atau Amplas.</li>
    <li>Lanjutkan perjalanan ke arah Tebing Tinggi lalu keluar di Gerbang Tol Sinaksak (Pematangsiantar).</li>
    <li>Lanjutkan jalur lintas Pematangsiantar – Parapat dengan pemandangan perbukitan hijau yang sejuk.</li>
</ol>
<h2>Rekomendasi Unit Mobil</h2>
<ul>
    <li><strong>Toyota Innova Zenix Hybrid / Mitsubishi Xpander:</strong> Ideal untuk keluarga 5–7 orang dengan bagasi koper besar.</li>
    <li><strong>Toyota Fortuner / Pajero Sport:</strong> Sangat bertenaga saat melintasi tanjakan berliku di sekitar kawasan Danau Toba.</li>
</ul>
<blockquote>Tip: Pilih paket <strong>Dengan Sopir</strong> jika Anda baru pertama kali melintasi jalur Parapat agar bisa menikmati panorama Danau Toba tanpa lelah menyetir.</blockquote>
HTML,
            ],
            [
                'category_id' => $catWisata->id,
                'title' => 'Eksplorasi Pulau Samosir dengan Mobil: Dari Tomok hingga Batu Parsidangan',
                'slug' => 'eksplorasi-pulau-samosir-tomok-tuktuk',
                'excerpt' => 'Jelajahi kekayaan budaya Batak di Pulau Samosir dengan nyaman. Kunjungi Makam Raja Sidabutar, Desa Huta Siallagan, dan pantai pasir putih Parbaba.',
                'source_dir' => 'blog',
                'source_image' => 'sumut-samosir.jpg',
                'thumbnail_file' => 'sumut-samosir.jpg',
                'published_at' => now()->subDays(2),
                'views_count' => 514,
                'meta_keywords' => 'wisata pulau samosir, tomok, huta siallagan, sewa mobil samosir sumut',
                'content' => <<<'HTML'
<p>Berada tepat di tengah Danau Toba, <strong>Pulau Samosir</strong> menyimpan kekayaan sejarah, arsitektur Rumah Bolon, dan pemandangan tepi danau yang menenangkan. Anda bisa menyeberangkan mobil langsung menggunakan kapal feri dari Pelabuhan Ajibata ke Ambarita, atau melintas lewat jalur darat via Jembatan Tano Ponggol.</p>
<h2>Destinasi Wajib di Pulau Samosir</h2>
<ul>
    <li><strong>Desa Tomok &amp; Makam Raja Sidabutar:</strong> Pusat oleh-oleh ulos Batak dan pertunjukan tari Sigale-gale.</li>
    <li><strong>Huta Siallagan (Batu Parsidangan):</strong> Situs bersejarah kursi batu tempat musyawarah raja-raja Batak zaman dahulu.</li>
    <li><strong>Semenanjung Tuk-Tuk:</strong> Kawasan resort dan kafe tepi danau dengan panorama matahari terbit yang memukau.</li>
    <li><strong>Pantai Pasir Putih Parbaba:</strong> Pantai berpasir putih di tepi danau air tawar yang ramah untuk anak-anak.</li>
</ul>
<p>Mengelilingi Pulau Samosir membutuhkan kendaraan pribadi karena jarak antar spot wisata berkisar 15–40 km dengan kontur jalan naik-turun.</p>
HTML,
            ],
            [
                'category_id' => $catWisata->id,
                'title' => 'Menikmati Sunrise di Bukit Holbung Samosir: Tips Rute & Rekomendasi SUV',
                'slug' => 'sunrise-bukit-holbung-samosir-sumatera-utara',
                'excerpt' => 'Dikenal sebagai Bukit Teletubbies-nya Danau Toba, Bukit Holbung menawarkan hamparan savana hijau 360 derajat. Cek jam terbaik dan tips berkendara ke sana.',
                'source_dir' => 'blog',
                'source_image' => 'sumut-bukit-holbung.jpg',
                'thumbnail_file' => 'sumut-bukit-holbung.jpg',
                'published_at' => now()->subDays(3),
                'views_count' => 489,
                'meta_keywords' => 'bukit holbung samosir, wisata danau toba, sunrise sumatera utara',
                'content' => <<<'HTML'
<p><strong>Bukit Holbung</strong> yang terletak di Desa Janji Martahan, Kecamatan Harian, Kabupaten Samosir adalah salah satu spot foto paling ikonik di Sumatera Utara. Dari puncaknya, Anda dapat melihat lekukan perbukitan hijau yang langsung berpadu dengan birunya permukaan Danau Toba.</p>
<h2>Waktu Terbaik Berkunjung</h2>
<p>Datanglah antara pukul <strong>05.30 – 08.00 WIB</strong> untuk menyaksikan matahari terbit dengan kabut tipis di atas danau, atau pukul <strong>16.00 – 18.00 WIB</strong> untuk suasana senja yang hangat.</p>
<h2>Akses Jalan &amp; Jenis Mobil</h2>
<p>Akses menuju area parkir kaki Bukit Holbung sudah beraspal, namun terdapat beberapa tanjakan curam dan tikungan sempit. Kami merekomendasikan mobil dengan <em>ground clearance</em> tinggi seperti <strong>Toyota Fortuner</strong>, <strong>Mitsubishi Pajero Sport</strong>, atau <strong>Xpander</strong>.</p>
HTML,
            ],
            [
                'category_id' => $catWisata->id,
                'title' => 'Pesona Air Terjun Sipiso-piso Tanah Karo: Akses Jalan & Spot Foto Terbaik',
                'slug' => 'pesona-air-terjun-sipiso-piso-tanah-karo',
                'excerpt' => 'Air terjun setinggi 120 meter di ujung utara Danau Toba ini wajib masuk itinerary Sumatera Utara Anda. Simak rute dari Berastagi dan tips berkunjung.',
                'source_dir' => 'blog',
                'source_image' => 'sumut-sipiso-piso.jpg',
                'thumbnail_file' => 'sumut-sipiso-piso.jpg',
                'published_at' => now()->subDays(5),
                'views_count' => 442,
                'meta_keywords' => 'air terjun sipiso piso, wisata karo, wisata tongging danau toba',
                'content' => <<<'HTML'
<p><strong>Air Terjun Sipiso-piso</strong> di Desa Tongging, Kabupaten Karo adalah salah satu air terjun tertinggi di Indonesia dengan ketinggian mencapai <strong>120 meter</strong>. Aliran airnya jatuh lurus dari tebing batu menuju lembah yang bermuara langsung ke ujung utara Danau Toba.</p>
<h2>Kombinasi Itinerary Sehari</h2>
<p>Letaknya yang hanya sekitar 45 menit dari Berastagi menjadikan Sipiso-piso sangat ideal digabungkan dalam satu rute perjalanan:</p>
<ol>
    <li>Pagi hari menikmati udara pegunungan di Berastagi.</li>
    <li>Siang hari menuju Gardu Pandang Sipiso-piso dan turun menyusuri anak tangga menuju dasar air terjun.</li>
    <li>Sore hari bersantai sambil menyantap ikan bakar nila segar di tepian Desa Tongging.</li>
</ol>
<p>Pastikan sistem pengereman mobil dalam kondisi prima karena jalur menuju Tongging didominasi turunan panjang.</p>
HTML,
            ],
            [
                'category_id' => $catWisata->id,
                'title' => 'Liburan Sejuk ke Berastagi: Pasar Buah, Sidebuk-debuk & Gunung Sibayak',
                'slug' => 'liburan-sejuk-berastagi-gunung-sibayak-sumut',
                'excerpt' => 'Hanya 2 jam dari Kota Medan, Berastagi menawarkan hawa dingin pegunungan, pemandian air panas alami, hingga wisata petik jeruk dan stroberi.',
                'source_dir' => 'blog',
                'source_image' => 'sumut-berastagi.jpg',
                'thumbnail_file' => 'sumut-berastagi.jpg',
                'published_at' => now()->subDays(6),
                'views_count' => 395,
                'meta_keywords' => 'wisata berastagi, gunung sibayak, sidebuk debuk, sewa mobil medan berastagi',
                'content' => <<<'HTML'
<p>Ingin melarikan diri sejenak dari teriknya Kota Medan? <strong>Berastagi</strong> di dataran tinggi Tanah Karo adalah destinasi liburan akhir pekan paling favorit bagi warga lokal maupun wisatawan luar provinsi.</p>
<h2>Aktivitas Seru di Berastagi</h2>
<ul>
    <li><strong>Pasar Buah Berastagi:</strong> Surga buah segar khas Karo seperti markisa, jeruk madu, alpukat, dan stroberi.</li>
    <li><strong>Pemandian Air Panas Sidebuk-debuk:</strong> Berendam di kolam belerang hangat alami di kaki Gunung Sibayak.</li>
    <li><strong>Bukit Gundaling &amp; Taman Alam Lumbini:</strong> Menikmati pemandangan Gunung Sinabung dan kemegahan replika Pagoda Shwedagon berlapis emas.</li>
    <li><strong>Sunrise Gunung Sibayak:</strong> Jalur pendakian ramah pemula dengan panorama kawah aktif yang eksotis.</li>
</ul>
<blockquote>Tip: Jalan Medan–Berastagi kerap ramai di akhir pekan. Berangkat lebih pagi sekitar pukul 07.00 WIB akan membuat perjalanan jauh lebih lancar.</blockquote>
HTML,
            ],
            [
                'category_id' => $catWisata->id,
                'title' => 'Wisata Alam Bukit Lawang Langkat: Habitat Orangutan Sumatra & Sungai Bahorok',
                'slug' => 'wisata-alam-bukit-lawang-langkat-orangutan',
                'excerpt' => 'Rasakan pengalaman jungle trekking di gerbang Taman Nasional Gunung Leuser, melihat langsung Orangutan Sumatra, hingga tubing seru di Sungai Bahorok.',
                'source_dir' => 'blog',
                'source_image' => 'sumut-bukit-lawang.jpg',
                'thumbnail_file' => 'sumut-bukit-lawang.jpg',
                'published_at' => now()->subDays(8),
                'views_count' => 368,
                'meta_keywords' => 'bukit lawang langkat, orangutan sumatra, taman nasional gunung leuser, wisata sumut',
                'content' => <<<'HTML'
<p><strong>Bukit Lawang</strong> di Kabupaten Langkat merupakan destinasi ekowisata kelas dunia yang berbatasan langsung dengan <strong>Taman Nasional Gunung Leuser (TNGL)</strong>. Wisatawan mancanegara dan domestik datang ke sini untuk merasakan keasrian hutan hujan tropis Sumatra.</p>
<h2>Pengalaman Wajib di Bukit Lawang</h2>
<ul>
    <li><strong>Jungle Trekking &amp; Pengamatan Orangutan:</strong> Dipandu pemandu lokal bersertifikat menyusuri rimba untuk melihat Orangutan Sumatra liar di habitat aslinya.</li>
    <li><strong>River Tubing di Sungai Bahorok:</strong> Mengapung di atas ban menyusuri arus sungai yang jernih dan menyegarkan.</li>
    <li><strong>Wisata Gua Kelelawar:</strong> Eksplorasi formasi stalaktit dan stalagmit alami tidak jauh dari pusat desa wisata.</li>
</ul>
<p>Jarak dari Kota Medan sekitar 3 jam berkendara melalui Binjai. Menggunakan mobil sewaan dengan sopir membuat perjalanan pulang setelah lelah trekking jauh lebih santai.</p>
HTML,
            ],
            [
                'category_id' => $catWisata->id,
                'title' => 'Tangkahan Langkat: Panduan ke The Hidden Paradise Sumatera Utara',
                'slug' => 'tangkahan-langkat-hidden-paradise-sumatera-utara',
                'excerpt' => 'Ingin wisata alam tenang jauh dari keramaian? Tangkahan menawarkan pengalaman memandikan gajah Sumatra, sungai sebening kristal, dan hutan tropis asri.',
                'source_dir' => 'blog',
                'source_image' => 'sumut-tangkahan.jpg',
                'thumbnail_file' => 'sumut-tangkahan.jpg',
                'published_at' => now()->subDays(10),
                'views_count' => 312,
                'meta_keywords' => 'wisata tangkahan langkat, ekowisata gajah sumut, hidden paradise sumatera utara',
                'content' => <<<'HTML'
<p>Dijuluki sebagai <em>The Hidden Paradise in Sumatra</em>, kawasan ekowisata <strong>Tangkahan</strong> di Kabupaten Langkat menawarkan ketenangan alam yang luar biasa. Di sini, Sungai Buluh dan Sungai Batang Serangan bertemu membentuk aliran air sebening kaca di tengah hutan lebat.</p>
<h2>Daya Tarik Utama Tangkahan</h2>
<ol>
    <li><strong>Interaksi &amp; Memandikan Gajah Sumatra:</strong> Kegiatan edukatif bersama pawang gajah (<em>mahout</em>) CRU Tangkahan di pagi atau sore hari.</li>
    <li><strong>Jembatan Gantung &amp; Sumber Air Panas Alami:</strong> Spot foto ikonik di atas sungai dengan gua kecil berair hangat alami di tepinya.</li>
    <li><strong>Menginap di Eco-Lodge Tepi Sungai:</strong> Bangun pagi diiringi suara aliran sungai dan satwa hutan.</li>
</ol>
<p>Karena sebagian akses menuju Tangkahan melewati jalan perkebunan, kami sangat menyarankan memilih armada <strong>SUV (Fortuner / Pajero Sport)</strong> agar perjalanan tetap nyaman.</p>
HTML,
            ],
            [
                'category_id' => $catWisata->id,
                'title' => 'City Tour Medan Seharian: Istana Maimun, Masjid Raya & Kuliner Legendaris',
                'slug' => 'city-tour-medan-istana-maimun-kuliner-legendaris',
                'excerpt' => 'Punya waktu 1 hari di Kota Medan? Ikuti rute city tour sejarah dan kuliner mulai dari Istana Maimun, Tjong A Fie Mansion, hingga durian Ucok.',
                'source_dir' => 'blog',
                'source_image' => 'sumut-istana-maimun.jpg',
                'thumbnail_file' => 'sumut-istana-maimun.jpg',
                'published_at' => now()->subDays(12),
                'views_count' => 531,
                'meta_keywords' => 'city tour medan, istana maimun, kuliner medan, sewa mobil medan',
                'content' => <<<'HTML'
<p>Sebagai gerbang utama Sumatera Utara, <strong>Kota Medan</strong> memadukan kekayaan sejarah Kesultanan Deli, arsitektur kolonial, dan surga kuliner nomor satu di Sumatra. Dengan mobil sewaan, Anda dapat mengunjungi seluruh ikon kota dengan nyaman dalam satu hari penuh.</p>
<h2>Rute City Tour Medan 1 Hari</h2>
<ul>
    <li><strong>Pagi — Istana Maimun &amp; Masjid Raya Al-Mashun:</strong> Mengagumi arsitektur megah perpaduan Melayu, Islam, dan Eropa abad ke-19.</li>
    <li><strong>Siang — Tjong A Fie Mansion &amp; Kawasan Kesawan:</strong> Menelusuri sejarah saudagar legendaris Medan dan menyantap Soto Medan atau Mie Balap.</li>
    <li><strong>Sore — Belanja Oleh-oleh:</strong> Bika Ambon Zulaikha, Bolu Meranti, dan Sirup Markisa khas Medan.</li>
    <li><strong>Malam — Wisata Kuliner Durian:</strong> Menutup malam dengan durian manis legendaris di kawasan Wahid Hasyim.</li>
</ul>
<p>Untuk mobilitas dalam kota yang lincah dan irit, <strong>Honda Brio RS CVT</strong> atau <strong>Toyota Avanza</strong> adalah pilihan favorit pelanggan kami.</p>
HTML,
            ],
            [
                'category_id' => $catWisata->id,
                'title' => 'Rute Wisata Tele Samosir: Menara Pandang Tele, Air Terjun Efrata & Bukit Sibea-bea',
                'slug' => 'rute-wisata-tele-samosir-air-terjun-efrata-sibea-bea',
                'excerpt' => 'Jalur darat menuju Samosir lewat Tele menyuguhkan deretan spot spektakuler dalam satu garis rute. Wajib dikunjungi saat road trip Danau Toba!',
                'source_dir' => 'blog',
                'source_image' => 'sumut-menara-tele.jpg',
                'thumbnail_file' => 'sumut-menara-tele.jpg',
                'published_at' => now()->subDays(15),
                'views_count' => 384,
                'meta_keywords' => 'menara pandang tele, air terjun efrata, bukit sibea bea, wisata samosir',
                'content' => <<<'HTML'
<p>Jika Anda memilih jalur darat menuju Pulau Samosir melalui sisi barat, bersiaplah terpukau oleh lanskap kelas dunia di sepanjang <strong>Kawasan Tele</strong>. Tiga destinasi unggulan berdiri berdekatan dan sangat mudah dijangkau menggunakan mobil.</p>
<h2>3 Spot Wajib di Jalur Tele</h2>
<ol>
    <li><strong>Menara Pandang Tele:</strong> Titik pandang terbaik untuk melihat bentangan Danau Toba, Gunung Pusuk Buhit, dan lembah hijau dari ketinggian.</li>
    <li><strong>Air Terjun Efrata:</strong> Air terjun lebar bertirai indah di Desa Sosor Dolok dengan akses jalan kaki datar yang ramah keluarga.</li>
    <li><strong>Bukit Sibea-bea:</strong> Jalan berkelok yang fotogenik menuju puncak Patung Yesus Kristus setinggi 61 meter dengan latar belakang Danau Toba.</li>
</ol>
<p>Jalur ini sangat cocok dinikmati menggunakan <strong>Toyota Innova Zenix Hybrid</strong> atau <strong>Alphard VIP</strong> untuk perjalanan keluarga maupun tamu kehormatan.</p>
HTML,
            ],
            [
                'category_id' => $catWisata->id,
                'title' => 'Wisata Keluarga ke Kebun Teh Sidamanik Simalungun: Rute Nyaman & Spot Foto',
                'slug' => 'wisata-keluarga-kebun-teh-sidamanik-simalungun',
                'excerpt' => 'Hamparan perkebunan teh hijau terbesar kedua di Indonesia ada di Simalungun, Sumatera Utara! Simak rute dari Pematangsiantar dan daya tarik Pemandian Bah Damanik.',
                'source_dir' => 'blog',
                'source_image' => 'sumut-sidamanik.jpg',
                'thumbnail_file' => 'sumut-sidamanik.jpg',
                'published_at' => now()->subDays(18),
                'views_count' => 294,
                'meta_keywords' => 'kebun teh sidamanik, bah damanik, wisata simalungun, pariwisata sumatera utara',
                'content' => <<<'HTML'
<p>Terletak di Kabupaten Simalungun, <strong>Kebun Teh Sidamanik</strong> menawarkan hamparan hijau perkebunan teh seluas ribuan hektare dengan udara pegunungan yang sejuk dan menenangkan. Tempat ini sangat ideal untuk wisata santai bersama keluarga sebelum atau sesudah berkunjung ke Parapat.</p>
<h2>Daya Tarik di Sekitar Sidamanik</h2>
<ul>
    <li><strong>Perkebunan Teh Bah Butong &amp; Sidamanik:</strong> Spot foto bernuansa hijau alami yang instagramable tanpa perlu mendaki jauh.</li>
    <li><strong>Pemandian Alam Bah Damanik:</strong> Kolam mata air alami berwarna biru kehijauan yang super jernih dan dingin di tengah rimbunan pohon.</li>
    <li><strong>Akses Dekat ke Danau Toba:</strong> Dari Sidamanik, Anda bisa langsung melanjutkan perjalanan menuju Tigaras atau Parapat dalam waktu kurang dari 1 jam.</li>
</ul>
<p>Dengan kapasitas bagasi lega untuk perlengkapan piknik keluarga, <strong>Mitsubishi Xpander</strong> dan <strong>Toyota Avanza</strong> menjadi pilihan paling pas menuju Sidamanik.</p>
HTML,
            ],

            // =================================================================
            // 5 ARTIKEL PANDUAN SEWA, REVIEW ARMADA & TIPS PERJALANAN
            // =================================================================
            [
                'category_id' => $catPanduan->id,
                'title' => 'Panduan Lengkap Sewa Mobil Lepas Kunci: Syarat, Tips & Cara Cek Unit',
                'slug' => 'panduan-lengkap-sewa-mobil-lepas-kunci',
                'excerpt' => 'Ingin sewa mobil lepas kunci tanpa ribet? Simak syarat dokumen wajib, aturan BBM, hingga checklist inspeksi fisik kendaraan sebelum berangkat.',
                'source_dir' => 'cars',
                'source_image' => 'toyota-avanza.jpg',
                'thumbnail_file' => 'panduan-lepas-kunci.jpg',
                'published_at' => now()->subDays(20),
                'views_count' => 342,
                'meta_keywords' => 'sewa mobil lepas kunci, syarat rental mobil, tips sewa mobil',
                'content' => <<<'HTML'
<p>Menyewa mobil <strong>lepas kunci (self drive)</strong> memberikan kebebasan penuh untuk mengatur rute, jam keberangkatan, dan privasi bersama keluarga atau rekan bisnis. Agar proses serah terima berjalan lancar, ada beberapa hal penting yang perlu Anda siapkan sejak awal.</p>
<h2>1. Siapkan Dokumen Identitas Asli</h2>
<ul>
    <li><strong>e-KTP asli</strong> atas nama penyewa yang masih berlaku.</li>
    <li><strong>SIM A aktif</strong> milik pengemudi utama.</li>
    <li>Dokumen pendukung seperti ID karyawan, NPWP, atau tiket perjalanan/reservasi hotel bagi wisatawan luar kota.</li>
</ul>
<h2>2. Lakukan Inspeksi Fisik Bersama Petugas</h2>
<ol>
    <li>Foto keliling bodi mobil untuk mencatat jika ada goresan awal.</li>
    <li>Catat angka odometer dan posisi jarum/bar <strong>BBM awal</strong> (berlaku aturan <em>Same-to-Same</em>).</li>
    <li>Cek fungsi AC, lampu utama, wiper, ban serep, dan kelengkapan STNK.</li>
</ol>
HTML,
            ],
            [
                'category_id' => $catReview->id,
                'title' => 'Toyota Avanza vs Mitsubishi Xpander: Mana Lebih Nyaman untuk Luar Kota?',
                'slug' => 'toyota-avanza-vs-mitsubishi-xpander-luar-kota',
                'excerpt' => 'Bingung memilih MPV 7 penumpang untuk perjalanan keluarga? Bandingkan kenyamanan suspensi, efisiensi BBM, dan tarif sewa harian keduanya.',
                'source_dir' => 'cars',
                'source_image' => 'mitsubishi-xpander.jpg',
                'thumbnail_file' => 'avanza-vs-xpander.jpg',
                'published_at' => now()->subDays(22),
                'views_count' => 278,
                'meta_keywords' => 'sewa avanza, sewa xpander, perbandingan mpv keluarga',
                'content' => <<<'HTML'
<p>Di kelas MPV 7-seater, <strong>Toyota Avanza</strong> dan <strong>Mitsubishi Xpander</strong> selalu menjadi dua pilihan terpopuler pelanggan Motive.id. Keduanya sama-sama tangguh, namun memiliki karakter yang sedikit berbeda.</p>
<h2>Kenyamanan Kabin &amp; Suspensi</h2>
<p>Mitsubishi Xpander Ultimate CVT unggul pada bantingan suspensi yang empuk serta peredaman kabin yang senyap — sangat cocok untuk perjalanan tol panjang berjam-jam.</p>
<h2>Efisiensi &amp; Harga Sewa Harian</h2>
<p>Toyota Avanza 1.3 G menawarkan tarif sewa yang lebih ekonomis (mulai <strong>Rp 350.000/hari</strong>) dengan konsumsi BBM sangat irit dan dimensi ringkas untuk jalanan kota.</p>
HTML,
            ],
            [
                'category_id' => $catTips->id,
                'title' => '7 Tips Hemat BBM Saat Road Trip Jarak Jauh Bersama Keluarga',
                'slug' => 'tips-hemat-bbm-saat-road-trip-jarak-jauh',
                'excerpt' => 'Perjalanan luar kota ratusan kilometer tetap bisa hemat bahan bakar! Terapkan teknik mengemudi halus, atur tekanan ban, dan pilih mobil Hybrid.',
                'source_dir' => 'cars',
                'source_image' => 'toyota-innova-zenix.jpg',
                'thumbnail_file' => 'tips-hemat-bbm-roadtrip.jpg',
                'published_at' => now()->subDays(25),
                'views_count' => 245,
                'meta_keywords' => 'tips hemat bbm, road trip keluarga, sewa mobil hybrid, innova zenix',
                'content' => <<<'HTML'
<p>Biaya bahan bakar sering menjadi komponen terbesar saat road trip jarak jauh. Dengan kebiasaan berkendara yang tepat dan pemilihan unit yang sesuai, konsumsi BBM bisa dihemat hingga <strong>20–30%</strong>.</p>
<h2>Tips Praktis Menghemat BBM</h2>
<ol>
    <li><strong>Jaga Kecepatan Konstan di Tol:</strong> Kecepatan ideal 80–100 km/jam menjaga putaran mesin tetap efisien; manfaatkan fitur <em>Cruise Control</em> bila tersedia.</li>
    <li><strong>Hindari Akselerasi &amp; Pengereman Mendadak:</strong> Injak pedal gas secara halus dan antisipasi kondisi lalu lintas di depan.</li>
    <li><strong>Kurangi Beban Berlebih di Bagasi:</strong> Bawa perlengkapan seperlunya agar kerja mesin tetap ringan di tanjakan.</li>
    <li><strong>Pertimbangkan Mobil Hybrid:</strong> Unit seperti <strong>Toyota Innova Zenix Hybrid</strong> mampu mencatat konsumsi BBM hingga 18–20 km/liter!</li>
</ol>
HTML,
            ],
            [
                'category_id' => $catTips->id,
                'title' => 'Keuntungan Sewa Mobil Listrik Hyundai Ioniq 5 untuk Perjalanan Bisnis',
                'slug' => 'keuntungan-sewa-mobil-listrik-hyundai-ioniq-5',
                'excerpt' => 'Bebas ganjil-genap, kabin futuristik super senyap, dan akselerasi instan. Simak mengapa mobil listrik makin diminati untuk tamu VIP & dinas.',
                'source_dir' => 'cars',
                'source_image' => 'hyundai-ioniq-5.jpg',
                'thumbnail_file' => 'sewa-mobil-listrik-ioniq5.jpg',
                'published_at' => now()->subDays(28),
                'views_count' => 196,
                'meta_keywords' => 'sewa mobil listrik, sewa hyundai ioniq 5, rental mobil vip',
                'content' => <<<'HTML'
<p>Tren kendaraan listrik (EV) kini semakin populer di kalangan eksekutif dan pebisnis. <strong>Hyundai Ioniq 5 Signature Long Range</strong> menghadirkan pengalaman berkendara yang senyap, modern, dan ramah lingkungan.</p>
<h2>Keunggulan Utama Hyundai Ioniq 5</h2>
<ul>
    <li><strong>Bebas Ganjil-Genap:</strong> Mobilitas meeting di pusat kota jauh lebih fleksibel.</li>
    <li><strong>Kabin Senyap &amp; Lega:</strong> Lantai kabin rata memberikan ruang kaki ekstra nyaman untuk bekerja di dalam mobil.</li>
    <li><strong>Fast Charging:</strong> Pengisian daya di SPKLU ultra-fast charging dari 20% ke 80% sangat singkat.</li>
</ul>
HTML,
            ],
            [
                'category_id' => $catReview->id,
                'title' => 'Kapan Harus Memilih Sewa Toyota Alphard untuk Acara Pernikahan & Tamu VIP?',
                'slug' => 'sewa-toyota-alphard-pernikahan-tamu-vip',
                'excerpt' => 'Ingin memberi kesan tak terlupakan bagi tamu direksi atau hari bahagia pernikahan? Simak keunggulan kabin Captain Seat Toyota Alphard HEV.',
                'source_dir' => 'cars',
                'source_image' => 'toyota-alphard.jpg',
                'thumbnail_file' => 'sewa-alphard-vip.jpg',
                'published_at' => now()->subDays(30),
                'views_count' => 318,
                'meta_keywords' => 'sewa alphard, mobil pengantin, rental mobil vip, toyota alphard hev',
                'content' => <<<'HTML'
<p><strong>Toyota Alphard 2.5 HEV</strong> adalah standar emas kendaraan MPV mewah untuk kebutuhan VVIP, penjemputan tamu kenegaraan/direksi di bandara, hingga mobil pengantin.</p>
<h2>Mengapa Memilih Alphard di Motive.id?</h2>
<ul>
    <li><strong>Captain Seat Elektrik &amp; Ottoman:</strong> Penumpang baris kedua dapat beristirahat penuh layaknya kursi <em>business class</em> pesawat.</li>
    <li><strong>Kabin Super Senyap &amp; Panoramic Sunroof:</strong> Memberikan kenyamanan sekaligus privasi maksimal sepanjang perjalanan.</li>
    <li><strong>Sopir Berpengalaman &amp; Berpakaian Rapi:</strong> Paket Alphard dapat dipesan lengkap dengan sopir profesional yang memahami etika layanan VIP.</li>
</ul>
HTML,
            ],
        ];

        // Hapus artikel lama yang tidak termasuk dalam daftar 15 artikel final (misal artikel Malang sebelumnya) agar tepat 15 artikel bersih
        $validSlugs = array_column($posts, 'slug');
        BlogPost::whereNotIn('slug', $validSlugs)->forceDelete();

        foreach ($posts as $item) {
            $baseDir = $item['source_dir'] === 'blog'
                ? database_path('seeders/images/blog')
                : database_path('seeders/images/cars');

            $thumbPath = null;
            $sourceFile = $baseDir . DIRECTORY_SEPARATOR . $item['source_image'];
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
