@extends('layouts.admin')

@section('title', 'Detail Pesanan')

@section('content')
<div class="space-y-6 max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-2">
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Detail Pesanan <span class="text-jati-red">#{{ $order->id }}</span></h1>
        <a href="{{ route('admin.orders.index') }}" class="bg-white border border-gray-200 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-50 transition-colors shadow-sm font-semibold flex items-center gap-2">
            <i class="fas fa-arrow-left text-sm text-gray-400"></i> Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column: Order Items & Customer Info -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Order Details -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-shopping-cart text-gray-400"></i> Rincian Produk
                    </h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap">
                        <thead>
                            <tr class="bg-white border-b border-gray-100">
                                <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Produk</th>
                                <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Harga</th>
                                <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center">Jumlah</th>
                                <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @foreach($order->orderDetails as $detail)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="py-4 px-6 font-semibold text-gray-900">{{ $detail->product->name }}</td>
                                    <td class="py-4 px-6 text-right text-gray-600">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                    <td class="py-4 px-6 text-center">
                                        <span class="bg-gray-100 text-gray-700 py-1 px-3 rounded-md font-bold">{{ $detail->quantity }}</span>
                                    </td>
                                    <td class="py-4 px-6 font-bold text-gray-900 text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50 border-t-2 border-gray-100">
                            <tr>
                                <th colspan="3" class="py-4 px-6 text-right font-bold text-gray-700 uppercase tracking-wider text-sm">Totalkan Semua:</th>
                                <th class="py-4 px-6 text-right font-black text-lg text-jati-red">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Customer Information -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-user-circle text-gray-400"></i> Informasi Pelanggan
                    </h2>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <div class="mb-4">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Nama Lengkap</p>
                            <p class="font-bold text-gray-900">{{ $order->user->name }}</p>
                        </div>
                        <div class="mb-4">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Email</p>
                            <a href="mailto:{{ $order->user->email }}" class="font-medium text-blue-600 hover:underline">{{ $order->user->email }}</a>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Nomor Telepon</p>
                            <p class="font-medium text-gray-900">{{ $order->user->phone ?? 'Tidak tersedia' }}</p>
                        </div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Alamat Pengiriman</p>
                        <p class="font-medium text-gray-700 leading-relaxed">{{ $order->shipping_address ?? 'Alamat tidak ditulis' }}</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column: Status Updates -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Order Status -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-truck-fast text-blue-500"></i> Status Pengiriman
                    </h2>
                </div>
                <div class="p-6">
                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Ubah Status</label>
                            <div class="relative">
                                <select name="status" id="status" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-200 focus:border-blue-500 transition-all appearance-none cursor-pointer bg-white font-medium">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>🟡 Pending</option>
                                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>🔵 Diproses</option>
                                    <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>🚚 Dikirim</option>
                                    <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>✅ Pesanan Selesai (Delivered)</option>
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>🔴 Dibatalkan</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="w-full py-3 px-4 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-sm transition-colors flex justify-center items-center gap-2">
                            Update Status <i class="fas fa-check-circle"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Payment Status -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-wallet text-green-500"></i> Status Pembayaran
                    </h2>
                </div>
                <div class="p-6">
                    <form action="{{ route('admin.orders.update-payment-status', $order) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="payment_status" class="block text-sm font-semibold text-gray-700 mb-2">Ubah Pembayaran</label>
                            <div class="relative">
                                <select name="payment_status" id="payment_status" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all appearance-none cursor-pointer bg-white font-medium">
                                    <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>⏳ Menunggu Pembayaran</option>
                                    <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>💰 Lunas (Paid)</option>
                                    <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>❌ Gagal</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="w-full py-3 px-4 bg-green-600 text-white font-bold rounded-xl hover:bg-green-700 shadow-sm transition-colors flex justify-center items-center gap-2">
                            Update Pembayaran <i class="fas fa-check-circle"></i>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection