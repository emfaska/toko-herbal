@extends('customer.layouts.app')

@section('title', 'Beranda - ' . ($storeInfo['name'] ?? 'Agency Herbal'))

@section('content')
<!-- 1. Hero Section -->
<section class="relative overflow-hidden pt-4 sm:pt-6 pb-8 sm:pb-12 md:py-16">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-herbal-950 via-herbal-900 to-herbal-800 text-white rounded-3xl md:rounded-[2.5rem] p-5 sm:p-10 md:p-14 shadow-floating relative overflow-hidden">
            
            <!-- Ambient Background Glows -->
            <div class="absolute -top-24 -right-24 w-72 sm:w-96 h-72 sm:h-96 bg-herbal-500/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-72 sm:w-96 h-72 sm:h-96 bg-emerald-400/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 lg:gap-10 items-center">
                <!-- Left Text Content -->
                <div class="lg:col-span-7 text-center lg:text-left">
                    <div class="inline-flex items-center space-x-2 px-3 py-1 sm:px-3.5 sm:py-1.5 bg-herbal-700/60 border border-herbal-500/40 rounded-full text-herbal-200 text-[11px] sm:text-xs font-bold tracking-wide uppercase mb-4 sm:mb-5 backdrop-blur-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse flex-shrink-0"></span>
                        <span class="truncate">{{ $storeInfo['tagline'] ?? '100% Herbal Alami & Terpercaya' }}</span>
                    </div>

                    <h1 class="text-2xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight mb-4 sm:mb-5 leading-[1.2] sm:leading-[1.15]">
                        Solusi Kesehatan Herbal Keluarga Indonesia
                    </h1>

                    <p class="text-herbal-100/90 text-xs sm:text-base md:text-lg mb-6 sm:mb-8 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                        Pesan Produk Herbal dengan Mudah di <strong>{{ $storeInfo['name'] ?? 'Agency Herbal' }}</strong>. Temukan koleksi lengkap ramuan herbal alami, jamu tradisional pilihan, dan suplemen tanpa bahan kimia sintetis.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-3.5 justify-center lg:justify-start">
                        <a href="{{ route('customer.products.index') }}" 
                           class="w-full sm:w-auto px-6 sm:px-7 py-3.5 bg-white hover:bg-herbal-50 text-herbal-900 font-extrabold text-sm sm:text-base rounded-2xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5 inline-flex items-center justify-center group min-h-[48px]">
                            <span>Lihat Produk</span>
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 ml-2 text-herbal-700 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                        <a href="{{ $storeInfo['whatsapp_url'] ?? ('https://wa.me/6287861183548?text=' . rawurlencode('Halo ' . ($storeInfo['name'] ?? 'Agency Herbal') . ', saya ingin bertanya mengenai produk yang tersedia.')) }}" 
                           target="_blank" rel="noopener noreferrer"
                           class="w-full sm:w-auto px-6 sm:px-7 py-3.5 bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-sm sm:text-base rounded-2xl shadow-lg hover:shadow-emerald-600/30 transition-all duration-200 transform hover:-translate-y-0.5 inline-flex items-center justify-center space-x-2 min-h-[48px]">
                            <svg class="w-5 h-5 fill-current flex-shrink-0" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.592 2.654-.696c.97.53 1.772.784 2.806.785 3.184 0 5.77-2.587 5.771-5.766 0-3.18-2.587-5.768-5.771-5.768zm7.551 5.766c-.001 4.167-3.39 7.556-7.551 7.556-1.312 0-2.535-.339-3.606-.935l-4.425 1.16 1.181-4.312c-.689-1.121-1.055-2.42-1.055-3.769 0-4.167 3.39-7.556 7.551-7.556 4.162.001 7.551 3.39 7.551 7.556zm-1.8 0c0-3.17-2.579-5.748-5.751-5.748-3.172 0-5.751 2.578-5.751 5.748 0 1.139.332 2.203.906 3.097l-.601 2.193 2.245-.589c.86.483 1.849.747 2.901.747 3.172 0 5.751-2.578 5.751-5.748z"/>
                            </svg>
                            <span>Chat WhatsApp</span>
                        </a>
                    </div>
                </div>

                <!-- Right Feature Box Illustration -->
                <div class="lg:col-span-5">
                    <div class="relative mx-auto max-w-sm lg:max-w-none">
                        <div class="bg-gradient-to-tr from-herbal-800/90 to-herbal-700/60 rounded-2xl sm:rounded-3xl p-5 sm:p-8 border border-herbal-600/40 shadow-2xl flex flex-col justify-between backdrop-blur-md">
                            <div class="flex justify-between items-start mb-4 sm:mb-6">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-herbal-500/30 border border-herbal-400/30 flex items-center justify-center text-emerald-300 flex-shrink-0">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                    </svg>
                                </div>
                                <span class="px-2.5 sm:px-3 py-1 bg-emerald-400/20 text-emerald-300 rounded-full text-[11px] sm:text-xs font-extrabold border border-emerald-400/30">{{ $storeInfo['name'] ?? 'Agency Herbal' }}</span>
                            </div>

                            <div class="space-y-2 mb-4 sm:mb-6">
                                <h3 class="text-base sm:text-xl font-bold text-white leading-snug">Kesehatan Alami dari Alam Nusantara</h3>
                                <p class="text-herbal-200/80 text-xs sm:text-sm leading-relaxed">
                                    Diformulasikan secara higienis untuk menyajikan kebaikan rempah alami dan jamu tradisional pilihan.
                                </p>
                            </div>

                            <!-- Dynamic Store Status Preview on Hero -->
                            <div class="bg-herbal-900/60 p-3 sm:p-3.5 rounded-xl sm:rounded-2xl border border-herbal-700/60 flex items-center justify-between mb-3 sm:mb-4">
                                <div class="flex items-center space-x-2 sm:space-x-2.5 min-w-0 pr-2">
                                    <span class="w-2.5 h-2.5 rounded-full flex-shrink-0 {{ $isOpen ? 'bg-emerald-400 animate-ping' : 'bg-red-400' }}"></span>
                                    <div class="min-w-0">
                                        <span class="text-xs font-bold {{ $isOpen ? 'text-emerald-300' : 'text-rose-300' }} block truncate">
                                            {{ $isOpen ? '🟢 Toko Buka Sekarang' : '🔴 Toko Tutup Sekarang' }}
                                        </span>
                                        <span class="text-[10px] sm:text-[11px] text-herbal-200/70 block truncate">
                                            {{ $storeStatus['status_label'] ?? 'Jadwal Toko Aktif' }}
                                        </span>
                                    </div>
                                </div>
                                <a href="#jam-operasional" class="text-[11px] font-bold text-emerald-300 hover:text-white underline flex-shrink-0">
                                    Cek Jadwal
                                </a>
                            </div>

                            <div class="grid grid-cols-2 gap-2 sm:gap-3 pt-2.5 sm:pt-3 border-t border-herbal-700/60 text-xs">
                                <div class="bg-herbal-900/40 p-2 sm:p-2.5 rounded-xl border border-herbal-700/50">
                                    <span class="block text-herbal-300 font-extrabold text-[11px] sm:text-xs">100% Organik</span>
                                    <span class="text-herbal-100/70 text-[9px] sm:text-[10px]">Bebas Pengawet</span>
                                </div>
                                <div class="bg-herbal-900/40 p-2 sm:p-2.5 rounded-xl border border-herbal-700/50 min-w-0">
                                    <span class="block text-emerald-300 font-extrabold text-[11px] sm:text-xs truncate">WhatsApp Toko</span>
                                    <span class="text-herbal-100/70 text-[9px] sm:text-[10px] truncate block">{{ $storeInfo['whatsapp_formatted'] ?? ($storeInfo['whatsapp'] ?? '0878-6118-3548') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Layanan Kami Section -->
<section class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-8">
    <div class="text-center max-w-2xl mx-auto mb-6 sm:mb-10">
        <div class="inline-flex items-center space-x-2 px-3 py-1 bg-herbal-100/80 rounded-full text-herbal-800 text-[11px] sm:text-xs font-extrabold uppercase mb-2">
            <span>Kemudahan Transaksi</span>
        </div>
        <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Layanan Kami</h2>
        <p class="text-slate-600 text-xs sm:text-sm mt-1 leading-relaxed">
            {{ $storeInfo['name'] ?? 'Agency Herbal' }} menyediakan berbagai pilihan metode belanja yang fleksibel dan nyaman untuk kebutuhan kesehatan Anda.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
        <!-- Layanan 1: Belanja di Toko -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-7 border border-slate-100 shadow-card hover:shadow-xl hover:border-herbal-200 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl mb-4 sm:mb-5 group-hover:scale-110 transition-transform duration-300 shadow-sm border border-emerald-100">
                    🛍️
                </div>
                <h3 class="text-lg sm:text-xl font-bold text-slate-900 mb-2 group-hover:text-herbal-700 transition-colors">
                    Belanja di Toko
                </h3>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    Pelanggan dapat datang langsung ke {{ $storeInfo['name'] ?? 'Agency Herbal' }} dan memilih produk herbal yang Anda butuhkan secara leluasa.
                </p>
            </div>
            <div class="mt-5 sm:mt-6 pt-3.5 sm:pt-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-[11px] sm:text-xs font-semibold text-herbal-700 bg-herbal-50 px-2.5 py-1 rounded-lg">Kunjungan Langsung</span>
                <a href="#lokasi-toko" class="text-xs font-bold text-slate-500 hover:text-herbal-700 inline-flex items-center min-h-[36px]">
                    <span>Lihat Lokasi</span>
                    <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>

        <!-- Layanan 2: Pesan & Ambil di Toko -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-7 border border-slate-100 shadow-card hover:shadow-xl hover:border-herbal-200 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl mb-4 sm:mb-5 group-hover:scale-110 transition-transform duration-300 shadow-sm border border-amber-100">
                    📦
                </div>
                <h3 class="text-lg sm:text-xl font-bold text-slate-900 mb-2 group-hover:text-herbal-700 transition-colors">
                    Pesan & Ambil di Toko
                </h3>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    Pelanggan dapat melakukan pemesanan melalui website kemudian mengambil pesanannya langsung di toko tanpa perlu antre.
                </p>
            </div>
            <div class="mt-5 sm:mt-6 pt-3.5 sm:pt-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-[11px] sm:text-xs font-semibold text-amber-800 bg-amber-50 px-2.5 py-1 rounded-lg">Praktis & Bebas Antre</span>
                <a href="{{ route('customer.products.index') }}" class="text-xs font-bold text-slate-500 hover:text-herbal-700 inline-flex items-center min-h-[36px]">
                    <span>Pilih Produk</span>
                    <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>

        <!-- Layanan 3: Pesan Antar -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-7 border border-slate-100 shadow-card hover:shadow-xl hover:border-herbal-200 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl mb-4 sm:mb-5 group-hover:scale-110 transition-transform duration-300 shadow-sm border border-blue-100">
                    🚚
                </div>
                <h3 class="text-lg sm:text-xl font-bold text-slate-900 mb-2 group-hover:text-herbal-700 transition-colors">
                    Pesan Antar
                </h3>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    Pelanggan dapat melakukan pemesanan produk secara online dan nikmati layanan pengantaran pesanan sampai ke alamat Anda.
                </p>
            </div>
            <div class="mt-5 sm:mt-6 pt-3.5 sm:pt-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-[11px] sm:text-xs font-semibold text-blue-800 bg-blue-50 px-2.5 py-1 rounded-lg">Antar ke Lokasi</span>
                <a href="{{ route('customer.products.index') }}" class="text-xs font-bold text-slate-500 hover:text-herbal-700 inline-flex items-center min-h-[36px]">
                    <span>Pesan Sekarang</span>
                    <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 3. Kategori di Beranda (Diletakkan SEBELUM Produk Terbaru) -->
@if(isset($categories) && $categories->count() > 0)
<section class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-8">
    <div class="flex items-center justify-between mb-6 sm:mb-8">
        <div>
            <div class="inline-flex items-center space-x-2 px-3 py-1 bg-herbal-100/80 rounded-full text-herbal-800 text-[11px] sm:text-xs font-extrabold uppercase mb-2">
                <span>Kategori Produk</span>
            </div>
            <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kategori Pilihan</h2>
            <p class="text-slate-600 text-xs sm:text-sm mt-1">Pilih jenis produk kesehatan alami sesuai kebutuhan Anda</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
        @foreach($categories as $category)
            <a href="{{ route('customer.products.index', ['category_id' => $category->id]) }}" 
               class="group p-5 sm:p-6 bg-white rounded-2xl sm:rounded-3xl border border-slate-100 shadow-card hover:shadow-xl hover:border-herbal-200 transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between">
                <div>
                    <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-herbal-50 text-herbal-700 group-hover:bg-herbal-600 group-hover:text-white transition-colors duration-300 flex items-center justify-center mb-3 sm:mb-4 shadow-sm flex-shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-base sm:text-lg group-hover:text-herbal-700 transition-colors">
                        {{ $category->name }}
                    </h3>
                    <p class="text-xs text-slate-500 mt-1 sm:mt-1.5 leading-relaxed line-clamp-2">
                        {{ $category->description ?? 'Produk herbal berkualitas tinggi untuk kesehatan alami.' }}
                    </p>
                </div>
                <div class="mt-4 sm:mt-6 pt-3 sm:pt-4 border-t border-slate-50 flex items-center text-xs font-bold text-herbal-700 group-hover:text-herbal-800">
                    <span>Lihat Produk</span>
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif

<!-- 4. Produk Terbaru Section (1 Baris di Layar Desktop) -->
<section class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-6 sm:mb-8 gap-3 sm:gap-4">
        <div>
            <div class="inline-flex items-center space-x-2 px-3 py-1 bg-herbal-100/80 rounded-full text-herbal-800 text-[11px] sm:text-xs font-extrabold uppercase mb-2">
                <span>Pilihan Terbaru</span>
            </div>
            <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Produk Terbaru</h2>
            <p class="text-slate-600 text-xs sm:text-sm mt-1">Koleksi herbal segar dan pilihan terbaik siap dipesan</p>
        </div>
        <a href="{{ route('customer.products.index') }}" 
           class="inline-flex items-center text-xs sm:text-sm font-bold text-herbal-700 hover:text-herbal-800 group px-3.5 sm:px-4 py-2 bg-herbal-50 hover:bg-herbal-100 rounded-xl transition-colors border border-herbal-200/60 self-start sm:self-auto min-h-[40px]">
            <span>Lihat Semua Produk</span>
            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 ml-1.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
            </svg>
        </a>
    </div>

    <!-- 1 Baris Grid pada Desktop (4 Kolom), 2 Kolom Tablet, 1-2 Kolom Mobile -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        @forelse($featuredProducts as $product)
            <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-100 shadow-card hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden group">
                <!-- Image Showcase Frame -->
                <div class="h-44 sm:h-48 bg-gradient-to-b from-slate-50 to-herbal-50/30 relative flex items-center justify-center overflow-hidden">
                    @if($product->image)
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="text-slate-300 flex flex-col items-center group-hover:scale-105 transition-transform duration-300">
                            <svg class="w-12 h-12 sm:w-14 sm:h-14 text-herbal-200 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $storeInfo['name'] ?? 'Agency Herbal' }}</span>
                        </div>
                    @endif
                    <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-md text-herbal-800 text-[10px] font-extrabold px-2.5 py-1 rounded-full border border-herbal-100 shadow-sm">
                        {{ $product->category->name ?? 'Herbal Alami' }}
                    </span>
                    @if($product->stock > 0)
                        <span class="absolute top-3 right-3 bg-emerald-600/90 backdrop-blur-md text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-sm">
                            Stok: {{ $product->stock }}
                        </span>
                    @else
                        <span class="absolute top-3 right-3 bg-rose-600/90 backdrop-blur-md text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-sm">
                            Habis
                        </span>
                    @endif
                </div>

                <!-- Card Content -->
                <div class="p-4 sm:p-5 flex flex-col flex-grow">
                    <h3 class="font-extrabold text-slate-900 text-sm sm:text-base mb-2 line-clamp-2 leading-snug group-hover:text-herbal-700 transition-colors">
                        <a href="{{ route('customer.products.show', $product->slug) }}">
                            {{ $product->name }}
                        </a>
                    </h3>

                    <div class="mt-auto pt-3.5 sm:pt-4 flex items-center justify-between border-t border-slate-100 gap-2">
                        <div class="min-w-0">
                            <span class="text-[9px] sm:text-[10px] uppercase font-bold text-slate-400 block tracking-wider">Harga</span>
                            <span class="font-extrabold text-herbal-800 text-base sm:text-lg truncate block">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex items-center space-x-1.5 flex-shrink-0">
                            <a href="{{ route('customer.products.show', $product->slug) }}" 
                               class="p-2 text-slate-500 hover:text-herbal-700 bg-slate-50 hover:bg-herbal-50 rounded-xl transition-colors border border-slate-200/50 min-h-[36px] min-w-[36px] flex items-center justify-center" 
                               title="Lihat Detail Produk">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </a>
                            @if($product->stock > 0)
                                <form action="{{ route('customer.cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="px-3 py-2 bg-herbal-700 hover:bg-herbal-800 text-white rounded-xl text-xs font-bold transition-all shadow-md hover:shadow-lg flex items-center min-h-[36px]">
                                        + Cart
                                    </button>
                                </form>
                            @else
                                <span class="px-2.5 py-1.5 bg-slate-100 text-slate-400 rounded-xl text-[11px] font-bold border border-slate-200">
                                    Habis
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center bg-white rounded-3xl border border-slate-100">
                <p class="text-slate-500 font-medium text-sm">Belum ada produk yang ditampilkan.</p>
            </div>
        @endforelse
    </div>

    <!-- View All Products Link -->
    <div class="mt-6 sm:mt-8 text-center">
        <a href="{{ route('customer.products.index') }}" 
           class="inline-flex items-center px-6 sm:px-8 py-3.5 rounded-2xl bg-herbal-700 hover:bg-herbal-800 text-white font-extrabold text-xs sm:text-sm shadow-md hover:shadow-lg transition-all duration-200 group min-h-[48px]">
            <span>Lihat Semua Produk {{ $storeInfo['name'] ?? 'Agency Herbal' }}</span>
            <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
            </svg>
        </a>
    </div>
</section>

<!-- 5. Keunggulan Kami Section -->
<section class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-100 shadow-card flex items-center space-x-3.5 sm:space-x-4">
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-herbal-50 text-herbal-700 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </div>
            <div class="min-w-0">
                <h4 class="font-bold text-slate-900 text-xs sm:text-sm truncate">Produk 100% Herbal</h4>
                <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">Bahan alami pilihan tanpa zat berbahaya</p>
            </div>
        </div>

        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-100 shadow-card flex items-center space-x-3.5 sm:space-x-4">
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-herbal-50 text-herbal-700 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <div class="min-w-0">
                <h4 class="font-bold text-slate-900 text-xs sm:text-sm truncate">Proses Pemesanan Cepat</h4>
                <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">Pesan praktis dari smartphone Anda</p>
            </div>
        </div>

        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-100 shadow-card flex items-center space-x-3.5 sm:space-x-4">
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-herbal-50 text-herbal-700 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="min-w-0">
                <h4 class="font-bold text-slate-900 text-xs sm:text-sm truncate">Lacak Status Realtime</h4>
                <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">Pantau pesanan Anda dengan nomor pesanan</p>
            </div>
        </div>
    </div>
</section>

<!-- 6. Lokasi Agency Herbal & Jam Operasional Section -->
<section class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-stretch">
        
        <!-- Lokasi Toko Card with Direct Interactive Visual Map (7 cols) -->
        <div id="lokasi-toko" class="lg:col-span-7 bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-8 border border-slate-100 shadow-card flex flex-col justify-between">
            <div>
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-herbal-50 text-herbal-700 flex items-center justify-center flex-shrink-0 border border-herbal-100 shadow-sm">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="inline-flex items-center space-x-1.5 px-2.5 py-0.5 bg-herbal-100 text-herbal-800 text-[10px] sm:text-[11px] font-extrabold uppercase rounded-md mb-1">
                            <span>Kunjungi Toko Kami</span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Lokasi {{ $storeInfo['name'] ?? 'Agency Herbal' }}</h2>
                    </div>
                </div>

                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-4 sm:mb-5">
                    Kunjungi gerai fisik <strong>{{ $storeInfo['name'] ?? 'Agency Herbal' }}</strong> ({{ $storeInfo['address'] ?? 'Alamat Toko' }}) untuk berkonsultasi langsung dan memilih berbagai varian ramuan herbal alami pilihan keluarga.
                </p>

                <!-- Visual Peta Lokasi Toko Langsung -->
                <div class="relative w-full rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm bg-slate-100 mb-4 sm:mb-5">
                    <!-- Google Maps Embed Iframe -->
                    <iframe 
                        title="Peta Lokasi {{ $storeInfo['name'] ?? 'Agency Herbal' }}" 
                        class="w-full h-56 sm:h-64 md:h-72 border-0" 
                        src="https://maps.google.com/maps?q={{ urlencode(($storeInfo['name'] ?? 'Agency Herbal') . ' ' . ($storeInfo['address'] ?? '')) }}&t=&z=15&ie=UTF8&iwloc=&output=embed" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>

                    <!-- Location Marker Overlay Card -->
                    <div class="absolute bottom-2.5 left-2.5 right-2.5 sm:right-auto bg-slate-900/90 backdrop-blur-md text-white px-3.5 py-2 rounded-xl border border-slate-700/80 flex items-center space-x-2.5 shadow-lg">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping flex-shrink-0"></span>
                        <div class="text-xs min-w-0">
                            <span class="font-extrabold text-white block truncate">{{ $storeInfo['name'] ?? 'Agency Herbal' }}</span>
                            <span class="text-[10px] text-herbal-200 block truncate">Buka di peta untuk navigasi rute tercepat</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Primary Google Maps CTA Button -->
            <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row gap-3">
                <a href="{{ $storeInfo['maps_url'] ?? 'https://maps.app.goo.gl/53hH7WJtpQim59wA7' }}" 
                   target="_blank" rel="noopener noreferrer"
                   class="w-full sm:flex-1 px-5 sm:px-6 py-3.5 bg-herbal-700 hover:bg-herbal-800 text-white font-extrabold text-xs sm:text-sm rounded-2xl shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center space-x-2 min-h-[48px]">
                    <svg class="w-5 h-5 text-emerald-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span>📍 Buka di Google Maps</span>
                </a>
            </div>
        </div>

        <!-- Jam Operasional Card (5 cols) -->
        <div id="jam-operasional" class="lg:col-span-5 bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-8 border border-slate-100 shadow-card flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-herbal-50 text-herbal-700 flex items-center justify-center flex-shrink-0 border border-herbal-100 shadow-sm">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Jam Operasional</h2>
                            <p class="text-[11px] sm:text-xs text-slate-500">Waktu Indonesia Barat (WIB)</p>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Real-time Status Badge (Supporting Auto & Manual Admin Override) -->
                <div class="mb-4 sm:mb-5 p-3 sm:p-3.5 rounded-xl sm:rounded-2xl {{ $isOpen ? 'bg-emerald-50 border border-emerald-200' : 'bg-rose-50 border border-rose-200' }} flex items-center justify-between gap-2">
                    <div class="flex items-center space-x-2 sm:space-x-2.5 min-w-0">
                        <span class="w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full flex-shrink-0 {{ $isOpen ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500' }}"></span>
                        <div class="min-w-0">
                            <span class="text-xs sm:text-sm font-extrabold {{ $isOpen ? 'text-emerald-800' : 'text-rose-800' }} block truncate">
                                {{ $isOpen ? '🟢 Buka sekarang' : '🔴 Tutup sekarang' }}
                            </span>
                            @if(isset($storeStatus['mode']) && $storeStatus['mode'] !== 'auto')
                                <span class="text-[9px] sm:text-[10px] font-semibold {{ $isOpen ? 'text-emerald-600' : 'text-rose-600' }}">
                                    (Status Diatur Admin)
                                </span>
                            @endif
                        </div>
                    </div>
                    <span class="text-[10px] sm:text-[11px] font-semibold {{ $isOpen ? 'text-emerald-700' : 'text-rose-700' }} flex-shrink-0">
                        {{ $isOpen ? 'Buka' : 'Tutup' }}
                    </span>
                </div>

                <!-- Schedule Table List -->
                <div class="space-y-1.5">
                    @foreach($operationalHours as $item)
                        <div class="flex items-center justify-between px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-xl text-xs sm:text-sm {{ $item['is_today'] ? 'bg-herbal-50 font-bold border border-herbal-200/80 text-herbal-900' : 'text-slate-700 hover:bg-slate-50' }}">
                            <div class="flex items-center space-x-2">
                                <span>{{ $item['day'] }}</span>
                                @if($item['is_today'])
                                    <span class="px-1.5 sm:px-2 py-0.5 bg-herbal-600 text-white rounded text-[9px] sm:text-[10px] font-extrabold uppercase">Hari Ini</span>
                                @endif
                            </div>
                            <span class="{{ $item['is_open_day'] ? ($item['is_today'] ? 'text-herbal-800 font-extrabold' : 'text-slate-700') : 'text-rose-600 font-bold' }}">
                                {{ $item['hours'] ?? $item['hours_display'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 text-center">
                <span class="text-[10px] sm:text-[11px] text-slate-500">
                    *Pemesanan online melalui website tetap dapat dilakukan 24 jam setiap hari.
                </span>
            </div>
        </div>

    </div>
</section>

<!-- 7. Hubungi Kami / WhatsApp Banner Section -->
<section class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-8">
    <div class="bg-gradient-to-r from-emerald-800 via-herbal-800 to-herbal-900 rounded-2xl sm:rounded-3xl p-6 sm:p-10 md:p-12 text-white shadow-floating relative overflow-hidden">
        <div class="absolute -top-16 -right-16 w-80 h-80 bg-emerald-400/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-6 sm:gap-8">
            <div class="text-center lg:text-left space-y-2.5 sm:space-y-3">
                <div class="inline-flex items-center space-x-2 px-3 py-1 bg-emerald-700/60 rounded-full text-emerald-200 text-[11px] sm:text-xs font-bold uppercase backdrop-blur-sm border border-emerald-500/40">
                    <span>Layanan Konsultasi & Pemesanan Cepat</span>
                </div>
                <h3 class="text-xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight">
                    Ada Pertanyaan Mengenai Produk?
                </h3>
                <p class="text-herbal-100 text-xs sm:text-base max-w-xl">
                    Hubungi WhatsApp resmi <strong>{{ $storeInfo['name'] ?? 'Agency Herbal' }}</strong> di <span class="font-bold text-white underline decoration-emerald-400">{{ $storeInfo['whatsapp_formatted'] ?? ($storeInfo['whatsapp'] ?? '0878-6118-3548') }}</span>. Kami siap membantu Anda memilih ramuan herbal yang tepat.
                </p>
                <div class="text-[11px] sm:text-xs text-emerald-200/90 font-medium">
                    WhatsApp: {{ $storeInfo['whatsapp_formatted'] ?? ($storeInfo['whatsapp'] ?? '0878-6118-3548') }} &bull; Respon Cepat di Jam Operasional
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-3 sm:gap-4 w-full sm:w-auto flex-shrink-0">
                <a href="{{ $storeInfo['whatsapp_url'] ?? ('https://wa.me/6287861183548?text=' . rawurlencode('Halo ' . ($storeInfo['name'] ?? 'Agency Herbal') . ', saya ingin bertanya mengenai produk yang tersedia.')) }}" 
                   target="_blank" rel="noopener noreferrer"
                   class="w-full sm:w-auto px-6 sm:px-8 py-3.5 sm:py-4 bg-white hover:bg-emerald-50 text-emerald-950 font-extrabold text-sm sm:text-base rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-200 transform hover:-translate-y-0.5 flex items-center justify-center space-x-3 min-h-[48px]">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 fill-emerald-600 flex-shrink-0" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.592 2.654-.696c.97.53 1.772.784 2.806.785 3.184 0 5.77-2.587 5.771-5.766 0-3.18-2.587-5.768-5.771-5.768zm7.551 5.766c-.001 4.167-3.39 7.556-7.551 7.556-1.312 0-2.535-.339-3.606-.935l-4.425 1.16 1.181-4.312c-.689-1.121-1.055-2.42-1.055-3.769 0-4.167 3.39-7.556 7.551-7.556 4.162.001 7.551 3.39 7.551 7.556zm-1.8 0c0-3.17-2.579-5.748-5.751-5.748-3.172 0-5.751 2.578-5.751 5.748 0 1.139.332 2.203.906 3.097l-.601 2.193 2.245-.589c.86.483 1.849.747 2.901.747 3.172 0 5.751-2.578 5.751-5.748z"/>
                    </svg>
                    <span>Chat WhatsApp</span>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection