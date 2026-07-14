@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex sm:flex-row flex-col justify-between items-start sm:items-center gap-4 mb-2">
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Manajemen Produk</h1>
        <a href="{{ route('admin.products.create') }}" class="bg-jati-red text-white py-2.5 px-5 rounded-lg hover:bg-red-900 transition-colors shadow-sm font-semibold flex items-center gap-2">
            <i class="fas fa-plus text-sm"></i> Tambah Produk
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Gambar</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Produk</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Harga</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">Stok</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center">Status</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50/80 transition-colors">
                        <td class="py-4 px-6">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-lg object-cover border border-gray-200 shadow-sm">
                            @else
                                <div class="w-12 h-12 bg-gray-100 text-gray-400 rounded-lg flex items-center justify-center border border-gray-200">
                                    <i class="fas fa-image text-xl"></i>
                                </div>
                            @endif
                        </td>
                        <td class="py-4 px-6 font-semibold text-gray-900">{{ $product->name }}</td>
                        <td class="py-4 px-6 text-gray-600">
                            <span class="bg-gray-100 text-gray-600 py-1 px-3 rounded-full text-xs font-medium">{{ $product->category->name }}</span>
                        </td>
                        <td class="py-4 px-6 font-medium text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="py-4 px-6 text-gray-600 font-medium">{{ $product->stock }}</td>
                        <td class="py-4 px-6 text-center">
                            @if($product->is_active)
                                <span class="bg-green-100 text-green-700 py-1 px-3 rounded-full text-xs font-bold inline-flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Aktif
                                </span>
                            @else
                                <span class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-bold inline-flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="w-8 h-8 rounded-lg bg-orange-50 text-orange-600 hover:bg-orange-100 flex items-center justify-center transition-colors" title="Edit">
                                    <i class="fas fa-pen text-xs"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition-colors focus:outline-none" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')" title="Hapus">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-gray-500 italic">Belum ada data produk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>
@endsection