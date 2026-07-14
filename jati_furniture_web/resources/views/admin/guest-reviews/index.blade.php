@extends('layouts.admin')

@section('title', 'Kelola Ulasan Tamu')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center mb-2">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Kelola Ulasan Tamu</h1>
            <p class="text-gray-500 text-sm mt-1">Moderasi ulasan dan saran yang dikirimkan oleh tamu/pengunjung situs.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($reviews->isEmpty())
            <div class="p-10 text-center flex flex-col items-center">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-comments text-2xl text-gray-300"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Belum Ada Ulasan Tamu</h3>
                <p class="text-gray-500 text-sm">Belum ada ulasan yang dikirimkan oleh pengunjung/tamu.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Pengirim / Tamu</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Produk</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Rating</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Komentar</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center">Status</th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach($reviews as $review)
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center font-bold text-xs">
                                            {{ substr($review->guest_name ?? 'T', 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900">{{ $review->guest_name }}</div>
                                            <div class="text-xs text-gray-400">{{ $review->guest_email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-gray-900 font-medium max-w-[200px] truncate" title="{{ $review->product->name ?? 'Produk Dihapus' }}">
                                    @if($review->product)
                                        <a href="{{ route('products.show', $review->product) }}" target="_blank" class="hover:text-jati-red underline transition-colors">
                                            {{ $review->product->name }}
                                        </a>
                                    @else
                                        <span class="text-red-500 italic">Produk Dihapus</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-yellow-400">
                                    <div class="flex items-center gap-0.5">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star text-xs"></i>
                                        @endfor
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-gray-600 max-w-[300px] truncate" title="{{ $review->comment }}">
                                    {{ $review->comment }}
                                </td>
                                <td class="py-4 px-6 text-center">
                                    @if($review->status === 'pending')
                                        <span class="bg-yellow-50 text-yellow-700 py-1 px-3 rounded-full text-xs font-bold border border-yellow-100"><i class="fas fa-hourglass-half mr-1"></i> Pending</span>
                                    @elseif($review->status === 'approved')
                                        <span class="bg-green-50 text-green-700 py-1 px-3 rounded-full text-xs font-bold border border-green-100"><i class="fas fa-check-circle mr-1"></i> Disetujui</span>
                                    @else
                                        <span class="bg-red-50 text-red-700 py-1 px-3 rounded-full text-xs font-bold border border-red-100"><i class="fas fa-times-circle mr-1"></i> Ditolak</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($review->status !== 'approved')
                                            <form action="{{ route('admin.guest-reviews.approve', $review) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="w-8 h-8 rounded-lg bg-green-50 text-green-600 hover:bg-green-100 inline-flex items-center justify-center transition-colors" title="Setujui Ulasan">
                                                    <i class="fas fa-check text-xs"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if($review->status !== 'rejected')
                                            <form action="{{ route('admin.guest-reviews.reject', $review) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 inline-flex items-center justify-center transition-colors" title="Tolak Ulasan">
                                                    <i class="fas fa-times text-xs"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($reviews->hasPages())
                <div class="p-4 border-t border-gray-100">
                    {{ $reviews->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
