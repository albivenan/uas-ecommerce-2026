@extends('layouts.admin')

@section('title', 'Laporan & Analisis Keuangan')

@section('content')
<div class="space-y-8">
    <!-- Header Page Description -->
    <div class="bg-gradient-to-r from-jati-charcoal to-jati-charcoal/90 rounded-3xl p-6 md:p-8 text-white shadow-lg relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/5 rounded-full blur-xl"></div>
        <div class="relative z-10">
            <h1 class="text-2xl md:text-3xl font-bold mb-2">Laporan Keuangan</h1>
            <p class="text-white/70 max-w-2xl text-sm md:text-base">
                Pantau pendapatan, nilai transaksi rata-rata, kesuksesan konversi checkout, serta performa kategori furniture Anda secara real-time.
            </p>
        </div>
    </div>

    <!-- Main Statistics Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Total Omzet -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-green-50 rounded-full group-hover:scale-110 transition-transform"></div>
            <div class="w-14 h-14 bg-green-100 text-green-600 rounded-xl flex items-center justify-center text-2xl relative z-10 shrink-0">
                <i class="fas fa-coins"></i>
            </div>
            <div class="relative z-10">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Total Omzet (Lunas)</p>
                <h3 class="text-xl md:text-2xl font-bold text-gray-900 tracking-tight">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>
        </div>

        <!-- Card 2: Average Order Value (AOV) -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-110 transition-transform"></div>
            <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-2xl relative z-10 shrink-0">
                <i class="fas fa-shopping-basket"></i>
            </div>
            <div class="relative z-10">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Rata-rata Keranjang (AOV)</p>
                <h3 class="text-xl md:text-2xl font-bold text-gray-900 tracking-tight">Rp {{ number_format($averageOrderValue, 0, ',', '.') }}</h3>
            </div>
        </div>

        <!-- Card 3: Total Transaksi Lunas -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-purple-50 rounded-full group-hover:scale-110 transition-transform"></div>
            <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center text-2xl relative z-10 shrink-0">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="relative z-10">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Transaksi Lunas</p>
                <h3 class="text-xl md:text-2xl font-bold text-gray-900 tracking-tight">{{ $paidOrdersCount }} Pesanan</h3>
            </div>
        </div>

        <!-- Card 4: Success Conversion Rate -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 relative overflow-hidden group hover:shadow-md transition-all">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-orange-50 rounded-full group-hover:scale-110 transition-transform"></div>
            <div class="w-14 h-14 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center text-2xl relative z-10 shrink-0">
                <i class="fas fa-percentage"></i>
            </div>
            <div class="relative z-10">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Rasio Pembayaran Sukses</p>
                <h3 class="text-xl md:text-2xl font-bold text-gray-900 tracking-tight">{{ number_format($successRate, 1, ',', '.') }}%</h3>
            </div>
        </div>
    </div>

    <!-- Section: Category Performance & Monthly Sales Report -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Category Sales Breakdown -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:col-span-1 flex flex-col">
            <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2 border-b border-gray-50 pb-4">
                <i class="fas fa-chart-pie text-jati-red"></i> Kontribusi Kategori
            </h2>
            <div class="space-y-6 flex-grow">
                @forelse($categorySales as $cat)
                    @php
                        $percentage = $totalRevenue > 0 ? ($cat->total_revenue / $totalRevenue) * 100 : 0;
                    @endphp
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="font-semibold text-gray-700">{{ $cat->name }} <span class="text-xs text-gray-400 font-normal">({{ $cat->total_qty }} pcs)</span></span>
                            <span class="font-bold text-gray-900">Rp {{ number_format($cat->total_revenue, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-3 overflow-hidden">
                            <div class="bg-jati-red h-full rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                        </div>
                        <div class="text-right text-[10px] font-bold text-gray-400 uppercase">
                            {{ number_format($percentage, 1, ',', '.') }}% dari total omzet
                        </div>
                    </div>
                @empty
                    <div class="h-full flex items-center justify-center text-center py-10 text-gray-400 italic text-sm">
                        Belum ada data kontribusi kategori.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Monthly Financial Report Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-0 overflow-hidden lg:col-span-2 flex flex-col">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-calendar-alt text-blue-500"></i> Rekap Penjualan Bulanan
                </h2>
            </div>
            <div class="overflow-x-auto flex-grow">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="py-4 px-6 text-xs font-bold text-gray-500 uppercase tracking-wider">Bulan & Tahun</th>
                            <th class="py-4 px-6 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Pesanan Lunas</th>
                            <th class="py-4 px-6 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($monthlyTrend as $trend)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6 font-semibold text-gray-800">{{ $trend['month'] }}</td>
                            <td class="py-4 px-6 text-center">
                                <span class="bg-blue-100 text-blue-800 font-bold py-1 px-3 rounded-full text-xs">
                                    {{ $trend['orders_count'] }} Transaksi
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right font-bold text-gray-900">
                                Rp {{ number_format($trend['revenue'], 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="py-12 text-center text-gray-400 italic">
                                Belum ada data tren bulanan yang tercatat.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Section: Recent Paid Transactions & Status Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Transaction Status Breakdown Cards -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 lg:col-span-1 flex flex-col gap-6">
            <div>
                <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2 border-b border-gray-50 pb-4">
                    <i class="fas fa-tasks text-orange-500"></i> Status Pengiriman
                </h2>
                <div class="grid grid-cols-2 gap-4">
                    @php
                        $statuses = [
                            'pending' => ['label' => 'Pending', 'icon' => 'fa-clock', 'color' => 'text-yellow-500', 'bg' => 'bg-yellow-50'],
                            'processing' => ['label' => 'Diproses', 'icon' => 'fa-cog', 'color' => 'text-blue-500', 'bg' => 'bg-blue-50'],
                            'shipped' => ['label' => 'Dikirim', 'icon' => 'fa-truck', 'color' => 'text-indigo-500', 'bg' => 'bg-indigo-50'],
                            'delivered' => ['label' => 'Diterima', 'icon' => 'fa-check-circle', 'color' => 'text-green-500', 'bg' => 'bg-green-50'],
                            'cancelled' => ['label' => 'Batal', 'icon' => 'fa-times-circle', 'color' => 'text-red-500', 'bg' => 'bg-red-50']
                        ];
                    @endphp
                    @foreach($statuses as $key => $meta)
                        @php
                            $data = $statusBreakdown->get($key);
                        @endphp
                        <div class="p-3 rounded-xl border border-gray-100 bg-gray-50/50 flex flex-col">
                            <span class="text-xs font-semibold text-gray-400 flex items-center gap-1.5 mb-1">
                                <span class="w-2 h-2 rounded-full {{ str_replace('text', 'bg', $meta['color']) }}"></span>
                                {{ $meta['label'] }}
                            </span>
                            <span class="text-xl font-bold text-gray-900">{{ $data->count ?? 0 }} <span class="text-xs text-gray-400 font-normal">order</span></span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2 border-b border-gray-50 pb-4">
                    <i class="fas fa-credit-card text-purple-500"></i> Status Pembayaran
                </h2>
                <div class="space-y-3">
                    @php
                        $pmts = [
                            'paid' => ['label' => 'Lunas', 'color' => 'text-green-600', 'bg' => 'bg-green-100'],
                            'pending' => ['label' => 'Menunggu', 'color' => 'text-yellow-600', 'bg' => 'bg-yellow-100'],
                            'failed' => ['label' => 'Gagal', 'color' => 'text-red-600', 'bg' => 'bg-red-100']
                        ];
                    @endphp
                    @foreach($pmts as $key => $meta)
                        @php
                            $data = $paymentBreakdown->get($key);
                            $pmt_percent = $allOrdersCount > 0 ? (($data->count ?? 0) / $allOrdersCount) * 100 : 0;
                        @endphp
                        <div class="flex items-center justify-between text-sm p-1">
                            <div class="flex items-center gap-2">
                                <span class="py-1 px-2.5 rounded-full text-xs font-bold {{ $meta['bg'] }} {{ $meta['color'] }}">{{ $meta['label'] }}</span>
                                <span class="font-medium text-gray-600">{{ $data->count ?? 0 }} pesanan</span>
                            </div>
                            <span class="font-bold text-gray-800">{{ number_format($pmt_percent, 1, ',', '.') }}%</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Recent Paid Transactions Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-0 overflow-hidden lg:col-span-2 flex flex-col">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-check-circle text-green-500"></i> Transaksi Lunas Terbaru
                </h2>
            </div>
            <div class="overflow-x-auto flex-grow">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white border-b border-gray-100 text-xs font-bold text-gray-500 uppercase tracking-wider">
                            <th class="py-4 px-6">ID Transaksi</th>
                            <th class="py-4 px-6">Pelanggan</th>
                            <th class="py-4 px-6">Tanggal Lunas</th>
                            <th class="py-4 px-6 text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($recentTransactions as $tx)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6 font-bold text-gray-700">#{{ $tx->id }}</td>
                            <td class="py-4 px-6 font-semibold text-gray-900">{{ $tx->user->name }}</td>
                            <td class="py-4 px-6 text-gray-500">{{ $tx->updated_at->format('d/m/Y H:i') }}</td>
                            <td class="py-4 px-6 text-right font-bold text-green-600">
                                + Rp {{ number_format($tx->total_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-gray-400 italic">
                                Belum ada transaksi lunas terbaru.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
