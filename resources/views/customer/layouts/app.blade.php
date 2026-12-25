<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <title>@yield('title', ($storeInfo['name'] ?? 'Agency Herbal')) - {{ $storeInfo['name'] ?? 'Agency Herbal' }}</title>
    <meta name="description" content="{{ $storeInfo['name'] ?? 'Agency Herbal' }} menyediakan minuman herbal alami, jamu tradisional, dan suplemen kesehatan keluarga berkualitas tinggi.">
    <meta name="theme-color" content="#15803d">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN with Custom Theme -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        herbal: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                            950: '#052e16',
                        }
                    },
                    boxShadow: {
                        'soft': '0 4px 20px -2px rgba(22, 163, 74, 0.08)',
                        'card': '0 10px 30px -4px rgba(15, 23, 42, 0.05)',
                        'floating': '0 20px 40px -8px rgba(20, 83, 45, 0.15)',
                    }
                }
            }
        }
    </script>
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            -webkit-tap-highlight-color: transparent;
        }
        .bg-mesh {
            background-color: #fafdfb;
            background-image: radial-gradient(at 0% 0%, rgba(220, 252, 231, 0.4) 0px, transparent 50%),
                              radial-gradient(at 100% 100%, rgba(240, 253, 244, 0.6) 0px, transparent 50%);
        }
        /* Mobile touch target and safe area support */
        @supports(padding: max(0px)) {
            .pb-safe {
                padding-bottom: max(1rem, env(safe-area-inset-bottom));
            }
        }
    </style>
</head>
<body class="bg-mesh text-slate-800 flex flex-col min-h-screen antialiased selection:bg-herbal-100 selection:text-herbal-900 pb-20 md:pb-0">

    <!-- Header / Modern Sticky Navbar -->
    <header class="bg-white/95 backdrop-blur-md border-b border-herbal-100/80 sticky top-0 z-50 transition-all duration-200">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 sm:h-20">
                
                <!-- Brand Logo -->
                <a href="{{ route('customer.home') }}" class="flex items-center space-x-2.5 sm:space-x-3 group py-1.5 min-w-0">
                    <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl sm:rounded-2xl bg-gradient-to-tr from-herbal-700 to-herbal-500 flex items-center justify-center text-white shadow-md shadow-herbal-600/20 group-hover:scale-105 transition-transform duration-200 flex-shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                    </div>
                    <div class="flex flex-col min-w-0">
                        <span class="font-extrabold text-lg sm:text-2xl text-slate-900 tracking-tight leading-none group-hover:text-herbal-700 transition-colors truncate">
                            {{ $storeInfo['name'] ?? 'Agency Herbal' }}
                        </span>
                        <span class="text-[9px] sm:text-[10px] font-semibold tracking-wider text-herbal-600 uppercase mt-0.5 truncate">
                            {{ $storeInfo['tagline'] ?? 'Herbal Alami & Terpercaya' }}
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center space-x-1 lg:space-x-2 bg-slate-50/80 p-1.5 rounded-full border border-slate-200/60">
                    <a href="{{ route('customer.home') }}" 
                       class="px-4 lg:px-5 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ request()->routeIs('customer.home') ? 'bg-white text-herbal-700 shadow-sm' : 'text-slate-600 hover:text-herbal-700 hover:bg-white/60' }}">
                        Beranda
                    </a>
                    <a href="{{ route('customer.products.index') }}" 
                       class="px-4 lg:px-5 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ request()->routeIs('customer.products.*') ? 'bg-white text-herbal-700 shadow-sm' : 'text-slate-600 hover:text-herbal-700 hover:bg-white/60' }}">
                        Produk
                    </a>
                    <a href="{{ route('customer.cart.index') }}" 
                       class="px-4 lg:px-5 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ request()->routeIs('customer.cart.*') ? 'bg-white text-herbal-700 shadow-sm' : 'text-slate-600 hover:text-herbal-700 hover:bg-white/60' }}">
                        Keranjang
                    </a>
                    <a href="{{ route('customer.order.track') }}" 
                       class="px-4 lg:px-5 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ request()->routeIs('customer.order.track') ? 'bg-white text-herbal-700 shadow-sm' : 'text-slate-600 hover:text-herbal-700 hover:bg-white/60' }}">
                        Lacak Pesanan
                    </a>
                </nav>

                <!-- Header Actions & Cart Badge -->
                @php
                    $cart = session('cart', []);
                    $cartBadgeCount = array_sum(array_column($cart, 'quantity'));
                @endphp
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <a href="{{ route('customer.cart.index') }}" id="cart-badge-button" 
                       class="relative inline-flex items-center px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl sm:rounded-2xl bg-herbal-50 hover:bg-herbal-100 text-herbal-800 transition-all duration-200 font-bold text-xs sm:text-sm border border-herbal-200/60 shadow-sm min-h-[40px]">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 sm:mr-2 text-herbal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        <span class="hidden sm:inline">Keranjang</span>
                        <span id="cart-badge-count" class="ml-1.5 sm:ml-2 inline-flex items-center justify-center px-2 sm:px-2.5 py-0.5 text-[10px] sm:text-xs font-extrabold leading-none text-white bg-gradient-to-r from-herbal-600 to-herbal-700 rounded-full shadow-sm">
                            {{ $cartBadgeCount }}
                        </span>
                    </a>

                    <!-- Mobile Menu Button Toggle -->
                    <button type="button" id="mobile-menu-toggle" onclick="toggleMobileMenu()" class="md:hidden p-2.5 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 focus:outline-none transition min-w-[40px] min-h-[40px] flex items-center justify-center" aria-label="Buka menu navigasi">
                        <svg id="hamburger-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg id="close-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer Navigation Dropdown -->
        <div id="mobile-menu-drawer" class="hidden md:hidden border-t border-slate-100 bg-white/98 backdrop-blur-lg px-4 pt-3 pb-5 space-y-2 shadow-lg">
            <a href="{{ route('customer.home') }}" 
               class="block px-4 py-3 rounded-xl text-sm font-bold transition {{ request()->routeIs('customer.home') ? 'bg-herbal-50 text-herbal-800 border border-herbal-200/60' : 'text-slate-700 hover:bg-slate-50' }}">
                Beranda
            </a>
            <a href="{{ route('customer.products.index') }}" 
               class="block px-4 py-3 rounded-xl text-sm font-bold transition {{ request()->routeIs('customer.products.*') ? 'bg-herbal-50 text-herbal-800 border border-herbal-200/60' : 'text-slate-700 hover:bg-slate-50' }}">
                Katalog Produk
            </a>
            <a href="{{ route('customer.cart.index') }}" 
               class="block px-4 py-3 rounded-xl text-sm font-bold transition flex items-center justify-between {{ request()->routeIs('customer.cart.*') ? 'bg-herbal-50 text-herbal-800 border border-herbal-200/60' : 'text-slate-700 hover:bg-slate-50' }}">
                <span>Keranjang Belanja</span>
                <span class="px-2.5 py-0.5 bg-herbal-600 text-white rounded-full text-xs font-extrabold">{{ $cartBadgeCount }}</span>
            </a>
            <a href="{{ route('customer.order.track') }}" 
               class="block px-4 py-3 rounded-xl text-sm font-bold transition {{ request()->routeIs('customer.order.track') ? 'bg-herbal-50 text-herbal-800 border border-herbal-200/60' : 'text-slate-700 hover:bg-slate-50' }}">
                Lacak Pesanan
            </a>
        </div>
    </header>

    <!-- Global Flash Notification Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @if(session('success'))
            <div class="p-3.5 sm:p-4 mb-4 text-xs sm:text-sm text-emerald-900 rounded-2xl bg-emerald-50 border border-emerald-200/80 flex items-center shadow-sm" role="alert">
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-emerald-100 flex items-center justify-center mr-3 flex-shrink-0 text-emerald-600">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <div class="font-semibold">{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="p-3.5 sm:p-4 mb-4 text-xs sm:text-sm text-red-900 rounded-2xl bg-red-50 border border-red-200/80 flex items-center shadow-sm" role="alert">
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-red-100 flex items-center justify-center mr-3 flex-shrink-0 text-red-600">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
                <div class="font-semibold">{{ session('error') }}</div>
            </div>
        @endif
    </div>

    <!-- Main Content Body -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Mobile Bottom Quick Navigation Bar (Touch-First UX) -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-lg border-t border-slate-200/70 shadow-floating pb-safe">
        <div class="grid grid-cols-4 h-16 max-w-md mx-auto">
            <a href="{{ route('customer.home') }}" class="flex flex-col items-center justify-center transition-colors min-h-[44px] {{ request()->routeIs('customer.home') ? 'text-herbal-700 font-bold' : 'text-slate-400 hover:text-slate-600' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 00-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span class="text-[10px] mt-1">Beranda</span>
            </a>
            <a href="{{ route('customer.products.index') }}" class="flex flex-col items-center justify-center transition-colors min-h-[44px] {{ request()->routeIs('customer.products.*') ? 'text-herbal-700 font-bold' : 'text-slate-400 hover:text-slate-600' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                </svg>
                <span class="text-[10px] mt-1">Produk</span>
            </a>
            <a href="{{ route('customer.cart.index') }}" class="flex flex-col items-center justify-center relative transition-colors min-h-[44px] {{ request()->routeIs('customer.cart.*') ? 'text-herbal-700 font-bold' : 'text-slate-400 hover:text-slate-600' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                @if($cartBadgeCount > 0)
                    <span class="absolute top-1.5 right-6 w-4 h-4 rounded-full bg-herbal-600 text-white text-[9px] font-black flex items-center justify-center">
                        {{ $cartBadgeCount > 9 ? '9+' : $cartBadgeCount }}
                    </span>
                @endif
                <span class="text-[10px] mt-1">Keranjang</span>
            </a>
            <a href="{{ route('customer.order.track') }}" class="flex flex-col items-center justify-center transition-colors min-h-[44px] {{ request()->routeIs('customer.order.track') ? 'text-herbal-700 font-bold' : 'text-slate-400 hover:text-slate-600' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                <span class="text-[10px] mt-1">Lacak</span>
            </a>
        </div>
    </nav>

    <!-- Footer -->
    <footer class="bg-slate-900 text-white mt-16 sm:mt-20 pt-12 sm:pt-16 pb-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-10 pb-12 border-b border-slate-800">
                <!-- Brand Column -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-xl bg-herbal-600 flex items-center justify-center text-white flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        </div>
                        <span class="font-extrabold text-xl sm:text-2xl tracking-tight text-white">{{ $storeInfo['name'] ?? 'Agency Herbal' }}</span>
                    </div>
                    <p class="text-slate-400 text-xs sm:text-sm leading-relaxed">
                        {{ $storeInfo['name'] ?? 'Agency Herbal' }} adalah penyedia terpercaya produk kesehatan alami, jamu tradisional pilihan, dan suplemen keluarga berkualitas tinggi untuk gaya hidup sehat Indonesia.
                    </p>
                </div>

                <!-- Navigation Links Column -->
                <div>
                    <h3 class="font-bold text-xs sm:text-sm uppercase tracking-wider text-herbal-400 mb-3 sm:mb-4">Navigasi Utama</h3>
                    <ul class="space-y-2.5 text-xs sm:text-sm text-slate-300">
                        <li><a href="{{ route('customer.home') }}" class="hover:text-herbal-400 transition py-1 inline-block">Beranda</a></li>
                        <li><a href="{{ route('customer.products.index') }}" class="hover:text-herbal-400 transition py-1 inline-block">Katalog Produk</a></li>
                        <li><a href="{{ route('customer.cart.index') }}" class="hover:text-herbal-400 transition py-1 inline-block">Keranjang Belanja</a></li>
                        <li><a href="{{ route('customer.order.track') }}" class="hover:text-herbal-400 transition py-1 inline-block">Lacak Pesanan</a></li>
                    </ul>
                </div>

                <!-- Jam Operasional Column -->
                <div>
                    <h3 class="font-bold text-xs sm:text-sm uppercase tracking-wider text-herbal-400 mb-3 sm:mb-4">Jam Operasional</h3>
                    <ul class="space-y-2 text-xs text-slate-300">
                        @if(isset($operationalHours) && is_array($operationalHours))
                            @foreach(array_slice($operationalHours, 0, 7) as $sched)
                                <li class="flex justify-between pb-1 border-b border-slate-800 last:border-0">
                                    <span class="text-slate-400">{{ $sched['day'] }}:</span>
                                    <span class="font-bold {{ $sched['is_open_day'] ? 'text-slate-200' : 'text-rose-400' }}">{{ $sched['hours'] ?? $sched['hours_display'] }}</span>
                                </li>
                            @endforeach
                        @else
                            <li class="flex justify-between pb-1.5 border-b border-slate-800">
                                <span class="text-slate-400">Senin - Sabtu:</span>
                                <span class="font-bold text-slate-200">09.00–19.00 WIB</span>
                            </li>
                            <li class="flex justify-between pt-1">
                                <span class="text-slate-400">Minggu:</span>
                                <span class="font-bold text-rose-400">Tutup</span>
                            </li>
                        @endif
                    </ul>
                    <div class="mt-3 pt-2 text-[11px] text-slate-400">
                        <p>Pemesanan online melalui website aktif 24 jam setiap hari.</p>
                    </div>
                </div>

                <!-- Contact & Location Column -->
                <div class="space-y-4">
                    <h3 class="font-bold text-xs sm:text-sm uppercase tracking-wider text-herbal-400 mb-3 sm:mb-4">Kontak & Lokasi</h3>
                    
                    <!-- WhatsApp Link -->
                    <div class="space-y-1">
                        <span class="text-[11px] sm:text-xs text-slate-400 block">WhatsApp Pemilik / Toko:</span>
                        <a href="{{ $storeInfo['whatsapp_url'] ?? ('https://wa.me/6287861183548?text=' . rawurlencode('Halo ' . ($storeInfo['name'] ?? 'Agency Herbal') . ', saya ingin bertanya mengenai produk yang tersedia.')) }}" 
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center text-xs sm:text-sm font-bold text-emerald-400 hover:text-emerald-300 transition py-1">
                            <svg class="w-4 h-4 mr-2 fill-current flex-shrink-0" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.592 2.654-.696c.97.53 1.772.784 2.806.785 3.184 0 5.77-2.587 5.771-5.766 0-3.18-2.587-5.768-5.771-5.768zm7.551 5.766c-.001 4.167-3.39 7.556-7.551 7.556-1.312 0-2.535-.339-3.606-.935l-4.425 1.16 1.181-4.312c-.689-1.121-1.055-2.42-1.055-3.769 0-4.167 3.39-7.556 7.551-7.556 4.162.001 7.551 3.39 7.551 7.556zm-1.8 0c0-3.17-2.579-5.748-5.751-5.748-3.172 0-5.751 2.578-5.751 5.748 0 1.139.332 2.203.906 3.097l-.601 2.193 2.245-.589c.86.483 1.849.747 2.901.747 3.172 0 5.751-2.578 5.751-5.748z"/>
                            </svg>
                            <span class="break-all">WhatsApp: {{ $storeInfo['whatsapp_formatted'] ?? ($storeInfo['whatsapp'] ?? '0878-6118-3548') }}</span>
                        </a>
                    </div>

                    <!-- Google Maps Link -->
                    <div class="space-y-1">
                        <span class="text-[11px] sm:text-xs text-slate-400 block">Lokasi Toko:</span>
                        <a href="{{ $storeInfo['maps_url'] ?? 'https://maps.app.goo.gl/53hH7WJtpQim59wA7' }}" 
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center text-xs font-bold text-herbal-400 hover:text-herbal-300 transition py-1">
                            <svg class="w-4 h-4 mr-1.5 text-herbal-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>📍 Buka di Google Maps</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="pt-8 text-center text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} {{ $storeInfo['name'] ?? 'Agency Herbal' }}. Solusi Herbal Keluarga Indonesia. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Vanilla JS for Mobile Menu Toggle -->
    <script>
        function toggleMobileMenu() {
            const drawer = document.getElementById('mobile-menu-drawer');
            const hamburger = document.getElementById('hamburger-icon');
            const close = document.getElementById('close-icon');
            
            if (drawer.classList.contains('hidden')) {
                drawer.classList.remove('hidden');
                hamburger.classList.add('hidden');
                close.classList.remove('hidden');
            } else {
                drawer.classList.add('hidden');
                hamburger.classList.remove('hidden');
                close.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
