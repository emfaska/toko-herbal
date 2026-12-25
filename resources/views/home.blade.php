@extends('customer.layouts.app')

@section('title', 'Beranda - ' . ($storeInfo['name'] ?? 'Agency Herbal'))

@section('content')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,500;0,600;0,700;1,500&family=Lato:wght@400;700&family=Spline+Sans+Mono:wght@500&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap">
<style>
    .stitch-beranda {
        font-family: 'Lato', sans-serif;
        color: #191D18;
    }
    .stitch-display {
        font-family: 'Poppins', sans-serif;
    }
    .stitch-mono {
        font-family: 'Spline Sans Mono', monospace;
    }
    .stitch-beranda .material-symbols-outlined {
        font-family: 'Material Symbols Outlined';
        font-weight: normal;
        font-style: normal;
        line-height: 1;
        letter-spacing: normal;
        text-transform: none;
        display: inline-block;
        white-space: nowrap;
        word-wrap: normal;
        direction: ltr;
        -webkit-font-feature-settings: 'liga';
        font-feature-settings: 'liga';
        -webkit-font-smoothing: antialiased;
        vertical-align: middle;
        user-select: none;
    }
</style>

<div class="stitch-beranda bg-white">
    <!-- 1. Hero Section -->
    <section id="beranda" class="relative bg-white border-b border-[#DCE5D8] overflow-hidden">
        <!-- Seamless Left White Background Extension -->
        <img src="{{ asset('images/hero-herbal.jpg') }}" alt="" aria-hidden="true"
             class="hidden lg:block absolute inset-y-0 left-0 w-1/3 h-full object-cover object-left pointer-events-none">
        <!-- Full-Cover Background Image -->
        <img src="{{ asset('images/hero-herbal.jpg') }}"
             alt="Koleksi jamu tradisional, jahe, kunyit, serai, dan rempah herbal alami {{ $storeInfo['name'] ?? 'Agency Herbal' }}"
             class="absolute inset-y-0 right-0 w-full lg:w-4/5 h-full object-cover object-right lg:translate-x-8 pointer-events-none">
        <!-- Subtle Mobile Readability Overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-white/95 via-white/85 to-white/40 lg:hidden pointer-events-none"></div>

        <!-- Hero Content Container -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 lg:py-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-8">
                <!-- Left Content Column -->
                <div class="lg:col-span-7 flex flex-col gap-5 sm:gap-6">
                    <div class="flex items-center gap-2">
                        <span class="stitch-display italic font-medium text-lg sm:text-[22px] leading-[30px] text-[#2D6A36]">
                            {{ $storeInfo['tagline'] ?? 'Herbal Alami & Terpercaya' }}
                        </span>
                        <span class="material-symbols-outlined text-[24px] text-[#2D6A36]" aria-hidden="true">eco</span>
                    </div>

                    <h1 class="stitch-display font-bold text-[32px] leading-[38px] md:text-[52px] md:leading-[60px] tracking-[-0.25px] md:tracking-[-0.5px] text-[#115120] text-balance">
                        Solusi Kesehatan Herbal Keluarga Indonesia
                    </h1>

                    <p class="text-[16px] leading-[26px] text-[#444842] max-w-prose">
                        Pesan Produk Herbal dengan Mudah di {{ $storeInfo['name'] ?? 'Agency Herbal' }}. Temukan koleksi lengkap ramuan herbal alami, jamu tradisional pilihan, dan suplemen tanpa bahan kimia sintetis.
                    </p>

                    <!-- Primary & Secondary CTAs -->
                    <div class="flex flex-wrap items-center gap-3 sm:gap-4 pt-1">
                        <a href="{{ route('customer.products.index') }}"
                           class="inline-flex items-center justify-center gap-2 px-7 sm:px-8 py-3.5 sm:py-4 rounded-lg bg-[#115120] text-white font-bold text-sm tracking-[0.1px] transition-colors duration-150 ease-out hover:bg-[#2D6A36] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#115120]">
                            <span>Lihat Produk</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_circle_right</span>
                        </a>

                        <a href="{{ $storeInfo['whatsapp_url'] ?? ('https://wa.me/6287861183548?text=' . rawurlencode('Halo ' . ($storeInfo['name'] ?? 'Agency Herbal') . ', saya ingin bertanya mengenai produk yang tersedia.')) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2 px-7 sm:px-8 py-3.5 sm:py-4 rounded-lg bg-white text-[#191D18] border border-[#DCE5D8] font-bold text-sm tracking-[0.1px] transition-colors duration-150 ease-out hover:bg-[#EBF3E6] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#115120]">
                            <span class="material-symbols-outlined text-[18px] text-[#2D6A36]" aria-hidden="true">chat</span>
                            <span>Chat WhatsApp</span>
                        </a>
                    </div>
                </div>

                <!-- Right Spacer over Cover Photo -->
                <div class="lg:col-span-5 hidden lg:flex items-end justify-end self-stretch min-h-[360px]"></div>
            </div>
        </div>
    </section>

    <!-- 2. Layanan & Kategori Section (Merged 3x2 Compact Cards) -->
    <section id="layanan" class="bg-white border-b border-[#DCE5D8] py-10 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <h2 class="stitch-display font-bold text-[26px] leading-[32px] md:text-[36px] md:leading-[44px] md:tracking-[-0.25px] text-[#191D18]">
                    Layanan &amp; Kategori
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                <!-- Row 1: Layanan -->
                <a href="#lokasi-toko"
                   class="rounded-2xl bg-[#EBF3E6] px-6 py-6 flex flex-col items-center justify-center text-center gap-1 transition-colors duration-150 ease-out hover:bg-[#DCE5D8]">
                    <span class="material-symbols-outlined text-[36px] text-[#115120] mb-1" aria-hidden="true">storefront</span>
                    <h3 class="font-bold text-base leading-6 text-[#002107]">Belanja di Toko</h3>
                    <p class="text-sm leading-[22px] text-[#444842]">Pilih produk herbal langsung di gerai kami.</p>
                </a>

                <a href="{{ route('customer.products.index') }}"
                   class="rounded-2xl bg-[#EBF3E6] px-6 py-6 flex flex-col items-center justify-center text-center gap-1 transition-colors duration-150 ease-out hover:bg-[#DCE5D8]">
                    <span class="material-symbols-outlined text-[36px] text-[#115120] mb-1" aria-hidden="true">inventory_2</span>
                    <h3 class="font-bold text-base leading-6 text-[#002107]">Pesan &amp; Ambil di Toko</h3>
                    <p class="text-sm leading-[22px] text-[#444842]">Pesan online dan ambil tanpa perlu antre.</p>
                </a>

                <a href="{{ route('customer.products.index') }}"
                   class="rounded-2xl bg-[#EBF3E6] px-6 py-6 flex flex-col items-center justify-center text-center gap-1 transition-colors duration-150 ease-out hover:bg-[#DCE5D8]">
                    <span class="material-symbols-outlined text-[36px] text-[#115120] mb-1" aria-hidden="true">local_shipping</span>
                    <h3 class="font-bold text-base leading-6 text-[#002107]">Pesan Antar</h3>
                    <p class="text-sm leading-[22px] text-[#444842]">Pengantaran praktis langsung ke alamat Anda.</p>
                </a>

                <!-- Row 2: Kategori -->
                @if(isset($categories) && $categories->count() > 0)
                    @foreach($categories as $category)
                        @php
                            $catName = strtolower($category->name ?? '');
                            $catIcon = 'eco';
                            if (str_contains($catName, 'minum') || str_contains($catName, 'teh')) {
                                $catIcon = 'local_cafe';
                            } elseif (str_contains($catName, 'jamu')) {
                                $catIcon = 'local_florist';
                            } elseif (str_contains($catName, 'suplemen') || str_contains($catName, 'kapsul') || str_contains($catName, 'madu')) {
                                $catIcon = 'medication';
                            }
                        @endphp
                        <a href="{{ route('customer.products.index', ['category_id' => $category->id]) }}"
                           class="rounded-2xl bg-[#FBFDF5] border border-[#DCE5D8] px-6 py-6 flex flex-col items-center justify-center text-center gap-1 transition-colors duration-150 ease-out hover:bg-[#EBF3E6]">
                            <span class="material-symbols-outlined text-[36px] text-[#2D6A36] mb-1" aria-hidden="true">{{ $catIcon }}</span>
                            <h3 class="font-bold text-base leading-6 text-[#191D18]">{{ $category->name }}</h3>
                            <p class="text-sm leading-[22px] text-[#444842] line-clamp-2">{{ $category->description ?? 'Produk herbal berkualitas tinggi untuk kesehatan alami.' }}</p>
                        </a>
                    @endforeach
                @else
                    <a href="{{ route('customer.products.index') }}"
                       class="rounded-2xl bg-[#FBFDF5] border border-[#DCE5D8] px-6 py-6 flex flex-col items-center justify-center text-center gap-1 transition-colors duration-150 ease-out hover:bg-[#EBF3E6]">
                        <span class="material-symbols-outlined text-[36px] text-[#2D6A36] mb-1" aria-hidden="true">local_cafe</span>
                        <h3 class="font-bold text-base leading-6 text-[#191D18]">Minuman Herbal</h3>
                        <p class="text-sm leading-[22px] text-[#444842]">Minuman segar berkhasiat untuk kesegaran harian.</p>
                    </a>
                    <a href="{{ route('customer.products.index') }}"
                       class="rounded-2xl bg-[#FBFDF5] border border-[#DCE5D8] px-6 py-6 flex flex-col items-center justify-center text-center gap-1 transition-colors duration-150 ease-out hover:bg-[#EBF3E6]">
                        <span class="material-symbols-outlined text-[36px] text-[#2D6A36] mb-1" aria-hidden="true">local_florist</span>
                        <h3 class="font-bold text-base leading-6 text-[#191D18]">Jamu</h3>
                        <p class="text-sm leading-[22px] text-[#444842]">Ramuan tradisional higienis dari bahan alami.</p>
                    </a>
                    <a href="{{ route('customer.products.index') }}"
                       class="rounded-2xl bg-[#FBFDF5] border border-[#DCE5D8] px-6 py-6 flex flex-col items-center justify-center text-center gap-1 transition-colors duration-150 ease-out hover:bg-[#EBF3E6]">
                        <span class="material-symbols-outlined text-[36px] text-[#2D6A36] mb-1" aria-hidden="true">medication</span>
                        <h3 class="font-bold text-base leading-6 text-[#191D18]">Suplemen Herbal</h3>
                        <p class="text-sm leading-[22px] text-[#444842]">Dukung daya tahan tubuh keluarga Anda.</p>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <!-- 3. Produk Terbaru Section -->
    <section id="produk" class="bg-white py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
                <div class="flex flex-col gap-1">
                    <span class="text-xs font-bold leading-4 tracking-[0.2px] text-[#2D6A36] uppercase">Pilihan Terbaru</span>
                    <h2 class="stitch-display font-bold text-[26px] leading-[32px] md:text-[36px] md:leading-[44px] md:tracking-[-0.25px] text-[#191D18]">
                        Produk Terbaru
                    </h2>
                    <p class="text-sm leading-[22px] text-[#444842]">Koleksi herbal segar dan pilihan terbaik siap dipesan</p>
                </div>

                <a href="{{ route('customer.products.index') }}"
                   class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg bg-white border border-[#DCE5D8] text-[#115120] font-bold text-sm tracking-[0.1px] hover:bg-[#EBF3E6] transition-colors duration-150 ease-out">
                    <span>Lihat Semua Produk</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 items-stretch gap-6">
                @forelse($featuredProducts as $product)
                    <article class="h-full rounded-2xl bg-white border border-[#DCE5D8] overflow-hidden flex flex-col justify-between group">
                        <div>
                            <div class="relative bg-[#FBFDF5] h-48 flex items-center justify-center overflow-hidden">
                                @if($product->image)
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}"
                                         class="w-full h-full object-cover transition-transform duration-150 ease-out group-hover:scale-105">
                                @else
                                    <div class="text-[#757872] flex flex-col items-center">
                                        <span class="material-symbols-outlined text-[40px] text-[#2D6A36]/40 mb-1" aria-hidden="true">eco</span>
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#757872]">{{ $storeInfo['name'] ?? 'Agency Herbal' }}</span>
                                    </div>
                                @endif

                                @if($product->stock > 0)
                                    <span class="absolute top-2 right-2 px-2.5 py-1 rounded-full bg-white border border-[#DCE5D8] text-[#115120] font-bold text-xs leading-[14px] tabular-nums">
                                        Stok: {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="absolute top-2 right-2 px-2.5 py-1 rounded-full bg-[#FFEDEA] border border-[#BA1A1A]/20 text-[#BA1A1A] font-bold text-xs leading-[14px]">
                                        Habis
                                    </span>
                                @endif
                            </div>

                            <div class="p-4 flex flex-col gap-1">
                                <span class="text-xs font-bold leading-4 tracking-[0.2px] text-[#2D6A36]">
                                    {{ $product->category->name ?? 'Herbal Alami' }}
                                </span>
                                <h3 class="font-bold text-base leading-6 text-[#191D18] line-clamp-2">
                                    <a href="{{ route('customer.products.show', $product->slug) }}" class="hover:text-[#115120] transition-colors">
                                        {{ $product->name }}
                                    </a>
                                </h3>
                            </div>
                        </div>

                        <div class="p-4 pt-3 border-t border-[#DCE5D8] flex items-center justify-between gap-2">
                            <div class="flex flex-col min-w-0">
                                <span class="text-xs font-bold leading-[14px] text-[#444842]">Harga</span>
                                <span class="font-bold text-base leading-6 text-[#115120] tabular-nums truncate">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="flex items-center gap-1.5 flex-shrink-0">
                                <a href="{{ route('customer.products.show', $product->slug) }}"
                                   aria-label="Lihat detail {{ $product->name }}"
                                   class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[#EFF2EA] text-[#191D18] hover:bg-[#EBF3E6] hover:text-[#115120] transition-colors duration-150 ease-out">
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                                </a>

                                @if($product->stock > 0)
                                    <form action="{{ route('customer.cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 px-4 py-2 rounded-lg bg-[#115120] text-white font-bold text-sm tracking-[0.1px] hover:bg-[#2D6A36] transition-colors duration-150 ease-out">
                                            + Cart
                                        </button>
                                    </form>
                                @else
                                    <span class="inline-flex items-center px-3 py-2 rounded-lg bg-[#EFF2EA] text-[#757872] font-bold text-xs">
                                        Habis
                                    </span>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full py-12 text-center bg-[#FBFDF5] rounded-2xl border border-[#DCE5D8]">
                        <p class="text-[#444842] font-medium text-sm">Belum ada produk yang ditampilkan.</p>
                    </div>
                @endforelse
            </div>

            <div class="flex justify-center mt-8">
                <a href="{{ route('customer.products.index') }}"
                   class="inline-flex items-center gap-2 px-8 py-4 rounded-lg bg-[#115120] text-white font-bold text-sm tracking-[0.1px] hover:bg-[#2D6A36] transition-colors duration-150 ease-out">
                    <span>Lihat Semua Produk {{ $storeInfo['name'] ?? 'Agency Herbal' }}</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>

    <!-- 4. Lokasi & Jam Operasional Section -->
    <section id="lokasi" class="bg-[#FBFDF5] border-t border-[#DCE5D8] py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch gap-8">

                <!-- Lokasi Agency Herbal (7 cols) -->
                <article id="lokasi-toko" class="lg:col-span-7 rounded-2xl bg-white border border-[#DCE5D8] p-6 flex flex-col justify-between gap-6">
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-11 h-11 rounded-xl bg-[#EBF3E6] text-[#115120] flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">location_on</span>
                            </div>
                            <div>
                                <span class="text-xs font-bold leading-4 tracking-[0.2px] text-[#2D6A36] uppercase block">Kunjungi Toko Kami</span>
                                <h2 class="stitch-display font-semibold text-2xl leading-8 tracking-[-0.15px] text-[#191D18]">
                                    Lokasi {{ $storeInfo['name'] ?? 'Agency Herbal' }}
                                </h2>
                            </div>
                        </div>

                        <p class="text-sm leading-[22px] text-[#444842]">
                            Kunjungi gerai fisik {{ $storeInfo['name'] ?? 'Agency Herbal' }} ({{ $storeInfo['address'] ?? 'Alamat Toko' }}) untuk berkonsultasi langsung dan memilih berbagai varian ramuan herbal alami yang tepat.
                        </p>

                        <!-- Visual Map Frame with Embedded Google Maps -->
                        <div class="relative rounded-xl bg-[#EBF3E6] border border-[#DCE5D8] overflow-hidden min-h-[240px]">
                            <iframe
                                title="Peta Lokasi {{ $storeInfo['name'] ?? 'Agency Herbal' }}"
                                class="w-full h-60 sm:h-64 md:h-72 border-0"
                                src="https://maps.google.com/maps?q={{ urlencode(($storeInfo['name'] ?? 'Agency Herbal') . ' ' . ($storeInfo['address'] ?? '')) }}&t=&z=15&ie=UTF8&iwloc=&output=embed"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>

                            <div class="absolute bottom-3 left-3 right-3 sm:right-auto flex items-center gap-2 bg-[#002107]/95 text-white px-4 py-2 rounded-xl backdrop-blur-sm">
                                <span class="material-symbols-outlined text-[20px] text-white shrink-0" aria-hidden="true">pin_drop</span>
                                <div class="flex flex-col min-w-0">
                                    <span class="font-bold text-sm leading-5 truncate">{{ $storeInfo['name'] ?? 'Agency Herbal' }}</span>
                                    <span class="font-bold text-xs leading-[14px] text-[#EBF3E6] truncate">Buka di peta untuk navigasi rute tercepat</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="{{ $storeInfo['maps_url'] ?? 'https://maps.app.goo.gl/53hH7WJtpQim59wA7' }}"
                       target="_blank" rel="noopener noreferrer"
                       class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-lg bg-[#115120] text-white font-bold text-sm tracking-[0.1px] hover:bg-[#2D6A36] transition-colors duration-150 ease-out">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">map</span>
                        <span>Buka di Google Maps</span>
                    </a>
                </article>

                <!-- Jam Operasional (5 cols) -->
                <article id="jam-operasional" class="lg:col-span-5 rounded-2xl bg-white border border-[#DCE5D8] p-6 flex flex-col justify-between gap-6">
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-11 h-11 rounded-xl bg-[#EBF3E6] text-[#115120] flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">schedule</span>
                            </div>
                            <div>
                                <h2 class="stitch-display font-semibold text-2xl leading-8 tracking-[-0.15px] text-[#191D18]">Jam Operasional</h2>
                                <span class="text-xs font-bold leading-4 tracking-[0.2px] text-[#444842]">Waktu Indonesia Barat (WIB)</span>
                            </div>
                        </div>

                        <!-- Dynamic Real-time Status Badge -->
                        <div class="flex items-center justify-between px-4 py-2.5 rounded-xl {{ $isOpen ? 'bg-[#EBF3E6] text-[#002107]' : 'bg-[#FFEDEA] text-[#410002]' }}">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-2 h-2 rounded-full inline-block shrink-0 {{ $isOpen ? 'bg-[#115120]' : 'bg-[#BA1A1A]' }}"></span>
                                <div class="min-w-0">
                                    <span class="font-bold text-sm leading-5 block truncate">
                                        {{ $isOpen ? 'Buka sekarang' : 'Tutup sekarang' }}
                                    </span>
                                    @if(isset($storeStatus['mode']) && $storeStatus['mode'] !== 'auto')
                                        <span class="text-[11px] font-bold {{ $isOpen ? 'text-[#2D6A36]' : 'text-[#BA1A1A]' }}">
                                            (Status Diatur Admin)
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <span class="font-bold text-xs leading-4 tracking-[0.2px] shrink-0">
                                {{ $isOpen ? 'Buka' : 'Tutup' }}
                            </span>
                        </div>

                        <dl class="flex flex-col gap-1">
                            @foreach($operationalHours as $item)
                                <div class="flex items-center justify-between py-1.5 px-2.5 rounded-lg {{ $item['is_today'] ? 'bg-[#EBF3E6]' : '' }}">
                                    <dt class="flex items-center gap-2">
                                        @if($item['is_today'])
                                            <span class="font-bold text-sm leading-5 text-[#115120]">{{ $item['day'] }}</span>
                                            <span class="font-bold text-[11px] leading-[14px] tracking-[0.3px] px-1.5 py-0.5 rounded bg-[#115120] text-white uppercase">HARI INI</span>
                                        @else
                                            <span class="text-sm leading-[22px] text-[#444842]">{{ $item['day'] }}</span>
                                        @endif
                                    </dt>
                                    @if($item['is_open_day'])
                                        <dd class="stitch-mono font-medium text-[13px] leading-5 tabular-nums {{ $item['is_today'] ? 'text-[#115120]' : 'text-[#191D18]' }}">
                                            {{ $item['hours'] ?? $item['hours_display'] }}
                                        </dd>
                                    @else
                                        <dd class="font-bold text-xs leading-4 tracking-[0.2px] text-[#BA1A1A]">
                                            {{ $item['hours'] ?? $item['hours_display'] }}
                                        </dd>
                                    @endif
                                </div>
                            @endforeach
                        </dl>
                    </div>

                    <p class="text-xs font-bold leading-4 tracking-[0.2px] text-[#444842] pt-3 border-t border-[#DCE5D8]">
                        *Pemesanan online melalui website tetap dapat dilakukan 24 jam setiap hari.
                    </p>
                </article>

            </div>
        </div>
    </section>

    <!-- 5. WhatsApp Consultation Banner -->
    <section id="konsultasi" class="bg-white py-8 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-[#115120] text-white p-7 sm:p-8 md:p-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="flex flex-col gap-1.5 max-w-2xl">
                    <span class="text-xs font-bold leading-4 uppercase tracking-[0.2px] text-[#EBF3E6]">
                        Layanan Konsultasi &amp; Pemesanan Cepat
                    </span>
                    <h2 class="stitch-display font-bold text-[26px] leading-[32px] md:text-[36px] md:leading-[44px] md:tracking-[-0.25px] text-white">
                        Ada Pertanyaan Mengenai Produk?
                    </h2>
                    <p class="text-sm leading-[22px] text-[#EBF3E6]">
                        Hubungi WhatsApp resmi {{ $storeInfo['name'] ?? 'Agency Herbal' }} di {{ $storeInfo['whatsapp_formatted'] ?? ($storeInfo['whatsapp'] ?? '0878-6118-3548') }}. Kami siap membantu Anda memilih ramuan herbal yang tepat.
                    </p>
                    <span class="text-xs font-bold leading-4 tracking-[0.2px] text-[#EBF3E6] pt-1">
                        WhatsApp: {{ $storeInfo['whatsapp_formatted'] ?? ($storeInfo['whatsapp'] ?? '0878-6118-3548') }} &bull; Respon Cepat di Jam Operasional
                    </span>
                </div>

                <a href="{{ $storeInfo['whatsapp_url'] ?? ('https://wa.me/6287861183548?text=' . rawurlencode('Halo ' . ($storeInfo['name'] ?? 'Agency Herbal') . ', saya ingin bertanya mengenai produk yang tersedia.')) }}"
                   target="_blank" rel="noopener noreferrer"
                   class="shrink-0 inline-flex items-center gap-2 px-8 py-4 rounded-lg bg-white text-[#115120] font-bold text-sm tracking-[0.1px] hover:bg-[#EBF3E6] transition-colors duration-150 ease-out">
                    <span class="material-symbols-outlined text-[18px] text-[#2D6A36]" aria-hidden="true">chat</span>
                    <span>Chat WhatsApp</span>
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
