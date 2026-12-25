@extends('customer.layouts.app')

@section('title', 'Pesanan Berhasil - Agency Herbal')

@section('content')
<div class="max-w-4xl mx-auto px-3 sm:px-6 lg:px-8 py-8 sm:py-14">
    <div class="bg-white rounded-2xl sm:rounded-3xl md:rounded-[2.5rem] border border-slate-100 p-5 sm:p-10 md:p-14 shadow-card text-center">
        <!-- Success Animated Badge Icon -->
        <div class="w-16 h-16 sm:w-20 sm:h-20 bg-emerald-100/80 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6 shadow-sm border border-emerald-200/60">
            <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <h1 class="text-xl sm:text-3xl md:text-4xl font-extrabold text-slate-900 mb-2 sm:mb-3 tracking-tight">Pesanan Berhasil Dibuat!</h1>
        <p class="text-slate-500 text-xs sm:text-base mb-6 sm:mb-8 max-w-md mx-auto leading-relaxed">
            Terima kasih telah berbelanja di Agency Herbal. Pesanan Anda telah tersimpan dan siap diproses oleh tim kami.
        </p>

        <!-- Order Information Details Card -->
        <div class="bg-slate-50/80 rounded-2xl sm:rounded-3xl p-4 sm:p-8 mb-6 sm:mb-8 text-left border border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
            <div>
                <span class="text-[9px] sm:text-[10px] uppercase font-extrabold tracking-wider text-slate-400 block mb-1">Nomor Pesanan</span>
                <span class="text-base sm:text-2xl font-extrabold text-herbal-800 tracking-wide font-mono break-all" id="order-number-display">{{ $order->order_number }}</span>
            </div>
            <div>
                <span class="text-[9px] sm:text-[10px] uppercase font-extrabold tracking-wider text-slate-400 block mb-1">Status Pesanan</span>
                <span class="inline-flex items-center px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800 border border-amber-200">
                    <span class="w-2 h-2 rounded-full bg-amber-500 mr-1.5 animate-pulse"></span>
                    Menunggu Konfirmasi
                </span>
            </div>
            <div>
                <span class="text-[9px] sm:text-[10px] uppercase font-extrabold tracking-wider text-slate-400 block mb-1">Jenis Layanan</span>
                @if(($order->service_type ?? 'pickup') === 'delivery')
                    <span class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-800 border border-blue-200 rounded-xl text-xs font-bold">
                        <span class="mr-1.5">🚚</span> Pesan Antar
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 bg-amber-50 text-amber-800 border border-amber-200 rounded-xl text-xs font-bold">
                        <span class="mr-1.5">📦</span> Pesan & Ambil di Toko
                    </span>
                @endif
            </div>
            <div>
                <span class="text-[9px] sm:text-[10px] uppercase font-extrabold tracking-wider text-slate-400 block mb-1">Tanggal Pesanan</span>
                <span class="text-xs sm:text-sm font-bold text-slate-800">{{ $order->ordered_at ? $order->ordered_at->format('d M Y H:i') : now()->format('d M Y H:i') }} WIB</span>
            </div>
            <div>
                <span class="text-[9px] sm:text-[10px] uppercase font-extrabold tracking-wider text-slate-400 block mb-1">Penerima</span>
                <span class="text-xs sm:text-sm font-bold text-slate-800">{{ $order->customer->name ?? 'Pelanggan' }} ({{ $order->customer->phone ?? '-' }})</span>
            </div>
            <div>
                <span class="text-[9px] sm:text-[10px] uppercase font-extrabold tracking-wider text-slate-400 block mb-1">Alamat / Lokasi Pengambilan</span>
                <span class="text-xs sm:text-sm font-medium text-slate-800 break-words">{{ $order->customer->address ?? 'Ambil di Toko Agency Herbal' }}</span>
            </div>
        </div>

        <!-- Order Items Breakdown -->
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-100 overflow-hidden mb-6 sm:mb-8 text-left shadow-sm">
            <div class="p-3.5 sm:p-4 bg-slate-50 border-b border-slate-100 font-extrabold text-[11px] sm:text-xs uppercase tracking-wider text-slate-700">
                Rincian Produk
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($order->orderItems as $item)
                    <div class="p-3.5 sm:p-5 flex justify-between items-center text-xs sm:text-sm gap-3">
                        <div class="min-w-0 pr-2">
                            <span class="font-bold text-slate-900 block leading-snug truncate">{{ $item->product_name }}</span>
                            <span class="text-[11px] sm:text-xs text-slate-500 font-medium">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                        </div>
                        <span class="font-extrabold text-slate-900 flex-shrink-0">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>
            <div class="p-4 sm:p-5 bg-herbal-50/80 border-t border-herbal-100 flex justify-between items-center text-sm sm:text-base font-bold">
                <span class="text-herbal-950 font-extrabold">Total Pesanan</span>
                <span class="text-herbal-800 text-lg sm:text-xl font-extrabold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Action CTAs -->
        <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center">
            <a href="{{ route('customer.order.track', ['order_number' => $order->order_number]) }}" 
               class="w-full sm:w-auto px-6 sm:px-8 py-3.5 sm:py-4 bg-herbal-700 hover:bg-herbal-800 text-white font-extrabold rounded-2xl shadow-md hover:shadow-lg transition-all duration-200 transform hover:-translate-y-0.5 min-h-[48px] flex items-center justify-center">
                Cek Status Pesanan
            </a>
            <a href="{{ route('customer.products.index') }}" 
               class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold rounded-2xl transition-all min-h-[44px] flex items-center justify-center">
                Kembali Belanja
            </a>
        </div>
    </div>
</div>
@endsection
