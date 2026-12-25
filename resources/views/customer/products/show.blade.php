@extends('customer.layouts.app')

@section('title', $product->name . ' - Agency Herbal')

@section('content')
<div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-10">
    <!-- Breadcrumb -->
    <nav class="flex mb-6 sm:mb-8 text-xs sm:text-sm text-slate-500 space-x-2 font-medium items-center overflow-x-auto whitespace-nowrap pb-1">
        <a href="{{ route('customer.home') }}" class="hover:text-herbal-700 transition flex-shrink-0">Beranda</a>
        <span class="text-slate-300 flex-shrink-0">/</span>
        <a href="{{ route('customer.products.index') }}" class="hover:text-herbal-700 transition flex-shrink-0">Produk</a>
        <span class="text-slate-300 flex-shrink-0">/</span>
        <span class="text-slate-900 font-bold truncate max-w-[160px] sm:max-w-xs">{{ $product->name }}</span>
    </nav>

    <div class="bg-white rounded-2xl sm:rounded-3xl md:rounded-[2.5rem] border border-slate-100 shadow-card overflow-hidden p-4 sm:p-8 md:p-10 lg:p-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-10 lg:gap-14">
            <!-- Product Image / Showcase Container -->
            <div class="bg-gradient-to-b from-slate-50 to-herbal-50/20 rounded-2xl sm:rounded-3xl h-64 sm:h-80 md:h-[380px] lg:h-[420px] flex items-center justify-center relative overflow-hidden border border-slate-100/80 shadow-inner group">
                @if($product->image)
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                    <div class="text-slate-300 flex flex-col items-center p-6 text-center">
                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl sm:rounded-3xl bg-white shadow-sm flex items-center justify-center mb-3 sm:mb-4 text-herbal-400">
                            <svg class="w-10 h-10 sm:w-12 sm:h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        </div>
                        <span class="text-xs sm:text-sm font-bold text-slate-500">Agency Herbal</span>
                        <span class="text-[10px] sm:text-xs text-slate-400 mt-1">Gambar Produk Herbal Alami</span>
                    </div>
                @endif

                <span class="absolute top-3 sm:top-4 left-3 sm:left-4 bg-white/90 backdrop-blur-md text-herbal-800 text-[10px] sm:text-xs font-extrabold px-3 sm:px-4 py-1 sm:py-1.5 rounded-full border border-herbal-100 shadow-sm">
                    {{ $product->category->name ?? 'Herbal Alami' }}
                </span>
            </div>

            <!-- Product Details Information -->
            <div class="flex flex-col justify-between">
                <div>
                    <div class="mb-4">
                        <span class="inline-block bg-herbal-50 text-herbal-800 border border-herbal-200/60 text-[11px] sm:text-xs font-extrabold px-3 py-1 rounded-full mb-2.5 sm:mb-3">
                            {{ $product->category->name ?? 'Herbal' }}
                        </span>
                        <h1 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-snug sm:leading-tight mb-2">
                            {{ $product->name }}
                        </h1>
                        @if($product->sku)
                            <span class="text-xs text-slate-400 font-mono block mb-2">SKU: {{ $product->sku }}</span>
                        @endif
                    </div>

                    <!-- Price & Stock Status Card -->
                    <div class="p-4 sm:p-6 bg-slate-50/80 rounded-2xl border border-slate-100 mb-5 sm:mb-6 flex flex-wrap items-center justify-between gap-3 sm:gap-4">
                        <div>
                            <span class="text-[10px] sm:text-xs font-bold text-slate-400 block uppercase tracking-wider">Harga Resmi</span>
                            <span class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-herbal-800">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            @if($product->stock > 0)
                                <span class="inline-flex items-center px-3 sm:px-4 py-1 sm:py-1.5 rounded-full text-xs font-extrabold bg-emerald-100/80 text-emerald-800 border border-emerald-200">
                                    <span class="w-2 h-2 mr-1.5 sm:mr-2 bg-emerald-500 rounded-full animate-pulse"></span>
                                    Stok Tersedia ({{ $product->stock }})
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 sm:px-4 py-1 sm:py-1.5 rounded-full text-xs font-extrabold bg-red-100/80 text-red-800 border border-red-200">
                                    Stok Habis
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-6 sm:mb-8">
                        <h2 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider mb-2">Deskripsi Produk</h2>
                        <div class="text-slate-600 text-xs sm:text-sm leading-relaxed whitespace-pre-line bg-slate-50/50 sm:bg-white rounded-2xl p-3.5 sm:p-4 border border-slate-100/80 shadow-sm">
                            {{ $product->description ?? 'Produk herbal alami berkualitas tinggi untuk mendukung gaya hidup sehat Anda dan keluarga.' }}
                        </div>
                    </div>
                </div>

                <!-- Add to Cart Form -->
                <div>
                    @if($product->stock > 0)
                        <form action="{{ route('customer.cart.add') }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div class="w-full sm:w-36 flex flex-col">
                                <label for="quantity" class="sr-only">Jumlah</label>
                                <div class="relative flex items-center bg-slate-50 border border-slate-200 rounded-2xl p-1 min-h-[48px]">
                                    <button type="button" onclick="decrementQty()" class="w-10 sm:w-11 h-10 sm:h-11 rounded-xl bg-white text-slate-700 font-bold hover:bg-slate-100 flex items-center justify-center shadow-sm text-lg transition min-w-[40px] min-h-[40px]">-</button>
                                    <input type="number" 
                                           id="quantity" 
                                           name="quantity" 
                                           min="1" 
                                           max="{{ $product->stock }}" 
                                           value="1" 
                                           class="w-full py-2 bg-transparent text-center font-extrabold text-slate-800 text-base focus:outline-none border-none">
                                    <button type="button" onclick="incrementQty({{ $product->stock }})" class="w-10 sm:w-11 h-10 sm:h-11 rounded-xl bg-white text-slate-700 font-bold hover:bg-slate-100 flex items-center justify-center shadow-sm text-lg transition min-w-[40px] min-h-[40px]">+</button>
                                </div>
                            </div>

                            <button type="submit" class="flex-1 py-3.5 sm:py-4 px-6 sm:px-8 bg-herbal-700 hover:bg-herbal-800 text-white font-extrabold rounded-2xl shadow-lg hover:shadow-xl transition-all duration-200 flex items-center justify-center text-sm sm:text-base transform hover:-translate-y-0.5 min-h-[48px]">
                                <svg class="w-5 h-5 mr-2 sm:mr-2.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                                <span>+ Tambah ke Keranjang</span>
                            </button>
                        </form>
                    @else
                        <button disabled class="w-full py-3.5 sm:py-4 px-6 sm:px-8 bg-slate-200 text-slate-500 font-bold rounded-2xl cursor-not-allowed text-center text-sm sm:text-base min-h-[48px]">
                            Stok Produk Habis
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function decrementQty() {
        const input = document.getElementById('quantity');
        let val = parseInt(input.value) || 1;
        if (val > 1) {
            input.value = val - 1;
        }
    }
    function incrementQty(maxStock) {
        const input = document.getElementById('quantity');
        let val = parseInt(input.value) || 1;
        if (val < maxStock) {
            input.value = val + 1;
        }
    }
</script>
@endsection
