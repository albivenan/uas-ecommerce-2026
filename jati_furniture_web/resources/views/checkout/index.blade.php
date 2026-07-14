@extends('layouts.app')

@section('title', 'Checkout Pembayaran')

@section('content')
<div class="py-8 max-w-6xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Proses <span class="text-jati-red">Checkout</span></h1>
        <p class="text-gray-500 mt-2">Selesaikan pembelian Anda untuk segera kami proses.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Delivery Information -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-map-marked-alt text-jati-red"></i> Tujuan Pengiriman
                    </h2>
                </div>
                <div class="p-8">
                    <div class="bg-blue-50 border border-blue-100 p-5 rounded-xl flex items-start gap-4 mb-8">
                        <div class="mt-1">
                            <i class="fas fa-info-circle text-blue-500 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-blue-900 mb-1">Pemberitahuan Sistem</h4>
                            <p class="text-sm text-blue-700 leading-relaxed">Data pengiriman akan disesuaikan dengan alamat pada profil Anda secara default. Pastikan seluruh datanya tepat sebelum menekan buat pesanan.</p>
                            <a href="{{ route('profile.edit') }}" class="inline-block mt-3 text-sm font-bold text-blue-800 hover:text-blue-900 underline">Ubah Data Profil</a>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="flex p-4 rounded-xl border border-gray-100 items-start">
                            <div class="w-12 text-gray-400 mt-1"><i class="fas fa-user"></i></div>
                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Atas Nama Penerima</p>
                                <p class="font-bold text-gray-900 text-lg">{{ $user->name }}</p>
                            </div>
                        </div>
                        
                        <div class="flex p-4 rounded-xl border border-gray-100 items-start bg-gray-50">
                            <div class="w-12 text-gray-400 mt-1"><i class="fas fa-phone-alt"></i></div>
                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Nomor Kontak (HP)</p>
                                <p class="font-bold text-gray-900 text-lg">{{ $user->phone ?? 'Belum ada nomor (Silakan lengkapi profil)' }}</p>
                            </div>
                        </div>

                        <div class="flex p-4 rounded-xl border border-gray-100 items-start">
                            <div class="w-12 text-gray-400 mt-1"><i class="fas fa-home"></i></div>
                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Alamat Lengkap</p>
                                <p class="font-medium text-gray-800 leading-relaxed">{{ $user->address ?? 'Alamat belum dilengkapi (Silakan lengkapi pada profil)' }}</p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('checkout.store') }}" method="POST" class="mt-8">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-2 bg-jati-charcoal text-white py-4 rounded-xl font-bold hover:bg-gray-900 transition-colors shadow-md hover:shadow-lg focus:ring-4 focus:ring-gray-300 text-lg">
                            Buat Pesanan Sekarang <i class="fas fa-check-circle"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-28">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-shopping-bag text-gray-400"></i> Ringkasan Pesanan
                    </h2>
                </div>
                
                <div class="p-6">
                    <div class="space-y-4 mb-6">
                        @php
                            $total = 0;
                        @endphp
                        @foreach($cart as $item)
                            @php
                                $subtotal = $item['price'] * $item['quantity'];
                                $total += $subtotal;
                            @endphp
                            <div class="flex justify-between items-start text-sm">
                                <div class="pr-4">
                                    <p class="font-bold text-gray-900">{{ $item['name'] }}</p>
                                    <p class="text-gray-500">{{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                                </div>
                                <span class="font-bold text-gray-900 shrink-0">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-gray-200 pt-6 space-y-3">
                        <div class="flex justify-between text-sm text-gray-500">
                            <span>Subtotal Produk</span>
                            <span class="font-medium text-gray-900">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-500">
                            <span>Biaya Pengiriman</span>
                            <span class="font-medium text-green-600">Terpisah (Bayar di tempat)</span>
                        </div>
                        <div class="border-t border-gray-100 pt-4 flex justify-between items-end mt-4">
                            <span class="font-bold text-gray-900 text-base">Total Bayar</span>
                            <span class="text-2xl font-black text-jati-red leading-none">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 p-4 border-t border-gray-100">
                    <p class="text-xs text-center text-gray-500 font-medium">Melanjutkan pesanan berarti menyetujui S&K Jati Pertiwi berlaku.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection