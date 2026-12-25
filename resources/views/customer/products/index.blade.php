@extends('customer.layouts.app')

@section('title', 'Katalog Produk Herbal - Agency Herbal')

@section('content')
<div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-10">
    <!-- Header & Search Filter Bar -->
    <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-8 border border-slate-100 shadow-card mb-6 sm:mb-10">
        <div class="max-w-3xl mb-5 sm:mb-6">
            <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Katalog Produk Herbal</h1>
            <p class="text-slate-500 text-xs sm:text-base mt-1.5 leading-relaxed">Pilih racikan dan suplemen kesehatan herbal alami dari Agency Herbal sesuai kebutuhan keluarga Anda.</p>
        </div>

        <form action="{{ route('customer.products.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 sm:gap-4">
            <!-- Search Input -->
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 sm:pl-4 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Cari nama produk herbal..." 
                       class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200/80 rounded-2xl text-base sm:text-sm font-medium focus:ring-2 focus:ring-herbal-500 focus:border-herbal-500 transition-all outline-none min-h-[46px]">
            </div>

            <!-- Category Filter Dropdown -->
            <div class="w-full md:w-64">
                <select name="category_id" class="w-full py-3 px-4 bg-slate-50 border border-slate-200/80 rounded-2xl text-base sm:text-sm font-medium focus:ring-2 focus:ring-herbal-500 focus:border-herbal-500 transition-all outline-none cursor-pointer min-h-[46px]">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-2 w-full md:w-auto">
                <button type="submit" class="flex-1 md:flex-initial px-6 sm:px-7 py-3 bg-herbal-700 hover:bg-herbal-800 text-white rounded-2xl text-sm font-bold shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center min-h-[46px]">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Cari
                </button>
                @if(request('search') || request('category_id'))
                    <a href="{{ route('customer.products.index') }}" class="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-2xl text-sm font-bold transition-all flex items-center justify-center min-h-[46px]">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Product Grid -->
    @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
            @foreach($products as $product)
                <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-100 shadow-card hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden group">
                    <!-- Image Showcase Frame -->
                    <div class="h-48 sm:h-52 bg-gradient-to-b from-slate-50 to-herbal-50/20 relative flex items-center justify-center overflow-hidden">
                        @if($product->image)
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="text-slate-300 flex flex-col items-center group-hover:scale-105 transition-transform duration-300">
                                <svg class="w-12 h-12 sm:w-14 sm:h-14 text-herbal-200 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Agency Herbal</span>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-md text-herbal-800 text-[10px] font-extrabold px-2.5 py-1 rounded-full border border-herbal-100 shadow-sm">
                            {{ $product->category->name ?? 'Herbal' }}
                        </span>
                    </div>

                    <!-- Content -->
                    <div class="p-4 sm:p-6 flex flex-col flex-grow">
                        <h2 class="font-extrabold text-slate-900 text-sm sm:text-base mb-2 line-clamp-2 leading-snug group-hover:text-herbal-700 transition-colors">
                            <a href="{{ route('customer.products.show', $product->slug) }}">
                                {{ $product->name }}
                            </a>
                        </h2>

                        <!-- Stock Status Indicator Badge -->
                        <div class="flex items-center justify-between text-xs text-slate-500 my-2.5 sm:my-3">
                            <span class="font-medium text-slate-400">Stok: {{ $product->stock }}</span>
                            @if($product->stock > 0)
                                <span class="inline-flex items-center text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200/60">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                                    Tersedia
                                </span>
                            @else
                                <span class="inline-flex items-center text-xs font-bold text-red-700 bg-red-50 px-2.5 py-0.5 rounded-full border border-red-200/60">
                                    Tidak tersedia
                                </span>
                            @endif
                        </div>

                        <div class="mt-auto pt-3.5 sm:pt-4 flex items-center justify-between border-t border-slate-100 gap-2">
                            <div class="min-w-0">
                                <span class="text-[9px] sm:text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Harga</span>
                                <span class="font-extrabold text-herbal-800 text-base sm:text-xl truncate block">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex items-center space-x-1.5 flex-shrink-0">
                                <a href="{{ route('customer.products.show', $product->slug) }}" 
                                   class="p-2 sm:p-2.5 text-slate-500 hover:text-herbal-700 bg-slate-50 hover:bg-herbal-50 rounded-xl transition-colors border border-slate-200/50 min-h-[38px] min-w-[38px] flex items-center justify-center" 
                                   title="Lihat Detail Produk">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>

                                @if($product->stock > 0)
                                    <form action="{{ route('customer.cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="px-3 sm:px-3.5 py-2 sm:py-2.5 bg-herbal-700 hover:bg-herbal-800 text-white rounded-xl text-xs font-bold transition-all shadow-md hover:shadow-lg min-h-[38px]">
                                            + Cart
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8 sm:mt-12">
            {{ $products->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-12 sm:py-16 bg-white rounded-2xl sm:rounded-3xl border border-slate-100 p-6 sm:p-8 shadow-card max-w-lg mx-auto">
            <div class="w-16 h-16 sm:w-20 sm:h-20 bg-herbal-50 text-herbal-600 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-5 shadow-sm">
                <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mb-2">Produk Tidak Ditemukan</h3>
            <p class="text-xs sm:text-sm text-slate-500 mb-5 sm:mb-6 leading-relaxed">Coba kata kunci lain atau reset filter pencarian Anda.</p>
            <a href="{{ route('customer.products.index') }}" class="px-6 sm:px-7 py-3 bg-herbal-700 hover:bg-herbal-800 text-white rounded-2xl text-xs sm:text-sm font-bold transition-all shadow-md inline-block min-h-[44px]">
                Lihat Semua Produk
            </a>
        </div>
    @endif
</div>
@endsection
