@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<div class="max-w-5xl mx-auto py-8">
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Pesanan Saya</h2>
        <p class="text-gray-500">Pantau status pesanan dan riwayat transaksi Anda di sini.</p>
    </div>

    @php
        $tabs = [
            'all' => ['label' => 'Semua', 'icon' => 'fa-list'],
            'pending' => ['label' => 'Menunggu Konfirmasi', 'icon' => 'fa-clock'],
            'processing' => ['label' => 'Sedang Diproses', 'icon' => 'fa-cog'],
            'shipped' => ['label' => 'Dikirim', 'icon' => 'fa-truck'],
            'delivered' => ['label' => 'Selesai', 'icon' => 'fa-check-circle'],
            'cancelled' => ['label' => 'Dibatalkan', 'icon' => 'fa-times-circle'],
        ];
    @endphp

    <!-- Tab Navigation -->
    <div class="flex overflow-x-auto space-x-2 border-b border-gray-200 mb-8 pb-3 no-scrollbar scroll-smooth">
        @foreach($tabs as $key => $tab)
            <a href="{{ route('orders.index', $key === 'all' ? [] : ['status' => $key]) }}" 
               class="whitespace-nowrap py-2.5 px-5 rounded-full font-semibold transition-all duration-200 flex items-center gap-2 text-sm {{ $activeTab === $key ? 'bg-jati-red text-white shadow-md' : 'bg-white text-gray-600 hover:bg-red-50 hover:text-jati-red border border-gray-200' }}">
                <i class="fas {{ $tab['icon'] }} {{ $activeTab === $key ? 'text-white' : 'text-gray-400 group-hover:text-jati-red' }}"></i>
                {{ $tab['label'] }}
                @if($counts[$key] > 0)
                    <span class="ml-1.5 px-2 py-0.5 rounded-full text-xs font-bold {{ $activeTab === $key ? 'bg-white text-jati-red' : 'bg-gray-100 text-gray-500 border border-gray-200' }}">
                        {{ $counts[$key] }}
                    </span>
                @endif
            </a>
        @endforeach
    </div>

    @if($orders->isEmpty())
        <!-- Empty State -->
        <div class="bg-white rounded-3xl p-12 text-center shadow-sm border border-gray-100 mt-4">
            <div class="w-24 h-24 bg-red-50 text-jati-red rounded-full flex items-center justify-center text-4xl mx-auto mb-6 transform transition-transform hover:scale-110">
                <i class="fas fa-box-open"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-3">Belum ada pesanan</h3>
            <p class="text-gray-500 mb-8 max-w-md mx-auto">Anda belum memiliki riwayat pesanan dalam status ini. Ayo temukan furnitur impian Anda di katalog kami!</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-jati-red text-white font-bold py-3 px-8 rounded-xl shadow-md hover:bg-red-900 hover:shadow-lg transition-all">
                <i class="fas fa-shopping-bag"></i> Mulai Belanja
            </a>
        </div>
    @else
        <!-- Order List -->
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                    
                    <!-- Card Header -->
                    <div class="border-b border-gray-100 bg-gray-50/50 p-5 sm:px-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div>
                            <h5 class="font-bold text-gray-900 mb-1 flex items-center gap-2">
                                <i class="fas fa-receipt text-gray-400"></i> Pesanan #{{ $order->order_number }}
                            </h5>
                            <p class="text-sm text-gray-500">{{ $order->created_at->translatedFormat('d M Y, H:i') }} WIB</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <!-- Payment Badge -->
                            <span class="px-3 py-1.5 text-xs font-bold uppercase rounded-lg border flex items-center gap-1.5 shadow-sm 
                                {{ $order->payment_status === 'paid' ? 'bg-green-50 border-green-200 text-green-700' : ($order->payment_status === 'failed' ? 'bg-red-50 border-red-200 text-red-700' : 'bg-yellow-50 border-yellow-200 text-yellow-700') }}">
                                <i class="fas {{ $order->payment_status === 'paid' ? 'fa-check-circle' : ($order->payment_status === 'failed' ? 'fa-times-circle' : 'fa-clock') }}"></i>
                                {{ $order->payment_status === 'paid' ? 'Lunas' : ($order->payment_status === 'failed' ? 'Gagal' : 'Belum Dibayar') }}
                            </span>
                            
                            <!-- Delivery Status Badge -->
                            <span class="px-3 py-1.5 text-xs font-bold uppercase rounded-lg border shadow-sm
                                {{ $order->status === 'pending' ? 'bg-orange-50 border-orange-200 text-orange-700' : ($order->status === 'processing' ? 'bg-blue-50 border-blue-200 text-blue-700' : ($order->status === 'shipped' ? 'bg-indigo-50 border-indigo-200 text-indigo-700' : ($order->status === 'delivered' ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700'))) }}">
                                @if($order->status === 'pending') Menunggu Konfirmasi
                                @elseif($order->status === 'processing') Sedang Diproses
                                @elseif($order->status === 'shipped') Dikirim
                                @elseif($order->status === 'delivered') Selesai
                                @else Dibatalkan @endif
                            </span>
                        </div>
                    </div>
                    
                    <!-- Card Body -->
                    <div class="p-5 sm:px-8">
                        @php
                            $total = 0;
                            $itemCount = count($order->orderDetails);
                        @endphp
                        
                        @foreach($order->orderDetails->take(2) as $detail)
                            @php $total += $detail->price * $detail->quantity; @endphp
                            <div class="flex items-center gap-4 mb-4 pb-4 border-b border-gray-50 last:mb-0 last:pb-0 last:border-0 group">
                                @if($detail->product && $detail->product->image)
                                    <div class="w-20 h-20 rounded-xl bg-gray-100 overflow-hidden shrink-0 border border-gray-200 shadow-sm">
                                        <img src="{{ asset('storage/' . $detail->product->image) }}" alt="{{ $detail->product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    </div>
                                @else
                                    <div class="w-20 h-20 rounded-xl bg-gray-100 flex items-center justify-center shrink-0 border border-gray-200">
                                        <i class="fas fa-image text-gray-300 text-2xl"></i>
                                    </div>
                                @endif
                                <div class="flex-grow">
                                    <h6 class="font-bold text-gray-900 text-base mb-1">{{ $detail->product ? $detail->product->name : 'Produk tidak tersedia' }}</h6>
                                    <p class="text-sm text-gray-500">{{ $detail->quantity }} barang x Rp {{ number_format($detail->price, 0, ',', '.') }}</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="font-bold text-gray-900">Rp {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                        
                        @if($itemCount > 2)
                            <div class="text-center py-2 mt-2">
                                <span class="text-sm text-gray-500 font-medium bg-gray-50 px-3 py-1 rounded-full border border-gray-100">
                                    + {{ $itemCount - 2 }} produk lainnya
                                </span>
                            </div>
                        @endif
                        
                        @foreach($order->orderDetails->skip(2) as $detail)
                            @php $total += $detail->price * $detail->quantity; @endphp
                        @endforeach
                    </div>
                    
                    <!-- Card Footer -->
                    <div class="border-t border-gray-100 p-5 sm:px-8 flex flex-col sm:flex-row justify-between items-center gap-4 bg-gray-50/30">
                        <div class="text-center sm:text-left">
                            <p class="text-sm text-gray-500 mb-0.5">Total Belanja</p>
                            <p class="text-xl font-black text-jati-red">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        </div>
                        <div class="flex gap-3 w-full sm:w-auto">
                            @if($order->payment_status === 'pending' && $order->status !== 'cancelled')
                                <a href="{{ route('orders.show', $order) }}" class="flex-1 sm:flex-none px-6 py-2.5 bg-jati-red text-white font-bold rounded-xl hover:bg-red-900 transition-colors text-center shadow-md flex items-center justify-center gap-2">
                                    <i class="fas fa-credit-card"></i> Bayar
                                </a>
                            @endif
                            <a href="{{ route('orders.show', $order) }}" class="flex-1 sm:flex-none px-6 py-2.5 bg-white border border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-colors text-center shadow-sm flex items-center justify-center gap-2">
                                Detail Pesanan
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8 flex justify-center">
            {{ $orders->links() }}
        </div>
    @endif
</div>

<style>
/* Hide scrollbar for Chrome, Safari and Opera */
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
/* Hide scrollbar for IE, Edge and Firefox */
.no-scrollbar {
  -ms-overflow-style: none;  /* IE and Edge */
  scrollbar-width: none;  /* Firefox */
}
</style>
@endsection