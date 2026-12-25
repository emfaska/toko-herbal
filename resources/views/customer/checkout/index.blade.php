@extends('customer.layouts.app')

@section('title', 'Checkout Pesanan - Agency Herbal')

@section('content')
<div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-10">
    <!-- Breadcrumb -->
    <nav class="flex mb-6 sm:mb-8 text-xs sm:text-sm text-slate-500 space-x-2 font-medium items-center overflow-x-auto whitespace-nowrap pb-1">
        <a href="{{ route('customer.home') }}" class="hover:text-herbal-700 transition flex-shrink-0">Beranda</a>
        <span class="text-slate-300 flex-shrink-0">/</span>
        <a href="{{ route('customer.cart.index') }}" class="hover:text-herbal-700 transition flex-shrink-0">Keranjang</a>
        <span class="text-slate-300 flex-shrink-0">/</span>
        <span class="text-slate-900 font-bold flex-shrink-0">Checkout</span>
    </nav>

    <div class="mb-6 sm:mb-8">
        <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Checkout Pesanan</h1>
        <p class="text-slate-500 text-xs sm:text-sm mt-1">Pilih metode layanan dan lengkapi data pemesanan produk herbal Anda.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-start">
        <!-- Customer Details Order Form (Left / Top on Mobile) -->
        <div class="lg:col-span-7 xl:col-span-8">
            <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-100 p-5 sm:p-8 md:p-10 shadow-card">
                <div class="flex items-center space-x-3 mb-5 sm:mb-6 pb-4 border-b border-slate-100">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl sm:rounded-2xl bg-herbal-50 text-herbal-700 flex items-center justify-center font-bold text-base sm:text-lg flex-shrink-0">
                        1
                    </div>
                    <div>
                        <h2 class="text-base sm:text-xl font-extrabold text-slate-900">Pilihan Layanan & Data Pemesan</h2>
                        <p class="text-[11px] sm:text-xs text-slate-400">Pilih metode pengambilan/pengantaran dan isi kontak aktif Anda.</p>
                    </div>
                </div>

                <form action="{{ route('customer.checkout.store') }}" method="POST" class="space-y-5 sm:space-y-6">
                    @csrf

                    @if(!$isOpen)
                        <div class="p-3.5 sm:p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 flex items-start space-x-2.5">
                            <span class="text-base flex-shrink-0">⚠️</span>
                            <div>
                                <span class="font-extrabold block">Toko Saat Ini Tutup ({{ $storeStatus['status_label'] ?? 'Tutup' }})</span>
                                <span class="text-amber-800 text-[11px] sm:text-xs">Pesanan Anda tetap dapat dibuat dan akan segera diproses saat toko buka kembali sesuai jam operasional.</span>
                            </div>
                        </div>
                    @endif

                    <!-- 1. Pilihan Jenis Layanan (Wajib Pilih) -->
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2.5 sm:mb-3">
                            Pilih Jenis Layanan <span class="text-red-500">*</span>
                        </label>

                        @php
                            $selectedService = old('service_type', 'pickup');
                        @endphp

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <!-- Option A: Pesan & Ambil di Toko (Pickup) -->
                            <label class="relative flex flex-col p-3.5 sm:p-4 rounded-2xl border-2 cursor-pointer transition-all duration-200 service-option min-h-[56px] {{ $selectedService === 'pickup' ? 'border-herbal-600 bg-herbal-50/40 shadow-sm' : 'border-slate-200 bg-slate-50/50 hover:bg-slate-50' }}" id="label-pickup">
                                <div class="flex items-center justify-between mb-1.5 sm:mb-2">
                                    <div class="flex items-center space-x-2.5 sm:space-x-3">
                                        <span class="text-xl sm:text-2xl flex-shrink-0">📦</span>
                                        <span class="font-extrabold text-slate-900 text-xs sm:text-sm">Pesan & Ambil di Toko</span>
                                    </div>
                                    <input type="radio" 
                                           name="service_type" 
                                           value="pickup" 
                                           class="w-4 h-4 text-herbal-600 focus:ring-herbal-500 border-slate-300 flex-shrink-0" 
                                           {{ $selectedService === 'pickup' ? 'checked' : '' }} 
                                           onchange="handleServiceChange('pickup')">
                                </div>
                                <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">
                                    Pesan melalui website dan ambil pesanan Anda langsung di toko Agency Herbal.
                                </p>
                            </label>

                            <!-- Option B: Pesan Antar (Delivery) -->
                            <label class="relative flex flex-col p-3.5 sm:p-4 rounded-2xl border-2 cursor-pointer transition-all duration-200 service-option min-h-[56px] {{ $selectedService === 'delivery' ? 'border-herbal-600 bg-herbal-50/40 shadow-sm' : 'border-slate-200 bg-slate-50/50 hover:bg-slate-50' }}" id="label-delivery">
                                <div class="flex items-center justify-between mb-1.5 sm:mb-2">
                                    <div class="flex items-center space-x-2.5 sm:space-x-3">
                                        <span class="text-xl sm:text-2xl flex-shrink-0">🚚</span>
                                        <span class="font-extrabold text-slate-900 text-xs sm:text-sm">Pesan Antar</span>
                                    </div>
                                    <input type="radio" 
                                           name="service_type" 
                                           value="delivery" 
                                           class="w-4 h-4 text-herbal-600 focus:ring-herbal-500 border-slate-300 flex-shrink-0" 
                                           {{ $selectedService === 'delivery' ? 'checked' : '' }} 
                                           onchange="handleServiceChange('delivery')">
                                </div>
                                <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">
                                    Pesan produk secara online dan nikmati layanan pengantaran ke alamat Anda.
                                </p>
                            </label>
                        </div>
                        @error('service_type')
                            <p class="text-xs text-red-600 font-semibold mt-1.5 flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Informational Pickup Notice -->
                    <div id="pickup-info-box" class="{{ $selectedService === 'pickup' ? 'block' : 'hidden' }} p-3.5 sm:p-4 rounded-2xl bg-amber-50/80 border border-amber-200/80 text-xs text-amber-900 space-y-1">
                        <div class="flex items-center font-extrabold text-amber-950">
                            <span class="mr-1.5 flex-shrink-0">📍</span>
                            <span>Informasi Pengambilan di Toko</span>
                        </div>
                        <p class="text-amber-800 leading-relaxed text-[11px] sm:text-xs">
                            Pesanan Anda akan disiapkan dan dapat diambil langsung di gerai <strong>Agency Herbal</strong>. Anda tidak wajib mengisi alamat jalan.
                        </p>
                    </div>

                    <!-- Field 2: Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}" 
                               autocomplete="name"
                               placeholder="Masukkan nama lengkap Anda..." 
                               class="w-full px-4 py-3 sm:py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-base sm:text-sm font-medium focus:ring-2 focus:ring-herbal-500 focus:border-herbal-500 transition-all outline-none min-h-[46px] @error('name') border-red-400 bg-red-50/20 focus:ring-red-400 @enderror">
                        @error('name')
                            <p class="text-xs text-red-600 font-semibold mt-1.5 flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Field 3 & 4: Phone/WA & Email -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                        <div>
                            <label for="phone" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                                Nomor Telepon / WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone') }}" 
                                   autocomplete="tel"
                                   placeholder="Contoh: 081234567890" 
                                   class="w-full px-4 py-3 sm:py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-base sm:text-sm font-medium focus:ring-2 focus:ring-herbal-500 focus:border-herbal-500 transition-all outline-none min-h-[46px] @error('phone') border-red-400 bg-red-50/20 focus:ring-red-400 @enderror">
                            @error('phone')
                                <p class="text-xs text-red-600 font-semibold mt-1.5 flex items-center">
                                    <svg class="w-3.5 h-3.5 mr-1 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                                Email <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   autocomplete="email"
                                   placeholder="email@contoh.com" 
                                   class="w-full px-4 py-3 sm:py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-base sm:text-sm font-medium focus:ring-2 focus:ring-herbal-500 focus:border-herbal-500 transition-all outline-none min-h-[46px] @error('email') border-red-400 bg-red-50/20 focus:ring-red-400 @enderror">
                            @error('email')
                                <p class="text-xs text-red-600 font-semibold mt-1.5 flex items-center">
                                    <svg class="w-3.5 h-3.5 mr-1 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Field 5: Alamat Pengiriman Lengkap (Wajib untuk Pesan Antar) -->
                    <div id="address-container">
                        <label for="address" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                            Alamat Pengantaran <span id="address-required-star" class="text-red-500 {{ $selectedService === 'delivery' ? 'inline' : 'hidden' }}">*</span>
                            <span id="address-optional-hint" class="text-slate-400 font-normal lowercase {{ $selectedService === 'pickup' ? 'inline' : 'hidden' }}">(opsional untuk ambil di toko)</span>
                        </label>
                        <textarea id="address" 
                                  name="address" 
                                  rows="3" 
                                  placeholder="Masukkan alamat jalan, RT/RW, kelurahan, kecamatan, kota/kabupaten..." 
                                  class="w-full px-4 py-3 sm:py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-base sm:text-sm font-medium focus:ring-2 focus:ring-herbal-500 focus:border-herbal-500 transition-all outline-none resize-none @error('address') border-red-400 bg-red-50/20 focus:ring-red-400 @enderror">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="text-xs text-red-600 font-semibold mt-1.5 flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Field 6: Catatan Pesanan -->
                    <div>
                        <label for="notes" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                            Catatan Pesanan <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                        </label>
                        <input type="text" 
                               id="notes" 
                               name="notes" 
                               value="{{ old('notes') }}" 
                               placeholder="Contoh: Ambil pukul 14.00 / Titip di pos satpam" 
                               class="w-full px-4 py-3 sm:py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-base sm:text-sm font-medium focus:ring-2 focus:ring-herbal-500 focus:border-herbal-500 transition-all outline-none min-h-[46px] @error('notes') border-red-400 bg-red-50/20 focus:ring-red-400 @enderror">
                        @error('notes')
                            <p class="text-xs text-red-600 font-semibold mt-1.5 flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Submit Button CTA -->
                    <div class="pt-2 sm:pt-4">
                        <button type="submit" 
                                id="submit-checkout-button" 
                                class="w-full py-3.5 sm:py-4 px-6 sm:px-8 bg-herbal-700 hover:bg-herbal-800 text-white font-extrabold text-sm sm:text-base rounded-2xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5 flex items-center justify-center min-h-[48px]">
                            <svg class="w-5 h-5 mr-2 sm:mr-2.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Buat Pesanan Sekarang</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Cart Summary Sidebar Card (Right / Bottom on Mobile) -->
        <div class="lg:col-span-5 xl:col-span-4 bg-white rounded-2xl sm:rounded-3xl border border-slate-100 p-5 sm:p-8 shadow-card sticky top-24">
            <div class="flex items-center space-x-3 mb-4 pb-3 border-b border-slate-100">
                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-herbal-50 text-herbal-700 flex items-center justify-center font-bold text-xs sm:text-sm flex-shrink-0">
                    2
                </div>
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Ringkasan Produk</h2>
            </div>

            <div class="space-y-3 mb-5 max-h-80 sm:max-h-96 overflow-y-auto pr-1">
                @foreach($cartItems as $item)
                    <div class="flex items-center justify-between text-xs sm:text-sm py-2 border-b border-slate-50 last:border-0 gap-3">
                        <div class="min-w-0 pr-2">
                            <h3 class="font-bold text-slate-900 leading-snug truncate">{{ $item['name'] }}</h3>
                            <span class="text-[11px] sm:text-xs text-slate-500 font-medium">{{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                        </div>
                        <span class="font-extrabold text-herbal-800 text-xs sm:text-sm whitespace-nowrap flex-shrink-0">
                            Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="pt-3 border-t border-slate-100 space-y-2.5">
                <div class="flex justify-between text-xs sm:text-sm text-slate-600">
                    <span>Total Kuantitas</span>
                    <span class="font-bold text-slate-900">{{ $totalQuantity }} item</span>
                </div>
                <div class="flex justify-between items-center text-sm sm:text-base font-bold text-slate-900 pt-2.5 border-t border-slate-100">
                    <span>Total Pembayaran</span>
                    <span class="text-xl sm:text-2xl font-extrabold text-herbal-800">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="mt-5 p-3.5 sm:p-4 rounded-2xl bg-herbal-50/60 border border-herbal-100 text-[11px] sm:text-xs text-herbal-900 flex items-start space-x-2">
                <svg class="w-4 h-4 text-herbal-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Sistem secara otomatis memverifikasi harga resmi database Agency Herbal.</span>
            </div>
        </div>
    </div>
</div>

<script>
    function handleServiceChange(type) {
        const pickupLabel = document.getElementById('label-pickup');
        const deliveryLabel = document.getElementById('label-delivery');
        const pickupInfo = document.getElementById('pickup-info-box');
        const reqStar = document.getElementById('address-required-star');
        const optHint = document.getElementById('address-optional-hint');

        if (type === 'pickup') {
            pickupLabel.classList.add('border-herbal-600', 'bg-herbal-50/40', 'shadow-sm');
            pickupLabel.classList.remove('border-slate-200', 'bg-slate-50/50');
            
            deliveryLabel.classList.remove('border-herbal-600', 'bg-herbal-50/40', 'shadow-sm');
            deliveryLabel.classList.add('border-slate-200', 'bg-slate-50/50');

            pickupInfo.classList.remove('hidden');
            reqStar.classList.add('hidden');
            reqStar.classList.remove('inline');
            optHint.classList.remove('hidden');
            optHint.classList.add('inline');
        } else {
            deliveryLabel.classList.add('border-herbal-600', 'bg-herbal-50/40', 'shadow-sm');
            deliveryLabel.classList.remove('border-slate-200', 'bg-slate-50/50');

            pickupLabel.classList.remove('border-herbal-600', 'bg-herbal-50/40', 'shadow-sm');
            pickupLabel.classList.add('border-slate-200', 'bg-slate-50/50');

            pickupInfo.classList.add('hidden');
            reqStar.classList.remove('hidden');
            reqStar.classList.add('inline');
            optHint.classList.add('hidden');
            optHint.classList.remove('inline');
        }
    }
</script>
@endsection
