<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-8">
        <div class="w-14 h-14 rounded-2xl bg-brand-100 text-brand-600 flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Lacak Status Pesanan Sewa Mobil</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-2">
            Masukkan <strong>Kode Booking</strong> atau <strong>Nomor WhatsApp</strong> yang digunakan saat pemesanan.
        </p>
    </div>

    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm">
        @if(session()->has('error'))
            <div class="mb-4 p-4 rounded-xl bg-red-50 text-red-700 text-xs font-semibold border border-red-200">
                {{ session('error') }}
            </div>
        @endif

        <form wire:submit.prevent="search" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kode Booking / No. WhatsApp</label>
                <input 
                    type="text" 
                    wire:model="query" 
                    placeholder="Contoh: BOOK-A1B2C3 atau 081234567890" 
                    class="w-full px-4 py-3 bg-slate-50 rounded-xl border border-slate-200 text-sm font-semibold focus:ring-2 focus:ring-brand-500 focus:outline-none">
                @error('query') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <button 
                type="submit" 
                class="w-full py-3.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm shadow-md shadow-brand-600/20 transition">
                Cari & Lihat E-Voucher Pesanan
            </button>
        </form>
    </div>
</div>
