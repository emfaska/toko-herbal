@extends('customer.layouts.app')

@section('title', 'Cek Status Pesanan - Agency Herbal')

@section('content')
<div class="max-w-4xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-10">
    <div class="text-center mb-6 sm:mb-8 max-w-xl mx-auto">
        <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mb-2 tracking-tight">Cek Status Pesanan</h1>
        <p class="text-slate-500 text-xs sm:text-sm leading-relaxed">Masukkan nomor pesanan Anda (contoh: <code class="bg-slate-100 px-2 py-0.5 rounded text-herbal-800 font-mono">TH-20260810-0001</code>) untuk melihat status pengiriman terbaru.</p>
    </div>

    <!-- Search Tracking Form -->
    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-100 p-5 sm:p-8 shadow-card mb-6 sm:mb-8">
        <form action="{{ route('customer.order.track') }}" method="GET" class="flex flex-col sm:flex-row gap-3 sm:gap-4">
            <div class="flex-grow">
                <label for="order_number" class="sr-only">Nomor Pesanan</label>
                <input type="text" 
                       id="order_number" 
                       name="order_number" 
                       value="{{ $searchedNumber }}" 
                       placeholder="Masukkan Nomor Pesanan (TH-XXXXXXXX-XXXX)" 
                       class="w-full px-4 sm:px-5 py-3 sm:py-4 bg-slate-50 border border-slate-200/80 rounded-2xl text-base sm:text-lg focus:ring-2 focus:ring-herbal-500 focus:border-herbal-500 transition-all outline-none font-mono uppercase tracking-wider font-bold min-h-[48px]">
            </div>
            <button type="submit" class="w-full sm:w-auto px-6 sm:px-8 py-3.5 sm:py-4 bg-herbal-700 hover:bg-herbal-800 text-white font-extrabold rounded-2xl shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center min-h-[48px]">
                <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <span>Lacak Pesanan</span>
            </button>
        </form>
    </div>

    <!-- Search Result Display -->
    @if($error)
        <div class="bg-red-50 border border-red-200 text-red-900 rounded-2xl sm:rounded-3xl p-6 sm:p-8 text-center shadow-card">
            <div class="w-12 h-12 sm:w-14 sm:h-14 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <h2 class="text-base sm:text-lg font-extrabold mb-1">{{ $error }}</h2>
            <p class="text-xs sm:text-sm text-red-600">Pastikan nomor pesanan yang Anda masukkan sudah benar.</p>
        </div>
    @elseif($order)
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-100 p-5 sm:p-10 shadow-card">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-5 sm:pb-6 mb-5 sm:mb-6 border-b border-slate-100 gap-3 sm:gap-4">
                <div>
                    <span class="text-[9px] sm:text-[10px] uppercase font-extrabold tracking-wider text-slate-400 block mb-1">Nomor Pesanan</span>
                    <h2 class="text-xl sm:text-3xl font-extrabold text-herbal-900 tracking-wide font-mono break-all">{{ $order->order_number }}</h2>
                </div>

                <div>
                    @php
                        $badgeClasses = [
                            'yellow' => 'bg-amber-100 text-amber-800 border-amber-200',
                            'blue' => 'bg-blue-100 text-blue-800 border-blue-200',
                            'indigo' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                            'green' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'red' => 'bg-red-100 text-red-800 border-red-200',
                        ];
                        $class = $badgeClasses[$statusColor] ?? 'bg-slate-100 text-slate-800 border-slate-200';
                    @endphp
                    <span class="inline-flex items-center px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full text-xs sm:text-sm font-extrabold border shadow-sm {{ $class }}">
                        <span class="w-2 h-2 rounded-full bg-current mr-1.5 sm:mr-2 animate-pulse"></span>
                        {{ $statusLabel }}
                    </span>
                </div>
            </div>

            <!-- Customer Details Card -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 sm:gap-4 mb-6 sm:mb-8 p-4 sm:p-5 bg-slate-50/80 rounded-2xl border border-slate-100 text-xs sm:text-sm">
                <div>
                    <span class="text-[11px] sm:text-xs text-slate-400 block mb-0.5 sm:mb-1 font-semibold">Nama Pemesan</span>
                    <span class="font-bold text-slate-900">{{ $order->customer->name ?? 'Pelanggan' }}</span>
                </div>
                <div>
                    <span class="text-[11px] sm:text-xs text-slate-400 block mb-0.5 sm:mb-1 font-semibold">Nomor Telepon</span>
                    <span class="font-bold text-slate-900">{{ $order->customer->phone ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-[11px] sm:text-xs text-slate-400 block mb-0.5 sm:mb-1 font-semibold">Jenis Layanan</span>
                    @if(($order->service_type ?? 'pickup') === 'delivery')
                        <span class="inline-flex items-center px-2.5 py-1 bg-blue-50 text-blue-800 border border-blue-200 rounded-lg text-xs font-bold">
                            <span class="mr-1">🚚</span> Pesan Antar
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-1 bg-amber-50 text-amber-800 border border-amber-200 rounded-lg text-xs font-bold">
                            <span class="mr-1">📦</span> Pesan & Ambil di Toko
                        </span>
                    @endif
                </div>
                <div>
                    <span class="text-[11px] sm:text-xs text-slate-400 block mb-0.5 sm:mb-1 font-semibold">Tanggal Pemesanan</span>
                    <span class="font-bold text-slate-900">{{ $order->ordered_at ? $order->ordered_at->format('d M Y H:i') : ($order->created_at ? $order->created_at->format('d M Y H:i') : '-') }} WIB</span>
                </div>
                <div class="sm:col-span-2 pt-2 border-t border-slate-200/60">
                    <span class="text-[11px] sm:text-xs text-slate-400 block mb-0.5 sm:mb-1 font-semibold">Alamat / Lokasi Pengambilan</span>
                    <span class="font-bold text-slate-900 leading-relaxed break-words">{{ $order->customer->address ?? 'Ambil di Toko Agency Herbal' }}</span>
                </div>
                @if($order->notes)
                    <div class="sm:col-span-2 pt-2 border-t border-slate-200/60">
                        <span class="text-[11px] sm:text-xs text-slate-400 block mb-0.5 sm:mb-1 font-semibold">Catatan Pesanan</span>
                        <span class="font-medium text-slate-700 italic">"{{ $order->notes }}"</span>
                    </div>
                @endif
            </div>

            <!-- Order Items Breakdown Table -->
            <h3 class="font-extrabold text-slate-900 text-sm sm:text-base mb-3">Daftar Produk Pesanan</h3>
            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden mb-6 shadow-sm">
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
                    <span class="text-herbal-950 font-extrabold">Total Pembayaran</span>
                    <span class="text-herbal-800 text-lg sm:text-xl font-extrabold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
