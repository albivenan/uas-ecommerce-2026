@extends('layouts.admin')

@section('title', isset($product) ? 'Edit Produk' : 'Tambah Produk')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">{{ isset($product) ? 'Edit Produk' : 'Tambah Produk Baru' }}</h1>
        <a href="{{ route('admin.products.index') }}" class="bg-white border border-gray-200 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-50 transition-colors shadow-sm font-semibold flex items-center gap-2">
            <i class="fas fa-arrow-left text-sm text-gray-400"></i> Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-8">
            <form action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @if(isset($product))
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Kategori -->
                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-200 focus:border-jati-red transition-all appearance-none bg-white @error('category_id') border-red-500 @enderror" id="category_id" name="category_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                        @error('category_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nama Produk -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Produk <span class="text-red-500">*</span></label>
                        <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-200 focus:border-jati-red transition-all @error('name') border-red-500 @enderror" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" placeholder="Masukkan nama produk" required>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Produk <span class="text-red-500">*</span></label>
                    <textarea class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-200 focus:border-jati-red transition-all @error('description') border-red-500 @enderror" id="description" name="description" rows="5" placeholder="Tulis deskripsi lengkap produk..." required>{{ old('description', $product->description ?? '') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Material -->
                    <div>
                        <label for="material" class="block text-sm font-semibold text-gray-700 mb-2">Material Utama</label>
                        <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-200 focus:border-jati-red transition-all @error('material') border-red-500 @enderror" id="material" name="material" value="{{ old('material', $product->material ?? '') }}" placeholder="Misal: Kayu Jati">
                        @error('material')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Ukuran -->
                    <div>
                        <label for="dimensions" class="block text-sm font-semibold text-gray-700 mb-2">Dimensi/Ukuran</label>
                        <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-200 focus:border-jati-red transition-all @error('dimensions') border-red-500 @enderror" id="dimensions" name="dimensions" value="{{ old('dimensions', $product->dimensions ?? '') }}" placeholder="Misal: 120x60x45 cm">
                        @error('dimensions')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Warna -->
                    <div>
                        <label for="color" class="block text-sm font-semibold text-gray-700 mb-2">Warna/Finishing</label>
                        <input type="text" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-200 focus:border-jati-red transition-all @error('color') border-red-500 @enderror" id="color" name="color" value="{{ old('color', $product->color ?? '') }}" placeholder="Misal: Natural Walnut">
                        @error('color')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50/50 p-6 rounded-xl border border-gray-100">
                    <!-- Harga -->
                    <div>
                        <label for="price" class="block text-sm font-semibold text-gray-700 mb-2">Harga <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none font-bold text-gray-500">
                                Rp
                            </div>
                            <input type="number" class="pl-12 w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-200 focus:border-jati-red transition-all @error('price') border-red-500 @enderror" id="price" name="price" value="{{ old('price', $product->price ?? '') }}" placeholder="0" required>
                        </div>
                        @error('price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Stok -->
                    <div>
                        <label for="stock" class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Stok <span class="text-red-500">*</span></label>
                        <input type="number" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-200 focus:border-jati-red transition-all @error('stock') border-red-500 @enderror" id="stock" name="stock" value="{{ old('stock', $product->stock ?? '') }}" placeholder="Banyak stok saat ini" required>
                        @error('stock')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Image Upload -->
                <div>
                    <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">Gambar Utama Produk {!! !isset($product) ? '<span class="text-red-500">*</span>' : '' !!}</label>
                    <div class="mt-2 flex items-center justify-center w-full relative">
                        <label for="image" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-300 border-dashed rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors @error('image') border-red-500 bg-red-50 @enderror">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-3"></i>
                                <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Klik untuk upload</span> atau drag and drop</p>
                                <p class="text-xs text-gray-400">PNG, JPG atau WEBP (MAX. 2MB)</p>
                            </div>
                            <input type="file" id="image" name="image" class="hidden" accept="image/*" {{ !isset($product) ? 'required' : '' }}>
                        </label>
                    </div>
                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <!-- Image Preview Area -->
                    <div id="imagePreviewContainer" class="{{ (isset($product) && $product->image) ? 'flex' : 'hidden' }} mt-4 gap-4 justify-center">
                        @if(isset($product) && $product->image)
                            <div class="relative rounded-xl overflow-hidden border border-gray-200 shadow-sm w-48 h-48">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="Preview" class="w-full h-full object-cover" id="currentImageDetail">
                                <div class="absolute top-0 right-0 bg-jati-red text-white text-xs font-bold px-2 py-1 rounded-bl-lg">Saat ini</div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-100 flex justify-end gap-3">
                    <a href="{{ route('admin.products.index') }}" class="py-3 px-6 bg-white border border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="py-3 px-8 bg-jati-red text-white font-bold rounded-xl hover:bg-red-900 shadow-md transition-colors flex items-center gap-2">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Preview image before upload
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const container = document.getElementById('imagePreviewContainer');
                container.innerHTML = ''; // reset preview
                container.classList.remove('hidden');
                container.classList.add('flex');

                const previewDiv = document.createElement('div');
                previewDiv.className = 'relative rounded-xl overflow-hidden border border-gray-200 shadow-sm w-48 h-48';
                
                const previewImg = document.createElement('img');
                previewImg.src = e.target.result;
                previewImg.className = 'w-full h-full object-cover';

                const badge = document.createElement('div');
                badge.className = 'absolute top-0 right-0 bg-blue-500 text-white text-xs font-bold px-2 py-1 rounded-bl-lg';
                badge.innerText = 'File Terpilih';

                previewDiv.appendChild(previewImg);
                previewDiv.appendChild(badge);
                container.appendChild(previewDiv);
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush