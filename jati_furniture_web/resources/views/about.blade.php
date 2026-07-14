@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="py-8">
    <!-- Hero Section -->
    <div class="flex flex-col lg:flex-row items-center gap-12 mb-20 mt-4">
        <div class="lg:w-1/2">
            <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-6 leading-tight">Tentang <span class="text-jati-red">Jati Pertiwi</span> Furniture</h1>
            <p class="text-xl text-gray-600 mb-6 font-light leading-relaxed">Kami adalah penyedia furniture berkualitas premium dengan desain yang diwariskan untuk hunian nyaman Anda.</p>
            <p class="text-gray-500 leading-relaxed text-lg">Jati Pertiwi Furniture didirikan pada tahun 2024 dengan visi untuk memberikan solusi furniture kayu jati terbaik bagi setiap rumah tangga Indonesia. Kami menggabungkan keterampilan pengrajin Jepara tradisional dengan teknologi desain modern untuk menciptakan karya yang indah, abadi, dan fungsional.</p>
        </div>
        <div class="lg:w-1/2 relative">
            <div class="absolute -inset-4 bg-red-50 rounded-3xl transform rotate-3 -z-10"></div>
            <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc" alt="Furniture Showroom" class="w-full h-[400px] object-cover rounded-2xl shadow-xl">
        </div>
    </div>

    <!-- Features Section -->
    <div class="mb-20">
        <div class="text-center mb-12">
            <span class="text-jati-red font-bold tracking-widest uppercase text-sm mb-2 block">Keunggulan Kami</span>
            <h2 class="text-3xl font-bold text-gray-900">Mengapa Memilih Kami?</h2>
            <div class="w-20 h-1 bg-jati-red mx-auto mt-4 rounded-full"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-2xl p-8 text-center shadow-sm border border-gray-100 hover:shadow-lg transition-all transform hover:-translate-y-1">
                <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-medal text-3xl text-jati-red"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Kualitas Terjamin</h3>
                <p class="text-gray-500">Kami hanya menggunakan material kayu jati Grade A dan proses finishing standar ekspor untuk produk kami.</p>
            </div>
            <div class="bg-white rounded-2xl p-8 text-center shadow-sm border border-gray-100 hover:shadow-lg transition-all transform hover:-translate-y-1">
                <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-truck text-3xl text-jati-red"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Pengiriman Ekspedisi</h3>
                <p class="text-gray-500">Layanan pengiriman kargo khusus furniture yang dijamin aman sampai ke seluruh pelosok Indonesia.</p>
            </div>
            <div class="bg-white rounded-2xl p-8 text-center shadow-sm border border-gray-100 hover:shadow-lg transition-all transform hover:-translate-y-1">
                <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-headset text-3xl text-jati-red"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Layanan 24/7</h3>
                <p class="text-gray-500">Tim customer service dan desainer interior kami siap berkonsultasi 24 jam setiap harinya.</p>
            </div>
        </div>
    </div>

    <!-- Vision & Mission -->
    <div class="mb-10">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900">Visi & Misi</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-jati-charcoal text-white rounded-2xl p-10 shadow-lg relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 text-9xl text-white/5 font-serif">V</div>
                <h3 class="text-2xl font-bold mb-6 text-jati-red uppercase tracking-wider relative z-10">Visi</h3>
                <p class="text-gray-300 text-lg leading-relaxed relative z-10">Menjadi produsen furniture terkemuka dan terpercaya di tingkat nasional yang dikenal dengan standar kualitas prima dan dedikasi pada kepuasan pelanggan secara mutlak.</p>
            </div>
            <div class="bg-white rounded-2xl p-10 shadow-lg border border-gray-100 relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 text-9xl text-gray-50 font-serif">M</div>
                <h3 class="text-2xl font-bold mb-6 text-jati-charcoal uppercase tracking-wider relative z-10">Misi</h3>
                <ul class="space-y-4 relative z-10">
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-4 text-xl"></i> 
                        <span class="text-gray-600 text-lg">Menyediakan produk solid wood berkualitas estetik tinggi.</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-4 text-xl"></i> 
                        <span class="text-gray-600 text-lg">Memberikan pengalaman layanan pelanggan end-to-end yang mengesankan.</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-4 text-xl"></i> 
                        <span class="text-gray-600 text-lg">Terus berinovasi mengikuti tren gaya hidup dinamis tanpa membuang gaya klasik.</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-4 text-xl"></i> 
                        <span class="text-gray-600 text-lg">Membangun ekosistem pengrajin lokal yang berdaya saing global.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection