@extends('layouts.admin')

@section('title', 'Dashboard Analytics')

@section('content')
<div class="space-y-6">
    <!-- Top Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Pendapatan Total -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 relative overflow-hidden group hover:shadow-md transition-shadow">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-green-50 rounded-full group-hover:scale-110 transition-transform"></div>
            <div class="w-14 h-14 bg-green-100 text-green-600 rounded-xl flex items-center justify-center text-2xl relative z-10 shrink-0">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="relative z-10">
                <p class="text-sm font-semibold text-gray-400 uppercase mb-1">Total Pendapatan</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h3>
            </div>
        </div>

        <!-- Total Pesanan -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 relative overflow-hidden group hover:shadow-md transition-shadow">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-110 transition-transform"></div>
            <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-2xl relative z-10 shrink-0">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <div class="relative z-10">
                <p class="text-sm font-semibold text-gray-400 uppercase mb-1">Total Pesanan</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $totalOrders ?? 0 }}</h3>
            </div>
        </div>

        <!-- Total Produk -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 relative overflow-hidden group hover:shadow-md transition-shadow">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-purple-50 rounded-full group-hover:scale-110 transition-transform"></div>
            <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center text-2xl relative z-10 shrink-0">
                <i class="fas fa-couch"></i>
            </div>
            <div class="relative z-10">
                <p class="text-sm font-semibold text-gray-400 uppercase mb-1">Total Produk</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $totalProducts ?? 0 }}</h3>
            </div>
        </div>

        <!-- Total Customer -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 relative overflow-hidden group hover:shadow-md transition-shadow">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-orange-50 rounded-full group-hover:scale-110 transition-transform"></div>
            <div class="w-14 h-14 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center text-2xl relative z-10 shrink-0">
                <i class="fas fa-users"></i>
            </div>
            <div class="relative z-10">
                <p class="text-sm font-semibold text-gray-400 uppercase mb-1">Total Customer</p>
                <h3 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $totalCustomers ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Monthly Statistics -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
            <div>
                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fas fa-chart-line text-jati-red"></i> Statistik Bulan Ini
                </h2>
                
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Pendapatan</p>
                        <h3 class="text-xl md:text-2xl font-bold text-green-600">Rp {{ number_format($monthlyRevenue ?? 0, 0, ',', '.') }}</h3>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Pesanan</p>
                        <h3 class="text-xl md:text-2xl font-bold text-blue-600">{{ $monthlyOrders ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Selling Products -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-0 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-fire text-orange-500"></i> Produk Terlaris
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Produk</th>
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center">Terjual</th>
                            <th class="py-3 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($topProducts ?? [] as $product)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6 font-medium text-gray-900">{{ $product->name }}</td>
                            <td class="py-4 px-6 text-center">
                                <span class="bg-orange-100 text-orange-800 py-1 px-3 rounded-full text-xs font-bold">{{ $product->total_sold ?? 0 }}</span>
                            </td>
                            <td class="py-4 px-6 text-right text-gray-500 font-medium">{{ $product->stock }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-gray-500 italic">Belum ada data produk terjual</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-0 overflow-hidden mt-6">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <i class="fas fa-clock text-blue-500"></i> 10 Pesanan Terbaru
            </h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-jati-red hover:text-red-900 transition-colors">Lihat Semua <i class="fas fa-arrow-right ml-1"></i></a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white border-b border-gray-100">
                        <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Order ID</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Pembayaran</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($recentOrders ?? [] as $order)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-6 font-bold text-gray-700">#{{ $order->id }}</td>
                        <td class="py-4 px-6 font-medium text-gray-900">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-jati-red text-white flex items-center justify-center font-bold text-xs">
                                    {{ substr($order->user->name, 0, 1) }}
                                </div>
                                {{ $order->user->name }}
                            </div>
                        </td>
                        <td class="py-4 px-6 font-semibold text-gray-800">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="py-4 px-6 text-center">
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'processing' => 'bg-blue-100 text-blue-800',
                                    'shipped' => 'bg-indigo-100 text-indigo-800',
                                    'delivered' => 'bg-green-100 text-green-800',
                                    'cancelled' => 'bg-red-100 text-red-800'
                                ];
                                $class = $statusClasses[$order->status] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                            <span class="{{ $class }} py-1 px-3 rounded-full text-xs font-bold uppercase tracking-wider inline-block">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-10 text-center text-gray-500">Belum ada pesanan masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection