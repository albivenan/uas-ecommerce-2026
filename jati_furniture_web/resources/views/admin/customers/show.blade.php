@extends('layouts.admin')

@section('title', 'Detail Customer')

@section('content')
<div class="space-y-6 max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Profil Customer</h1>
        <a href="{{ route('admin.customers.index') }}" class="bg-white border border-gray-200 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-50 transition-colors shadow-sm font-semibold flex items-center gap-2">
            <i class="fas fa-arrow-left text-sm text-gray-400"></i> Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Customer Information Left Panel -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden text-center p-8 sticky top-10">
                <div class="w-32 h-32 bg-jati-red text-white flex items-center justify-center font-bold text-5xl rounded-full mb-6 mx-auto shadow-md">
                    {{ substr($customer->name, 0, 1) }}
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $customer->name }}</h3>
                <p class="text-gray-500 mb-6 font-medium text-sm">Customer sejak {{ $customer->created_at->format('M Y') }}</p>
                
                <div class="flex flex-col gap-4 text-left border-t border-gray-100 pt-6">
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Email</p>
                        <p class="font-semibold text-gray-800 break-all">{{ $customer->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Telepon</p>
                        <p class="font-semibold text-gray-800">{{ $customer->phone ?? 'Tidak ada' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Alamat Utama</p>
                        <p class="font-medium text-gray-600 text-sm leading-relaxed">{{ $customer->address ?? 'Alamat belum diatur' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order History Right Panel -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden h-full flex flex-col">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-history text-jati-red"></i> Riwayat Pesanan
                    </h2>
                    <span class="bg-gray-200 text-gray-700 py-1 px-3 rounded-full text-xs font-bold">{{ $customer->orders->count() }} Transaksi</span>
                </div>
                
                <div class="flex-grow">
                    @if($customer->orders->isEmpty())
                        <div class="p-12 text-center flex flex-col items-center">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-shopping-bag text-2xl text-gray-300"></i>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-1">Belum Ada Transaksi</h3>
                            <p class="text-gray-500 text-sm">Customer ini belum pernah memesan produk apa pun.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse whitespace-nowrap">
                                <thead>
                                    <tr class="bg-white border-b border-gray-100">
                                        <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Order ID</th>
                                        <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                                        <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center">Status</th>
                                        <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal Beli</th>
                                        <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Detail</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-sm">
                                    @foreach($customer->orders->sortByDesc('created_at') as $order)
                                        <tr class="hover:bg-gray-50/80 transition-colors">
                                            <td class="py-4 px-6 font-bold text-gray-700">#{{ $order->id }}</td>
                                            <td class="py-4 px-6 font-semibold text-gray-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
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
                                            <td class="py-4 px-6 text-gray-500 font-medium">{{ $order->created_at->format('d M Y') }}</td>
                                            <td class="py-4 px-6 text-right">
                                                <a href="{{ route('admin.orders.show', $order) }}" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 inline-flex items-center justify-center transition-colors shadow-sm">
                                                    <i class="fas fa-arrow-right text-xs"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection