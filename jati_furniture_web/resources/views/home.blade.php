@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <!-- Hero Section -->
    <section class="relative h-[650px] -mt-8 mx-auto xl:rounded-3xl overflow-hidden shadow-2xl mb-16">
        <div class="absolute inset-0">
            <img src="{{ asset('storage/images/hero-bg.jpg') }}" alt="Jati Pertiwi" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/50 to-transparent"></div>
        </div>
        <div class="relative z-10 h-full flex items-center">
            <div class="px-6 sm:px-12 lg:px-20 max-w-3xl">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white tracking-tight leading-tight mb-6 mt-16 lg:mt-0">
                    Temukan <span class="text-jati-red">Furniture Berkualitas</span><br>Untuk Rumah Impian Anda
                </h1>
                <p class="text-lg sm:text-xl text-gray-200 mb-10 font-light max-w-2xl">
                    Koleksi eksklusif dengan desain abadi. Menggabungkan kemewahan minimalis dengan ketahanan kayu jati terbaik untuk ruang keluarga tangga Indonesia.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('products.index') }}" class="px-8 py-4 bg-jati-red text-white text-lg font-semibold rounded-lg hover:bg-red-900 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1 text-center">
                        Jelajahi Koleksi
                    </a>
                    <a href="{{ route('about') }}" class="px-8 py-4 bg-white/10 backdrop-blur-md text-white border border-white/30 text-lg font-semibold rounded-lg hover:bg-white hover:text-jati-charcoal transition-all shadow-lg text-center">
                        Kenali Kami
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-12 mb-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="group bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-red-50 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-150"></div>
                <div class="w-16 h-16 bg-jati-red text-white rounded-xl flex items-center justify-center text-3xl mb-6 shadow-md relative z-10 group-hover:rotate-6 transition-all">
                    <i class="fas fa-truck-fast"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3 relative z-10">Pengiriman Cepat</h3>
                <p class="text-gray-500 leading-relaxed mb-6 relative z-10">Layanan pengiriman ke seluruh Nusantara dengan jaminan keamanan dan pelacakan real-time.</p>
                <div class="border-t border-gray-100 pt-4 relative z-10">
                    <span class="block text-2xl font-bold text-jati-red">24-48 Jam</span>
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Waktu Proses</span>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="group bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-red-50 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-150"></div>
                <div class="w-16 h-16 bg-jati-red text-white rounded-xl flex items-center justify-center text-3xl mb-6 shadow-md relative z-10 group-hover:-rotate-6 transition-all">
                    <i class="fas fa-award"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3 relative z-10">Kualitas Terjamin</h3>
                <p class="text-gray-500 leading-relaxed mb-6 relative z-10">Dibuat oleh pengrajin Jepara berpengalaman dengan kayu jati perhutani pilihan tingkat presisi tinggi.</p>
                <div class="border-t border-gray-100 pt-4 relative z-10">
                    <span class="block text-2xl font-bold text-jati-red">100%</span>
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Garansi Asli</span>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="group bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-red-50 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-150"></div>
                <div class="w-16 h-16 bg-jati-red text-white rounded-xl flex items-center justify-center text-3xl mb-6 shadow-md relative z-10 group-hover:rotate-6 transition-all">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3 relative z-10">Layanan Premium</h3>
                <p class="text-gray-500 leading-relaxed mb-6 relative z-10">Konsultasi desain gratis dan dukungan purna jual 24/7 untuk estetika hunian ideal Anda.</p>
                <div class="border-t border-gray-100 pt-4 relative z-10">
                    <span class="block text-2xl font-bold text-jati-red">24/7</span>
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Customer Support</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="py-12 mb-16">
        <div class="text-center mb-12">
            <span class="text-jati-red font-bold tracking-widest uppercase text-sm mb-2 block">Koleksi Eksklusif</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Produk Unggulan</h2>
            <div class="w-24 h-1 bg-jati-red mx-auto mt-6 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featuredProducts as $product)
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl transition-all group">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="{{ $product->name }}">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                        <a href="{{ route('products.show', $product) }}" class="bg-white text-jati-charcoal px-6 py-2 rounded-full font-semibold hover:bg-jati-red hover:text-white transition-colors">
                            Lihat Detail
                        </a>
                    </div>
                </div>
                <div class="p-6 text-center">
                    <h3 class="text-lg font-bold text-gray-900 mb-2 truncate" title="{{ $product->name }}">{{ $product->name }}</h3>
                    <p class="text-xl font-bold text-jati-red">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('products.index') }}" class="inline-flex items-center text-gray-600 font-semibold hover:text-jati-red transition-colors">
                Lihat Semua Koleksi <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-16 bg-gray-50 rounded-3xl px-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 border-[40px] border-red-50 rounded-full opacity-50"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-64 h-64 border-[40px] border-red-50 rounded-full opacity-50"></div>
        
        <div class="text-center mb-12 relative z-10">
            <span class="text-jati-red font-bold tracking-widest uppercase text-sm mb-2 block">Kepuasan Pelanggan</span>
            <h2 class="text-3xl font-bold text-gray-900">Apa Kata Mereka</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative z-10" x-data="{}">
            <!-- Testimonial 1 -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 relative">
                <i class="fas fa-quote-left text-4xl text-red-50 absolute top-6 right-6"></i>
                <div class="flex items-center gap-4 mb-6">
                    <img src="{{ asset('storage/testimonials/user1.jpg') }}" class="w-14 h-14 rounded-full object-cover" onerror="this.src='https://ui-avatars.com/api/?name=Budi+Santoso&background=random'" alt="Budi Santoso">
                    <div>
                        <h4 class="font-bold text-gray-900">Budi Santoso</h4>
                        <p class="text-sm text-gray-500">Jakarta</p>
                    </div>
                </div>
                <p class="text-gray-600 italic leading-relaxed">"Kualitas kayu jati dari Vinzz Furniture luar biasa kokoh. Finishing-nya sangat halus dan rapi, membuat ruang tamu saya terlihat semakin elegan."</p>
            </div>

            <!-- Testimonial 2 -->
            <div class="bg-white p-8 rounded-2xl shadow-md border border-gray-100 relative transform md:-translate-y-4">
                <i class="fas fa-quote-left text-4xl text-red-50 absolute top-6 right-6"></i>
                <div class="flex items-center gap-4 mb-6">
                    <img src="{{ asset('storage/testimonials/user2.jpg') }}" class="w-14 h-14 rounded-full object-cover border-2 border-jati-red p-1" onerror="this.src='https://ui-avatars.com/api/?name=Ani+Wijaya&background=random'" alt="Ani Wijaya">
                    <div>
                        <h4 class="font-bold text-gray-900">Ani Wijaya</h4>
                        <p class="text-sm text-gray-500">Surabaya</p>
                    </div>
                </div>
                <p class="text-gray-600 italic leading-relaxed font-medium">"Sangat puas belanja di sini! Pelayanannya ramah, responsif, dan pengiriman ke Surabaya dijamin aman dengan packing yang super tebal."</p>
            </div>

            <!-- Testimonial 3 -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 relative">
                <i class="fas fa-quote-left text-4xl text-red-50 absolute top-6 right-6"></i>
                <div class="flex items-center gap-4 mb-6">
                    <img src="{{ asset('storage/testimonials/user3.jpg') }}" class="w-14 h-14 rounded-full object-cover" onerror="this.src='https://ui-avatars.com/api/?name=Ahmad+Hidayat&background=random'" alt="Ahmad Hidayat">
                    <div>
                        <h4 class="font-bold text-gray-900">Ahmad Hidayat</h4>
                        <p class="text-sm text-gray-500">Bandung</p>
                    </div>
                </div>
                <p class="text-gray-600 italic leading-relaxed">"Desain furniturnya minimalis tapi tetap terlihat premium. Kursi makan jati yang saya pesan sangat nyaman digunakan dan sangat presisi pengerjaannya."</p>
            </div>
        </div>
    </section>
@endsection