<x-layouts.app title="Syarat & Ketentuan Sewa Mobil">
    {{-- Hero Banner --}}
    <section class="relative overflow-hidden bg-[#0F172A] text-white">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(245,158,11,0.18),transparent_45%),radial-gradient(circle_at_bottom_left,rgba(16,185,129,0.14),transparent_45%)]"></div>
        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-20 text-center">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-500/15 border border-amber-400/30 text-amber-300 text-xs font-bold tracking-wider uppercase mb-4">
                Standar Layanan Transparan & Resmi
            </span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight">
                Syarat &amp; Ketentuan <span class="text-amber-400">Sewa Mobil</span>
            </h1>
            <p class="mt-4 text-slate-300 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Ketentuan resmi penyewaan kendaraan <strong class="text-white">Lepas Kunci (Self Drive)</strong> dan <strong class="text-white">Dengan Sopir</strong> di Motive.id. Disusun mengikuti standar industri rental mobil terpercaya di Indonesia agar perjalanan Anda aman, jelas, dan tanpa biaya tersembunyi.
            </p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-3 text-xs text-slate-400">
                <span class="px-3 py-1 rounded-full bg-white/5 border border-white/10">Diperbarui: {{ now()->translatedFormat('d F Y') }}</span>
                <span class="px-3 py-1 rounded-full bg-white/5 border border-white/10">Berlaku untuk seluruh armada Motive.id</span>
            </div>
        </div>
    </section>

    {{-- Main Interactive Tabs Section --}}
    <section
        x-data="{
            tab: window.location.hash === '#overtime' || window.location.hash === '#refund' ? 'policy' : (window.location.hash === '#sopir' ? 'driver' : 'self_drive'),
            openFaq: 1
        }"
        class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-7 relative z-10 pb-20"
    >
        {{-- Tab Switcher --}}
        <div class="bg-white rounded-2xl shadow-lg shadow-slate-900/5 border border-slate-200 p-2 grid grid-cols-1 sm:grid-cols-3 gap-2">
            <button
                type="button"
                @click="tab = 'self_drive'"
                :class="tab === 'self_drive' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-sm font-bold transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                Lepas Kunci (Self Drive)
            </button>
            <button
                type="button"
                @click="tab = 'driver'"
                :class="tab === 'driver' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-sm font-bold transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Dengan Sopir (With Driver)
            </button>
            <button
                type="button"
                @click="tab = 'policy'"
                :class="tab === 'policy' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
                class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-sm font-bold transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Overtime, Refund &amp; Asuransi
            </button>
        </div>

        {{-- TAB 1: LEPAS KUNCI --}}
        <div x-show="tab === 'self_drive'" x-transition class="mt-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Card 1: Dokumen Wajib --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-extrabold">01</div>
                        <h2 class="text-lg font-extrabold text-slate-900">Dokumen &amp; Verifikasi Penyewa</h2>
                    </div>
                    <ul class="space-y-3 text-sm text-slate-600 leading-relaxed">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                            <span>Wajib memiliki dan menunjukkan <strong>e-KTP asli</strong> serta <strong>SIM A aktif</strong> (masa berlaku masih sah) atas nama penyewa atau pengemudi terdaftar.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                            <span>Usia minimal pengemudi <strong>21 tahun</strong> dan maksimal 65 tahun.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                            <span>Melampirkan minimal 1 dokumen pendukung verifikasi (ID Karyawan / KTM / NPWP / Kartu Keluarga / tiket pesawat atau bukti reservasi hotel bagi wisatawan luar kota).</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                            <span>Tim kami berhak melakukan verifikasi data singkat sebelum persetujuan booking &amp; serah terima kunci.</span>
                        </li>
                    </ul>
                </div>

                {{-- Card 2: Durasi, BBM & Inspeksi --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-extrabold">02</div>
                        <h2 class="text-lg font-extrabold text-slate-900">Durasi Sewa, BBM &amp; Serah Terima</h2>
                    </div>
                    <ul class="space-y-3 text-sm text-slate-600 leading-relaxed">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                            <span>Durasi sewa lepas kunci dihitung <strong>24 jam per hari</strong> sejak waktu pengambilan yang disepakati.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                            <span>Berlaku aturan BBM <strong>Same-to-Same</strong>: volume bahan bakar saat pengembalian wajib sama dengan kondisi saat unit diterima.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                            <span>Serah terima dan pengembalian unit wajib disertai <strong>checklist inspeksi fisik &amp; foto bersama</strong> (odometer, level BBM, eksterior, dan interior).</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                            <span>Layanan antar-jemput ke Bandara, Stasiun, Hotel, atau alamat rumah tersedia sesuai konfirmasi lokasi saat checkout.</span>
                        </li>
                    </ul>
                </div>

                {{-- Card 3: Deposit & Pembayaran --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center font-extrabold">03</div>
                        <h2 class="text-lg font-extrabold text-slate-900">Pembayaran &amp; Uang Jaminan (Deposit)</h2>
                    </div>
                    <ul class="space-y-3 text-sm text-slate-600 leading-relaxed">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span>
                            <span>Pemesanan dikonfirmasi setelah pembayaran <strong>DP minimal 50%</strong> atau pelunasan melalui Transfer Bank / Midtrans.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span>
                            <span>Pelunasan sisa sewa wajib diselesaikan maksimal saat serah terima kendaraan.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span>
                            <span>Uang jaminan (deposit) dikembalikan <strong>100% dalam 1×24 jam</strong> setelah unit kembali dalam kondisi baik, tanpa kekurangan BBM, overtime, atau pelanggaran ETLE.</span>
                        </li>
                    </ul>
                </div>

                {{-- Card 4: Larangan & Penggunaan --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-extrabold">04</div>
                        <h2 class="text-lg font-extrabold text-slate-900">Larangan &amp; Ketentuan Penggunaan</h2>
                    </div>
                    <ul class="space-y-3 text-sm text-slate-600 leading-relaxed">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span>
                            <span><strong>Dilarang memindahtangankan, menggadaikan, atau menyewakan kembali</strong> kendaraan kepada pihak lain tanpa izin tertulis.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span>
                            <span>Dilarang merokok di dalam kabin, membawa barang berbau menyengat (seperti durian tanpa wadah kedap), atau membawa hewan peliharaan tanpa izin (denda pembersihan kabin Rp 250.000).</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span>
                            <span>Dilarang menggunakan kendaraan untuk balapan, off-road ekstrem, atau kegiatan yang melanggar hukum RI.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span>
                            <span>Seluruh pelanggaran lalu lintas / tilang elektronik (<strong>ETLE</strong>) selama masa sewa menjadi tanggung jawab penuh penyewa.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- TAB 2: DENGAN SOPIR --}}
        <div x-show="tab === 'driver'" x-cloak x-transition class="mt-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-extrabold">01</div>
                        <h2 class="text-lg font-extrabold text-slate-900">Cakupan &amp; Jam Kerja Sopir</h2>
                    </div>
                    <ul class="space-y-3 text-sm text-slate-600 leading-relaxed">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                            <span>Tarif paket <strong>Dengan Sopir</strong> mencakup sewa unit mobil beserta jasa pengemudi profesional berlisensi (SIM A terverifikasi).</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                            <span>Jam operasional harian standar adalah <strong>12 jam per hari</strong> atau maksimal hingga pukul <strong>23:59 WIB</strong> (mana yang tercapai lebih dulu).</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                            <span>Detail nama sopir, nomor WhatsApp, dan plat nomor unit akan dikirimkan maksimal <strong>H-1 sebelum penjemputan</strong>.</span>
                        </li>
                    </ul>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-extrabold">02</div>
                        <h2 class="text-lg font-extrabold text-slate-900">Biaya di Luar Paket (Eksklusi)</h2>
                    </div>
                    <ul class="space-y-3 text-sm text-slate-600 leading-relaxed">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                            <span>Tarif dasar belum termasuk <strong>BBM, tarif tol, tiket parkir, serta tiket masuk objek wisata</strong> (kecuali disepakati paket <em>All-In</em>).</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                            <span><strong>Uang makan sopir</strong> sebesar Rp 50.000/hari (atau ditanggung bersama selama perjalanan).</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                            <span>Untuk perjalanan luar kota yang <strong>menginap</strong>, penyewa menyediakan penginapan layak bagi sopir atau biaya inap sebesar Rp 150.000/malam.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1 w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                            <span>Rute di luar zona dalam kota dapat dikenakan penyesuaian biaya zona sesuai jarak tempuh.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- TAB 3: OVERTIME, REFUND & ASURANSI --}}
        <div x-show="tab === 'policy'" x-cloak x-transition class="mt-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Overtime --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <span class="inline-block px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold mb-3">Overtime</span>
                    <h2 class="text-lg font-extrabold text-slate-900 mb-3">Keterlambatan &amp; Perpanjangan</h2>
                    <ul class="space-y-2.5 text-sm text-slate-600 leading-relaxed">
                        <li>&bull; Toleransi keterlambatan pengembalian maksimal <strong>30 menit</strong> dengan konfirmasi ke admin.</li>
                        <li>&bull; Keterlambatan di atas batas waktu dikenakan tarif <strong>Overtime per jam</strong> sesuai kelas unit (mulai Rp 35.000 – Rp 200.000/jam).</li>
                        <li>&bull; Keterlambatan lebih dari <strong>5 jam</strong> otomatis dihitung sebagai biaya sewa <strong>1 hari penuh</strong>.</li>
                        <li>&bull; Perpanjangan masa sewa wajib dikonfirmasi minimal <strong>6 jam</strong> sebelum jadwal selesai agar tidak bentrok dengan penyewa berikutnya.</li>
                    </ul>
                </div>

                {{-- Pembatalan & Refund --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <span class="inline-block px-2.5 py-1 rounded-full bg-sky-100 text-sky-800 text-xs font-bold mb-3">Pembatalan &amp; Refund</span>
                    <h2 class="text-lg font-extrabold text-slate-900 mb-3">Kebijakan Cancel &amp; Reschedule</h2>
                    <ul class="space-y-2.5 text-sm text-slate-600 leading-relaxed">
                        <li>&bull; Pembatalan <strong>&ge; 24 jam</strong> sebelum jadwal pick-up: <strong>Refund 100%</strong> atau gratis penjadwalan ulang (<em>reschedule</em>).</li>
                        <li>&bull; Pembatalan <strong>&lt; 24 jam</strong> sebelum jadwal pick-up: dikenakan potongan biaya administrasi <strong>50%</strong> dari total DP/tagihan.</li>
                        <li>&bull; <strong>No-Show</strong> (penyewa tidak hadir tanpa kabar &gt; 2 jam dari jadwal): pembayaran dianggap hangus (<em>non-refundable</em>).</li>
                        <li>&bull; Proses pengembalian dana (refund) memakan waktu <strong>1–3 hari kerja</strong> ke rekening pengirim.</li>
                    </ul>
                </div>

                {{-- Asuransi & Darurat --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <span class="inline-block px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold mb-3">Asuransi &amp; Darurat</span>
                    <h2 class="text-lg font-extrabold text-slate-900 mb-3">Proteksi &amp; Risiko Kecelakaan</h2>
                    <ul class="space-y-2.5 text-sm text-slate-600 leading-relaxed">
                        <li>&bull; Seluruh armada dilindungi <strong>Asuransi All-Risk</strong> aktif.</li>
                        <li>&bull; Jika terjadi baret/kerusakan akibat kelalaian penyewa (Lepas Kunci), dikenakan biaya klaim risiko sendiri (<em>Own Risk / Excess Fee</em>) mulai <strong>Rp 300.000 per panel/kejadian</strong>.</li>
                        <li>&bull; Jika terjadi kendala teknis di jalan yang bukan disebabkan kelalaian penyewa, kami menyediakan <strong>unit pengganti sekelas</strong> tanpa biaya tambahan.</li>
                        <li>&bull; Hubungi hotline darurat 24/7 kami segera jika terjadi insiden.</li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- FAQ Accordion --}}
        <div class="mt-14 bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-5 border-b border-slate-100">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Pertanyaan yang Sering Diajukan (FAQ)</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Informasi cepat seputar proses pemesanan dan ketentuan sewa.</p>
                </div>
                <a href="{{ route('home') }}#fleet" wire:navigate class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-600 hover:text-amber-700">
                    Lihat Pilihan Armada &rarr;
                </a>
            </div>

            @php
                $faqs = [
                    1 => [
                        'q' => 'Apakah unit bisa diantar ke Bandara, Stasiun, atau Hotel?',
                        'a' => 'Bisa! Kami melayani pengantaran dan penjemputan unit 24 jam ke Bandara, Stasiun, Hotel, maupun alamat rumah Anda. Cukup tuliskan titik lokasi pengambilan dan pengembalian pada formulir checkout.',
                    ],
                    2 => [
                        'q' => 'Bagaimana jika saya ingin memperpanjang masa sewa di tengah perjalanan?',
                        'a' => 'Silakan hubungi admin melalui WhatsApp minimal 6 jam sebelum jadwal pengembalian. Jika unit tidak sedang di-booking penyewa lain pada tanggal tersebut, perpanjangan langsung disetujui dengan tarif harian normal.',
                    ],
                    3 => [
                        'q' => 'Kapan uang jaminan (deposit) lepas kunci dikembalikan?',
                        'a' => 'Deposit dikembalikan penuh (100%) maksimal 1×24 jam setelah unit diterima kembali, melewati pengecekan fisik, level BBM sesuai, dan tidak terdapat denda keterlambatan.',
                    ],
                    4 => [
                        'q' => 'Bagaimana jika terjadi tilang elektronik (ETLE) saat masa sewa?',
                        'a' => 'Jika surat konfirmasi ETLE masuk sesuai tanggal dan jam penyewaan Anda, bukti foto pelanggaran akan kami kirimkan dan biaya denda tilang menjadi tanggung jawab penyewa.',
                    ],
                    5 => [
                        'q' => 'Apakah saya bisa melakukan pembayaran DP terlebih dahulu?',
                        'a' => 'Ya, Anda dapat mengamankan jadwal unit dengan DP minimal 50% melalui transfer bank atau Midtrans, lalu melunasi sisanya saat serah terima kendaraan.',
                    ],
                ];
            @endphp

            <div class="divide-y divide-slate-100 mt-2">
                @foreach($faqs as $id => $faq)
                    <div class="py-3.5">
                        <button
                            type="button"
                            @click="openFaq = openFaq === {{ $id }} ? null : {{ $id }}"
                            class="w-full flex items-center justify-between gap-4 text-left"
                        >
                            <span class="text-sm font-bold text-slate-900">{{ $faq['q'] }}</span>
                            <svg
                                :class="openFaq === {{ $id }} ? 'rotate-180 text-amber-500' : 'text-slate-400'"
                                class="w-5 h-5 shrink-0 transition-transform duration-200"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <p x-show="openFaq === {{ $id }}" x-collapse class="mt-2.5 text-sm text-slate-600 leading-relaxed pr-6">
                            {{ $faq['a'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Bottom CTA Banner --}}
        <div class="mt-10 rounded-3xl bg-slate-900 text-white p-6 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <h3 class="text-xl font-extrabold">Siap Memulai Perjalanan Anda?</h3>
                <p class="text-sm text-slate-300 mt-1">Pilih armada terbaik kami sekarang atau konsultasikan kebutuhan perjalanan Anda dengan tim CS 24/7.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('home') }}" wire:navigate class="px-5 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-900 font-bold text-sm transition">
                    Pilih Mobil Sekarang
                </a>
                <a href="https://wa.me/6281234567890" target="_blank" class="px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-sm border border-white/15 transition">
                    Chat WhatsApp CS
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
