@php
    $seo = \App\Models\SeoSetting::current();
    $invoiceNumber = 'INV-' . $booking->booking_code;

    $payBadge = match ($booking->payment_status) {
        'paid' => ['label' => 'LUNAS', 'bg' => '#DCFCE7', 'color' => '#166534', 'border' => '#86EFAC'],
        'partial' => ['label' => 'DP / SEBAGIAN', 'bg' => '#FEF3C7', 'color' => '#92400E', 'border' => '#FCD34D'],
        'refunded' => ['label' => 'REFUND', 'bg' => '#F1F5F9', 'color' => '#475569', 'border' => '#CBD5E1'],
        default => ['label' => 'BELUM BAYAR', 'bg' => '#FEE2E2', 'color' => '#991B1B', 'border' => '#FCA5A5'],
    };

    $carSubtotal = (float) $booking->price_per_day * (int) $booking->total_days;
    $driverFee = (float) ($booking->driver_fee ?? 0);
    $depositAmount = (float) ($booking->deposit_amount ?? 0);
    $lateFee = (float) ($booking->late_fee_amount ?? 0);
    $totalAmount = (float) $booking->total_amount;
    $dpAmount = (float) ($booking->dp_amount ?? 0);
    $remaining = max(0, $totalAmount - $dpAmount);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoiceNumber }} — {{ $seo->site_name ?? 'Motive.id' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alata&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Red+Hat+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-display { font-family: 'Alata', sans-serif; }
        .font-mono-code { font-family: 'Red Hat Mono', monospace; }
        @media print {
            @page { size: A4 portrait; margin: 10mm; }
            body { background: #ffffff !important; padding: 0 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
            #invoice-capture { box-shadow: none !important; border: none !important; border-radius: 0 !important; max-width: 100% !important; margin: 0 !important; }
        }
    </style>
</head>
<body class="bg-[#F4F2FD] min-h-screen py-8 px-4 flex flex-col items-center text-slate-800">

    <!-- Floating Action Toolbar (Hidden when Print/Export) -->
    <div class="no-print w-full max-w-[820px] mb-6 bg-white border border-slate-200 rounded-2xl px-4 py-3 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <a href="javascript:window.history.length > 1 ? window.history.back() : window.close()" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali</span>
            </a>
            <span class="hidden sm:inline text-xs font-mono-code text-slate-500 ml-1">{{ $invoiceNumber }}</span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button
                type="button"
                id="btn-export-jpg"
                onclick="exportInvoiceJPG()"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-900 text-xs font-extrabold shadow-sm transition cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Export JPG</span>
            </button>

            <button
                type="button"
                id="btn-export-pdf"
                onclick="exportInvoicePDF()"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-extrabold shadow-sm transition cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Export PDF</span>
            </button>

            <button
                type="button"
                onclick="window.print()"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-extrabold shadow-sm transition cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Print</span>
            </button>
        </div>
    </div>

    <!-- Invoice Document Sheet (Captured for JPG & PDF) -->
    <main id="invoice-capture" class="w-full max-w-[820px] bg-white rounded-[24px] border border-slate-200 shadow-xl overflow-hidden">
        <!-- Top Dark Header -->
        <div class="bg-[#12131A] text-white px-8 py-7 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="flex items-center gap-3.5">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-12 h-12 rounded-xl object-contain bg-amber-500">
                <div>
                    <h1 class="font-display text-2xl tracking-tight text-white leading-none">{{ $seo->site_name ?? 'Motive.id' }}</h1>
                    <p class="text-[11px] text-slate-400 mt-1">{{ $seo->schema_address ?? 'Kantor Rental Utama' }}{{ $seo->schema_city ? ', ' . $seo->schema_city : '' }}</p>
                    <p class="text-[11px] text-amber-400 font-semibold">{{ $seo->schema_phone ?? '+62-812-3456-7890' }}</p>
                </div>
            </div>

            <div class="sm:text-right">
                <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-400">Official Invoice</span>
                <p class="font-mono-code text-xl font-bold text-white mt-0.5">{{ $invoiceNumber }}</p>
                <p class="text-xs text-slate-400 mt-1">Tanggal: {{ ($booking->created_at ?? now())->translatedFormat('d F Y, H:i') }}</p>
                <span
                    class="inline-block mt-2 px-3 py-1 rounded-full text-[11px] font-extrabold tracking-wider"
                    style="background: {{ $payBadge['bg'] }}; color: {{ $payBadge['color'] }}; border: 1px solid {{ $payBadge['border'] }};"
                >
                    {{ $payBadge['label'] }}
                </span>
            </div>
        </div>

        <!-- Body -->
        <div class="p-8 space-y-7">
            <!-- Customer & Rental Info -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pb-6 border-b border-slate-200">
                <div class="space-y-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Ditagihkan Kepada</span>
                    <p class="text-base font-extrabold text-slate-900">{{ $booking->customer_name }}</p>
                    <p class="text-xs text-slate-600">WhatsApp / HP: <strong class="text-slate-800">{{ $booking->customer_phone }}</strong></p>
                    @if($booking->customer_email)
                        <p class="text-xs text-slate-600">Email: {{ $booking->customer_email }}</p>
                    @endif
                    @if($booking->customer_identity_number)
                        <p class="text-xs text-slate-600">NIK / SIM: <span class="font-mono-code">{{ $booking->customer_identity_number }}</span></p>
                    @endif
                    @if($booking->customer_address)
                        <p class="text-xs text-slate-500 pt-0.5">{{ $booking->customer_address }}</p>
                    @endif
                </div>

                <div class="space-y-1.5 sm:text-right">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Detail Armada &amp; Jadwal</span>
                    <p class="text-base font-extrabold text-slate-900">{{ $booking->car?->name ?? '-' }}</p>
                    <p class="text-xs text-slate-600">
                        Plat: <strong class="font-mono-code text-slate-800">{{ $booking->car?->plate_number ?? '-' }}</strong>
                        &bull; {{ ucfirst((string) ($booking->car?->transmission ?? '-')) }}
                    </p>
                    <p class="text-xs text-slate-600">
                        Layanan: <strong class="text-slate-800">{{ $booking->rental_type === 'with_driver' ? 'Dengan Sopir' : 'Lepas Kunci (Self Drive)' }}</strong>
                        @if($booking->driver)
                            ({{ $booking->driver->name }})
                        @endif
                    </p>
                    <p class="text-xs text-slate-600">
                        Jadwal: <strong class="text-slate-800">{{ $booking->start_date?->format('d M Y H:i') }}</strong> s/d <strong class="text-slate-800">{{ $booking->end_date?->format('d M Y H:i') }}</strong>
                    </p>
                    @if($booking->pickup_location)
                        <p class="text-xs text-slate-500">Pick-up: {{ $booking->pickup_location }}</p>
                    @endif
                </div>
            </div>

            <!-- Itemized Table -->
            <div class="overflow-hidden rounded-2xl border border-slate-200">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3.5 px-4">Deskripsi Layanan</th>
                            <th class="py-3.5 px-4 text-center">Qty / Durasi</th>
                            <th class="py-3.5 px-4 text-right">Harga Satuan</th>
                            <th class="py-3.5 px-4 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <tr>
                            <td class="py-4 px-4">
                                <p class="font-bold text-slate-900">Sewa Unit {{ $booking->car?->name ?? 'Mobil' }}</p>
                                <p class="text-xs text-slate-500">Kode Booking: <span class="font-mono-code">{{ $booking->booking_code }}</span></p>
                            </td>
                            <td class="py-4 px-4 text-center font-mono-code text-xs font-semibold text-slate-700">{{ $booking->total_days }} Hari</td>
                            <td class="py-4 px-4 text-right font-mono-code text-xs text-slate-700">Rp {{ number_format((float) $booking->price_per_day, 0, ',', '.') }}</td>
                            <td class="py-4 px-4 text-right font-mono-code text-sm font-bold text-slate-900">Rp {{ number_format($carSubtotal, 0, ',', '.') }}</td>
                        </tr>

                        @if($driverFee > 0)
                            <tr>
                                <td class="py-3.5 px-4">
                                    <p class="font-semibold text-slate-800">Jasa Sopir Profesional</p>
                                    <p class="text-xs text-slate-500">{{ $booking->driver?->name ?? 'Sopir Perusahaan' }}</p>
                                </td>
                                <td class="py-3.5 px-4 text-center font-mono-code text-xs text-slate-700">{{ $booking->total_days }} Hari</td>
                                <td class="py-3.5 px-4 text-right font-mono-code text-xs text-slate-700">Rp {{ number_format($driverFee / max(1, (int) $booking->total_days), 0, ',', '.') }}</td>
                                <td class="py-3.5 px-4 text-right font-mono-code text-sm font-bold text-slate-900">Rp {{ number_format($driverFee, 0, ',', '.') }}</td>
                            </tr>
                        @endif

                        @if($depositAmount > 0)
                            <tr>
                                <td class="py-3.5 px-4">
                                    <p class="font-semibold text-slate-800">Uang Jaminan (Security Deposit)</p>
                                    <p class="text-xs text-slate-500">Dikembalikan 100% maks. 1×24 jam setelah unit kembali aman</p>
                                </td>
                                <td class="py-3.5 px-4 text-center font-mono-code text-xs text-slate-700">1</td>
                                <td class="py-3.5 px-4 text-right font-mono-code text-xs text-slate-700">Rp {{ number_format($depositAmount, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-4 text-right font-mono-code text-sm font-bold text-slate-900">Rp {{ number_format($depositAmount, 0, ',', '.') }}</td>
                            </tr>
                        @endif

                        @if($lateFee > 0)
                            <tr>
                                <td class="py-3.5 px-4">
                                    <p class="font-semibold text-rose-700">Denda Keterlambatan / Biaya Tambahan</p>
                                </td>
                                <td class="py-3.5 px-4 text-center font-mono-code text-xs text-slate-700">1</td>
                                <td class="py-3.5 px-4 text-right font-mono-code text-xs text-rose-700">Rp {{ number_format($lateFee, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-4 text-right font-mono-code text-sm font-bold text-rose-700">Rp {{ number_format($lateFee, 0, ',', '.') }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Totals & Notes -->
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-6 items-start">
                <div class="sm:col-span-6 space-y-2 text-xs text-slate-500 leading-relaxed">
                    <p class="font-bold text-slate-700 uppercase tracking-wider text-[11px]">Catatan &amp; Ketentuan</p>
                    <p>{{ $booking->notes ?: 'Harap membawa e-KTP dan SIM A asli saat serah terima unit. Pengembalian BBM mengikuti posisi awal (Same-to-Same).' }}</p>
                </div>

                <div class="sm:col-span-6 rounded-2xl bg-slate-50 border border-slate-200 p-5 space-y-2.5">
                    <div class="flex items-center justify-between text-xs text-slate-600">
                        <span>Subtotal Sewa</span>
                        <span class="font-mono-code font-semibold text-slate-800">Rp {{ number_format((float) $booking->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if($depositAmount > 0)
                        <div class="flex items-center justify-between text-xs text-slate-600">
                            <span>Security Deposit</span>
                            <span class="font-mono-code font-semibold text-slate-800">Rp {{ number_format($depositAmount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if($lateFee > 0)
                        <div class="flex items-center justify-between text-xs text-rose-600">
                            <span>Biaya Tambahan / Overtime</span>
                            <span class="font-mono-code font-semibold">Rp {{ number_format($lateFee, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="pt-3 border-t border-slate-200 flex items-center justify-between">
                        <span class="text-sm font-extrabold text-slate-900">Total Tagihan</span>
                        <span class="font-display text-2xl text-slate-900">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                    </div>

                    @if($booking->payment_status === 'partial' && $dpAmount > 0)
                        <div class="pt-2 border-t border-dashed border-slate-300 space-y-1.5 text-xs">
                            <div class="flex items-center justify-between text-emerald-700 font-bold">
                                <span>DP Dibayar</span>
                                <span class="font-mono-code">- Rp {{ number_format($dpAmount, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between text-amber-700 font-extrabold text-sm">
                                <span>Sisa Pelunasan</span>
                                <span class="font-mono-code">Rp {{ number_format($remaining, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Footer -->
            <div class="pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-400">
                <span>Invoice ini diterbitkan secara elektronik oleh sistem <strong class="text-slate-600">{{ $seo->site_name ?? 'Motive.id' }}</strong> dan sah tanpa tanda tangan basah.</span>
                <span class="font-mono-code">{{ url('/booking/' . $booking->booking_code) }}</span>
            </div>
        </div>
    </main>

    <script>
        async function captureInvoiceCanvas() {
            const el = document.getElementById('invoice-capture');
            return await html2canvas(el, {
                scale: 2,
                useCORS: true,
                backgroundColor: '#ffffff',
                logging: false
            });
        }

        async function exportInvoiceJPG() {
            const btn = document.getElementById('btn-export-jpg');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerText = 'Memproses JPG...';
            try {
                const canvas = await captureInvoiceCanvas();
                const link = document.createElement('a');
                link.download = '{{ $invoiceNumber }}.jpg';
                link.href = canvas.toDataURL('image/jpeg', 0.95);
                link.click();
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }

        async function exportInvoicePDF() {
            const btn = document.getElementById('btn-export-pdf');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerText = 'Memproses PDF...';
            try {
                const canvas = await captureInvoiceCanvas();
                const imgData = canvas.toDataURL('image/jpeg', 0.95);
                const { jsPDF } = window.jspdf;
                const pdf = new jsPDF({ orientation: 'p', unit: 'mm', format: 'a4' });
                const pageWidth = pdf.internal.pageSize.getWidth();
                const pageHeight = pdf.internal.pageSize.getHeight();
                const margin = 8;
                const imgWidth = pageWidth - (margin * 2);
                const imgHeight = (canvas.height * imgWidth) / canvas.width;

                let finalWidth = imgWidth;
                let finalHeight = imgHeight;
                if (finalHeight > pageHeight - (margin * 2)) {
                    finalHeight = pageHeight - (margin * 2);
                    finalWidth = (canvas.width * finalHeight) / canvas.height;
                }

                const offsetX = (pageWidth - finalWidth) / 2;
                pdf.addImage(imgData, 'JPEG', offsetX, margin, finalWidth, finalHeight);
                pdf.save('{{ $invoiceNumber }}.pdf');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }
    </script>
</body>
</html>
