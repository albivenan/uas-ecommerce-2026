@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    
    <!-- Header Page Description -->
    <div class="bg-gradient-to-r from-jati-charcoal to-jati-charcoal/90 rounded-3xl p-6 md:p-8 text-white shadow-lg relative overflow-hidden mb-8">
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/5 rounded-full blur-xl"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="text-white/70 text-xs font-bold uppercase tracking-widest">Detail Transaksi</span>
                <h1 class="text-2xl md:text-3xl font-bold mt-1">Pesanan #{{ $order->order_number ?? $order->id }}</h1>
                <p class="text-white/60 text-xs md:text-sm mt-1">
                    <i class="far fa-calendar-alt mr-1"></i> Tanggal Transaksi: {{ $order->created_at->format('d M Y, H:i') }} WIB
                </p>
            </div>
            <div>
                @if($order->status === 'pending')
                    <span class="px-4 py-2 rounded-full text-xs font-bold bg-yellow-500/10 text-yellow-500 border border-yellow-500/20"><i class="fas fa-clock mr-1"></i> Menunggu Konfirmasi</span>
                @elseif($order->status === 'processing')
                    <span class="px-4 py-2 rounded-full text-xs font-bold bg-blue-500/10 text-blue-500 border border-blue-500/20"><i class="fas fa-cog fa-spin mr-1"></i> Sedang Diproses</span>
                @elseif($order->status === 'shipped')
                    <span class="px-4 py-2 rounded-full text-xs font-bold bg-purple-500/10 text-purple-500 border border-purple-500/20"><i class="fas fa-truck mr-1"></i> Dalam Pengiriman</span>
                @elseif($order->status === 'delivered')
                    <span class="px-4 py-2 rounded-full text-xs font-bold bg-green-500/10 text-green-500 border border-green-500/20"><i class="fas fa-check-circle mr-1"></i> Selesai Terkirim</span>
                @else
                    <span class="px-4 py-2 rounded-full text-xs font-bold bg-red-500/10 text-red-500 border border-red-500/20"><i class="fas fa-times-circle mr-1"></i> Dibatalkan</span>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left Side: Shipping Info and Order Items -->
        <div class="lg:col-span-8 space-y-8">
            
            <!-- Shipping Information Card -->
            <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-50 pb-3 mb-6 flex items-center gap-2">
                    <i class="fas fa-shipping-fast text-jati-red"></i> Informasi Pengiriman
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                    <div>
                        <p class="text-gray-400 text-xs font-medium uppercase tracking-wider mb-1">Nama Penerima</p>
                        <p class="font-bold text-gray-800 text-base">{{ $order->shipping_name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-xs font-medium uppercase tracking-wider mb-1">Nomor Telepon</p>
                        <p class="font-bold text-gray-800 text-base">{{ $order->shipping_phone }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-gray-400 text-xs font-medium uppercase tracking-wider mb-1">Alamat Lengkap Tujuan</p>
                        <p class="font-semibold text-gray-800 bg-gray-50 p-4 rounded-2xl border border-gray-100/50 leading-relaxed">{{ $order->shipping_address }}</p>
                    </div>
                </div>
            </div>

            <!-- Order Items Card -->
            <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-50 pb-3 mb-6 flex items-center gap-2">
                    <i class="fas fa-boxes text-jati-red"></i> Daftar Perabotan Pesanan
                </h3>
                
                @if($order->orderDetails && count($order->orderDetails) > 0)
                    <div class="space-y-4">
                        @php
                            $total = 0;
                        @endphp
                        @foreach($order->orderDetails as $detail)
                            @php
                                $subtotal = $detail->price * $detail->quantity;
                                $total += $subtotal;
                            @endphp
                            <div class="flex items-center justify-between gap-4 p-4 rounded-2xl border border-gray-100 hover:border-gray-200 transition-all bg-gray-50/20">
                                <div class="flex items-center gap-4">
                                    @if($detail->product && $detail->product->image)
                                        <img src="{{ asset('storage/' . $detail->product->image) }}" alt="{{ $detail->product->name }}" class="w-16 h-16 rounded-xl object-cover border border-gray-100 shadow-sm shrink-0">
                                    @else
                                        <div class="w-16 h-16 rounded-xl bg-gray-100 flex items-center justify-center shrink-0 border border-gray-200">
                                            <i class="fas fa-couch text-gray-400"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-sm md:text-base">
                                            {{ $detail->product ? $detail->product->name : 'Produk tidak tersedia' }}
                                        </h4>
                                        <p class="text-xs text-gray-400 mt-0.5">Rp {{ number_format($detail->price, 0, ',', '.') }} &times; {{ $detail->quantity }} item</p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="text-sm md:text-base font-extrabold text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="flex justify-between items-center mt-6 pt-6 border-t border-gray-100 px-2">
                        <span class="text-gray-500 font-bold text-sm md:text-base">Total Tagihan Item</span>
                        <span class="text-xl md:text-2xl font-black text-jati-red">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                @else
                    <div class="py-12 text-center text-gray-400 italic text-sm">
                        <i class="fas fa-info-circle text-2xl mb-2 text-gray-300"></i><br>
                        Tidak ada item dalam pesanan ini.
                    </div>
                @endif
            </div>

        </div>

        <!-- Right Side: Billing Details and Shipping Timeline -->
        <div class="lg:col-span-4 space-y-8">
            
            <!-- Billing Details Card -->
            <div class="bg-white rounded-3xl shadow-md border border-gray-100 overflow-hidden">
                <div class="text-white text-center py-4 px-6 font-bold tracking-wide flex items-center justify-center gap-2 text-sm" style="background-color: var(--color-primary, #801030);">
                    <i class="fas fa-file-invoice-dollar"></i> TAGIHAN PEMBAYARAN
                </div>
                <div class="p-6 border-b border-dashed border-gray-200 text-center bg-gray-50/20">
                    <span class="text-gray-400 text-xs font-semibold uppercase tracking-wider">Total Tagihan</span>
                    <h2 class="text-2xl md:text-3xl font-black text-gray-900 mt-1 mb-3">Rp {{ number_format($total ?? 0, 0, ',', '.') }}</h2>
                    
                    <div class="inline-flex items-center justify-center">
                        @if($order->payment_status === 'paid')
                            <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-green-50 text-green-700 border border-green-200"><i class="fas fa-check-circle mr-1"></i> Lunas</span>
                        @elseif($order->payment_status === 'failed')
                            <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200"><i class="fas fa-times-circle mr-1"></i> Gagal</span>
                        @else
                            <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-yellow-50 text-yellow-700 border border-yellow-200 animate-pulse"><i class="fas fa-clock mr-1"></i> Menunggu</span>
                        @endif
                    </div>
                </div>
                <div class="p-6 bg-gray-50">
                    @if($order->payment_status === 'pending' && $order->status !== 'cancelled')
                        @if(str_starts_with($order->snap_token ?? '', 'demo-token-'))
                            <div class="bg-blue-50 border border-blue-100 text-blue-700 p-4 rounded-2xl text-xs mb-4 leading-relaxed flex items-start gap-2">
                                <i class="fas fa-info-circle mt-0.5 shrink-0"></i> 
                                <span>Mode simulasi pembayaran aktif untuk keperluan demo (API Key belum dikonfigurasi).</span>
                            </div>
                            <a href="{{ route('payment.callback.mock', ['order_id' => $order->id]) }}" class="w-full flex items-center justify-center py-3 px-4 rounded-xl text-white font-bold transition-all shadow-md hover:shadow-lg gap-2 text-sm" style="background-color: var(--color-primary, #801030);">
                                <i class="fas fa-play"></i> Bayar (Simulasi)
                            </a>
                        @elseif($order->snap_token)
                            <button id="pay-button" class="w-full flex items-center justify-center py-3.5 px-4 rounded-xl text-white font-bold transition-all shadow-md hover:shadow-lg gap-2 text-sm mb-3" style="background-color: var(--color-primary, #801030);">
                                <i class="fas fa-wallet"></i> Lanjutkan Pembayaran
                            </button>
                            
                            <div class="relative flex items-center py-2 mb-3">
                                <div class="flex-grow border-t border-gray-200"></div>
                                <span class="flex-shrink-0 mx-3 text-gray-400 text-[10px] font-bold">ATAU</span>
                                <div class="flex-grow border-t border-gray-200"></div>
                            </div>

                            <a href="{{ route('payment.check-status', ['order_id' => $order->id]) }}" class="w-full flex items-center justify-center py-2.5 px-4 rounded-xl text-gray-700 bg-white border border-gray-300 font-semibold hover:bg-gray-50 transition-all text-xs gap-2">
                                <i class="fas fa-sync-alt text-gray-400"></i> Cek Status Pembayaran
                            </a>
                            <p class="text-gray-400 text-center mt-3 mb-0 text-[10px]">
                                Jika Anda membayar dengan DANA/GoPay, klik tombol di atas setelah selesai membayar.
                            </p>
                        @else
                            <div class="bg-red-50 border border-red-100 text-red-700 p-3 rounded-2xl text-xs leading-relaxed">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Gagal menghubungkan ke server Midtrans.
                            </div>
                        @endif
                    @elseif($order->payment_status === 'paid')
                        <div class="bg-green-50/50 border border-green-100 text-green-700 p-4 rounded-2xl text-xs leading-relaxed text-center font-medium">
                            <i class="fas fa-info-circle mr-1 text-sm"></i> Pembayaran berhasil dikonfirmasi. Perabotan Anda akan segera dipersiapkan.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Shipping Status Timeline Card -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                <h3 class="text-base font-bold text-gray-900 border-b border-gray-50 pb-3 mb-5 flex items-center gap-2">
                    <i class="fas fa-map-marker-alt text-jati-red"></i> Status Pengiriman
                </h3>
                
                <div class="space-y-6 relative before:absolute before:left-4 before:top-2 before:bottom-2 before:w-[2px] before:bg-gray-100">
                    @php
                        $statuses = [
                            'pending' => ['icon' => 'clock', 'title' => 'Menunggu Konfirmasi', 'desc' => 'Menunggu konfirmasi pembayaran/admin'],
                            'processing' => ['icon' => 'cog', 'title' => 'Sedang Diproses', 'desc' => 'Perabotan dipersiapkan / dibuat'],
                            'shipped' => ['icon' => 'truck', 'title' => 'Dalam Pengiriman', 'desc' => 'Pesanan di perjalanan ke tujuan'],
                            'delivered' => ['icon' => 'check-circle', 'title' => 'Terkirim', 'desc' => 'Pesanan telah sampai tujuan'],
                            'cancelled' => ['icon' => 'times-circle', 'title' => 'Dibatalkan', 'desc' => 'Pesanan dibatalkan']
                        ];
                        $statusKeys = array_keys($statuses);
                        $currentIndex = array_search($order->status, $statusKeys);
                    @endphp

                    @foreach($statuses as $key => $status)
                        @php
                            $itemIndex = array_search($key, $statusKeys);
                            $isActive = ($key === $order->status);
                            $isCompleted = ($currentIndex > $itemIndex);
                        @endphp
                        
                        <!-- Timeline Item -->
                        <div class="flex gap-4 relative">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 z-10 transition-colors border-2 
                                 {{ $isCompleted ? 'bg-green-500 text-white border-green-500' : ($isActive ? 'bg-jati-red text-white border-jati-red ring-4 ring-red-100' : 'bg-gray-50 text-gray-400 border-gray-100') }}"
                                 style="{{ $isActive ? 'background-color: var(--color-primary, #801030); border-color: var(--color-primary, #801030);' : '' }}">
                                <i class="fas fa-{{ $status['icon'] }} text-[10px]"></i>
                            </div>
                            <div class="flex flex-col">
                                <h4 class="text-sm font-bold {{ $isActive ? 'text-gray-900' : ($isCompleted ? 'text-gray-700' : 'text-gray-400') }}">{{ $status['title'] }}</h4>
                                <p class="text-xs {{ $isActive ? 'text-gray-600 font-medium' : 'text-gray-400' }} mt-0.5">{{ $status['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>
</div>

@if($order->payment_status === 'pending' && $order->status !== 'cancelled' && $order->snap_token && !str_starts_with($order->snap_token, 'demo-token-'))
    @push('scripts')
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
        <script>
            const payButton = document.getElementById('pay-button');
            if (payButton) {
                let paymentSuccessful = false;
                const confirmUrl = "{{ route('payment.confirm-snap', ['order_id' => $order->id]) }}";

                payButton.onclick = function(e) {
                    e.preventDefault();
                    snap.pay('{{ $order->snap_token }}', {
                        onSuccess: function(result) {
                            paymentSuccessful = true;
                            window.location.replace(confirmUrl);
                        },
                        onPending: function(result) {
                            window.location.reload();
                        },
                        onError: function(result) {
                            alert('Pembayaran gagal. Silakan coba lagi.');
                            window.location.reload();
                        },
                        onClose: function() {
                            if (paymentSuccessful) {
                                window.location.replace(confirmUrl);
                            } else {
                                alert('Anda menutup popup pembayaran sebelum menyelesaikan transaksi.');
                            }
                        }
                    });
                };
            }
        </script>
    @endpush
@endif
@endsection 