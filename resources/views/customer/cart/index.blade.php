@extends('customer.layouts.app')

@section('title', 'Keranjang Belanja - Agency Herbal')

@section('content')
<div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-10">
    <div class="flex items-center justify-between mb-6 sm:mb-8">
        <div>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Keranjang Belanja</h1>
            <p class="text-slate-500 text-xs sm:text-sm mt-1">Periksa kembali daftar pesanan produk herbal Anda sebelum checkout.</p>
        </div>
    </div>

    @if(count($cart) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8 items-start">
            <!-- Cart Items List -->
            <div class="lg:col-span-2 space-y-3 sm:space-y-4">
                @foreach($cart as $id => $item)
                    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-100 p-4 sm:p-6 shadow-card hover:shadow-md transition-all flex flex-col sm:flex-row items-stretch sm:items-center gap-4 sm:gap-5">
                        <div class="flex items-center gap-3.5 sm:gap-4 flex-grow min-w-0">
                            <!-- Product Image Frame -->
                            <div class="w-16 h-16 sm:w-20 sm:h-20 bg-slate-50 rounded-xl sm:rounded-2xl flex-shrink-0 flex items-center justify-center overflow-hidden border border-slate-100">
                                @if(!empty($item['image']))
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-7 h-7 text-herbal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                    </svg>
                                @endif
                            </div>

                            <!-- Product Title & Unit Price -->
                            <div class="min-w-0 flex-grow">
                                <h2 class="font-extrabold text-slate-900 text-sm sm:text-base mb-1 line-clamp-2 leading-snug">
                                    <a href="{{ route('customer.products.show', $item['slug'] ?? $item['product_id']) }}" class="hover:text-herbal-700 transition">
                                        {{ $item['name'] }}
                                    </a>
                                </h2>
                                <span class="text-xs text-slate-500 font-medium block">
                                    Harga: <strong class="text-slate-700">Rp {{ number_format($item['price'], 0, ',', '.') }}</strong>
                                </span>
                            </div>
                        </div>

                        <!-- Bottom row on mobile / Right column on desktop: Quantity, Remove, Subtotal -->
                        <div class="flex items-center justify-between sm:justify-end gap-3 sm:gap-4 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                            <!-- Quantity Stepper Form -->
                            <div class="flex items-center space-x-2">
                                <form action="{{ route('customer.cart.update', $item['product_id']) }}" method="POST" class="flex items-center space-x-1.5 bg-slate-50 p-1 rounded-xl sm:rounded-2xl border border-slate-200/80">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" 
                                           name="quantity" 
                                           value="{{ $item['quantity'] }}" 
                                           min="1" 
                                           max="{{ $item['stock'] ?? 999 }}" 
                                           class="w-12 sm:w-14 py-1 sm:py-1.5 px-1 bg-white rounded-lg sm:rounded-xl text-center font-extrabold text-xs sm:text-sm text-slate-800 border-none shadow-sm focus:outline-none min-h-[36px]">
                                    <button type="submit" class="px-2.5 sm:px-3 py-1 sm:py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold rounded-lg sm:rounded-xl transition min-h-[36px]" title="Update Jumlah">
                                        Ubah
                                    </button>
                                </form>

                                <!-- Remove Form -->
                                <form action="{{ route('customer.cart.remove', $item['product_id']) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 sm:p-2.5 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-xl sm:rounded-2xl transition border border-transparent hover:border-red-200 min-w-[36px] min-h-[36px] flex items-center justify-center" title="Hapus Produk">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>

                            <!-- Line Item Subtotal -->
                            <div class="text-right flex-shrink-0 min-w-[100px] sm:min-w-[110px]">
                                <span class="text-[9px] uppercase font-bold text-slate-400 block sm:hidden">Total</span>
                                <span class="font-extrabold text-herbal-800 text-sm sm:text-base md:text-lg">
                                    Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Sticky Order Summary Sidebar Card -->
            <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-100 p-5 sm:p-8 shadow-card h-fit sticky top-24">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900 mb-4 pb-3 border-b border-slate-100">Ringkasan Pesanan</h2>

                <div class="space-y-3 mb-6 text-xs sm:text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Total Kuantitas</span>
                        <span class="font-bold text-slate-900">{{ $totalQuantity }} item</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-600 pt-3 border-t border-slate-100">
                        <span class="font-bold text-sm sm:text-base text-slate-900">Total Harga</span>
                        <span class="font-extrabold text-xl sm:text-2xl text-herbal-800">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="space-y-3">
                    <a href="{{ route('customer.checkout.index') }}" class="w-full py-3.5 sm:py-4 bg-herbal-700 hover:bg-herbal-800 text-white font-extrabold rounded-2xl text-center block text-sm shadow-md hover:shadow-lg transition-all duration-200 transform hover:-translate-y-0.5 min-h-[48px] flex items-center justify-center">
                        Lanjut ke Checkout &rarr;
                    </a>
                    <a href="{{ route('customer.products.index') }}" class="w-full py-3 sm:py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold rounded-2xl text-center block text-xs sm:text-sm transition min-h-[44px] flex items-center justify-center">
                        Lanjut Belanja
                    </a>
                </div>
            </div>
        </div>
    @else
        <!-- Empty Cart State -->
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-100 p-8 sm:p-14 text-center max-w-lg mx-auto shadow-card">
            <div class="w-16 h-16 sm:w-20 sm:h-20 bg-herbal-50 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-5 text-herbal-600 shadow-sm">
                <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
            </div>
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 mb-2">Tidak ada produk di keranjang.</h2>
            <p class="text-xs sm:text-sm text-slate-500 mb-5 sm:mb-6 leading-relaxed">Keranjang Anda masih kosong. Yuk pilih produk yang ingin kamu pesan dari Agency Herbal.</p>
            <a href="{{ route('customer.products.index') }}" class="px-6 sm:px-8 py-3 sm:py-3.5 bg-herbal-700 hover:bg-herbal-800 text-white font-extrabold rounded-2xl text-xs sm:text-sm transition-all shadow-md inline-block min-h-[44px]">
                Kembali ke Produk
            </a>
        </div>
    @endif
</div>
@endsection
