@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="py-8 max-w-6xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Keranjang <span class="text-jati-red">Belanja</span></h1>
        <p class="text-gray-500 mt-2">Daftar produk prestise pilihan Anda siap untuk dibawa pulang.</p>
    </div>

    @if(count($cartItems) > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items List -->
        <div class="lg:col-span-2 space-y-4">
            @foreach($cartItems as $item)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col sm:flex-row p-4 gap-6 items-center">
                <!-- Image -->
                <div class="w-full sm:w-32 h-32 shrink-0 rounded-xl overflow-hidden bg-gray-50">
                    <img src="{{ asset('storage/' . $item['image']) }}" class="w-full h-full object-cover" alt="{{ $item['name'] }}">
                </div>
                
                <!-- Info & Quantity -->
                <div class="flex-grow flex flex-col sm:flex-row justify-between w-full">
                    <div class="mb-4 sm:mb-0 space-y-1">
                        <h3 class="font-bold text-gray-900 text-lg">{{ $item['name'] }}</h3>
                        <p class="text-jati-red font-semibold">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                    </div>

                    <div class="flex items-center gap-6">
                        <!-- Quantity Control -->
                        <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="flex-shrink-0">
                            @csrf
                            <div class="flex items-center border border-gray-200 rounded-lg overflow-hidden h-10 w-24">
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" 
                                       class="w-full h-full text-center border-0 focus:ring-0 font-bold bg-transparent text-gray-800 p-0" 
                                       onchange="this.form.submit()">
                            </div>
                        </form>
                        
                        <!-- Subtotal & Remove -->
                        <div class="flex flex-col items-end gap-2">
                            <p class="font-bold text-gray-900">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                            <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-colors focus:outline-none" title="Hapus Produk">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-28">
                <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fas fa-receipt text-gray-400"></i> Ringkasan Belanja
                </h3>
                
                <div class="space-y-4 mb-6 text-sm">
                    @foreach($cartItems as $item)
                        <div class="flex justify-between text-gray-600">
                            <span class="truncate pr-4">{{ $item['quantity'] }}x {{ $item['name'] }}</span>
                            <span class="font-medium shrink-0">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-gray-100 pt-4 mb-6">
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-gray-900">Total Harga</span>
                        <span class="text-xl font-black text-jati-red">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <a href="{{ route('checkout.index') }}" class="w-full flex items-center justify-center gap-2 bg-jati-red text-white py-4 rounded-xl font-bold hover:bg-red-900 transition-colors shadow-md hover:shadow-lg focus:ring-4 focus:ring-red-200">
                    Lanjut ke Pembayaran <i class="fas fa-arrow-right"></i>
                </a>
                
                <p class="text-xs text-center text-gray-400 mt-4"><i class="fas fa-shield-alt mr-1"></i> Transaksi terenkripsi dan 100% aman.</p>
            </div>
        </div>
    </div>
    @else
    <!-- Empty State -->
    <div class="bg-white rounded-3xl border border-gray-100 py-20 px-4 text-center shadow-sm">
        <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-shopping-cart text-5xl text-gray-300"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-3">Keranjang Masih Kosong</h2>
        <p class="text-gray-500 max-w-md mx-auto mb-8">Anda belum memasukkan produk apapun ke dalam keranjang. Silakan jelajahi koleksi kami untuk menemukan produk impian Anda.</p>
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-gray-900 text-white px-8 py-4 rounded-xl font-bold hover:bg-gray-800 transition-colors shadow-md hover:shadow-lg">
            <i class="fas fa-couch"></i> Lihat Rupa Koleksi
        </a>
    </div>
    @endif
</div>
@endsection