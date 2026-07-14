@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<div class="py-4">
    <!-- Page Header -->
    <div class="text-center mb-10 pt-4">
        <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 tracking-tight mb-4">Katalog <span class="text-jati-red">Produk</span></h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto">Temukan koleksi furniture solid wood berkualitas tinggi untuk melengkapi setiap sudut hunian Anda dengan elegan.</p>
        <div class="w-16 h-1 bg-jati-red mx-auto mt-6 rounded-full"></div>
    </div>

    <!-- Search and Filter Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-10">
        <form action="{{ route('products.index') }}" method="GET">
            <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-12 gap-4 items-end">
                
                <!-- Search Bar -->
                <div class="lg:col-span-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Pencarian</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                            class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-200 focus:border-jati-red transition-all" 
                            placeholder="Cari nama produk...">
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="lg:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                    <select name="category" onchange="this.form.submit()" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-200 focus:border-jati-red transition-all bg-white">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Sort Options -->
                <div class="lg:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Urutkan</label>
                    <select name="sort" onchange="this.form.submit()" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-200 focus:border-jati-red transition-all bg-white">
                        <option value="">Terkait</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama: A-Z</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nama: Z-A</option>
                    </select>
                </div>

                <!-- Price Range -->
                <div class="lg:col-span-3">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Rentang Harga</label>
                    <div class="flex gap-2">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min Rp" 
                            class="w-full px-3 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-200 focus:border-jati-red transition-all text-sm">
                        <span class="flex items-center text-gray-400">-</span>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max Rp" 
                            class="w-full px-3 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-200 focus:border-jati-red transition-all text-sm">
                    </div>
                </div>

                <!-- Submit & Reset Buttons -->
                <div class="lg:col-span-1 flex gap-2 h-[48px]">
                    <button type="submit" class="flex-1 bg-jati-red text-white rounded-xl hover:bg-red-900 transition-colors flex items-center justify-center font-semibold" title="Terapkan Filter">
                        <i class="fas fa-filter"></i>
                    </button>
                    @if(request()->anyFilled(['search', 'category', 'sort', 'min_price', 'max_price']))
                    <a href="{{ route('products.index') }}" class="flex-1 bg-gray-100 text-gray-600 rounded-xl hover:bg-gray-200 transition-colors flex items-center justify-center font-semibold" title="Reset">
                        <i class="fas fa-times"></i>
                    </a>
                    @endif
                </div>

            </div>
        </form>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @forelse($products as $product)
        <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 group flex flex-col">
            <div class="relative h-64 overflow-hidden bg-gray-50">
                <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="{{ $product->name }}">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-3">
                    <a href="{{ route('products.show', $product) }}" class="bg-white text-jati-charcoal px-6 py-2 rounded-full font-semibold hover:bg-jati-red hover:text-white transition-colors transform hover:scale-105 shadow-lg">
                        Lihat Detail
                    </a>
                </div>
            </div>
            <div class="p-6 flex-grow flex flex-col justify-between">
                <div>
                    <div class="text-xs font-semibold text-gray-400 tracking-wider mb-2 uppercase">{{ $product->category->name ?? 'Kategori' }}</div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 leading-tight group-hover:text-jati-red transition-colors">{{ $product->name }}</h3>
                    <p class="text-sm text-gray-500 line-clamp-2 mb-4">{{ $product->description }}</p>
                </div>
                <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-50">
                    <span class="text-xl font-bold text-jati-red">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center shadow-sm">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-box-open text-3xl text-gray-300"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Produk Tidak Ditemukan</h3>
                <p class="text-gray-500">Maaf, kami tidak dapat menemukan produk yang sesuai dengan filter Anda. Silakan coba mengubah kriteria pencarian.</p>
                <a href="{{ route('products.index') }}" class="inline-block mt-6 px-6 py-3 bg-jati-red text-white font-semibold rounded-lg hover:bg-red-900 transition-colors">
                    Reset Pencarian
                </a>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-12 flex justify-center">
        {{ $products->links() }}
    </div>
</div>
@endsection