@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="py-8" x-data="{ mainImage: '{{ asset('storage/' . $product->image) }}', quantity: 1 }">
    
    <!-- Breadcrumb -->
    <nav class="flex mb-8 text-sm text-gray-500 font-medium" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="hover:text-jati-red transition-colors">Beranda</a>
            </li>
            <li>
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 text-xs mx-2"></i>
                    <a href="{{ route('products.index') }}" class="hover:text-jati-red transition-colors">Katalog</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 text-xs mx-2"></i>
                    <span class="text-gray-800">{{ $product->name }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 lg:p-10 mb-12">
        <div class="flex flex-col lg:flex-row gap-12">
            
            <!-- Product Images Gallery -->
            <div class="lg:w-1/2">
                <div class="relative rounded-2xl overflow-hidden bg-gray-50 border border-gray-100 aspect-square mb-4">
                    <img :src="mainImage" class="w-full h-full object-cover transition-opacity duration-300" alt="{{ $product->name }}">
                </div>
                
                @if($product->images)
                <div class="grid grid-cols-4 gap-4">
                    <!-- Thumbnail Utama -->
                    <button @click="mainImage = '{{ asset('storage/' . $product->image) }}'" 
                            class="relative rounded-xl overflow-hidden border-2 transition-all aspect-square focus:outline-none"
                            :class="mainImage === '{{ asset('storage/' . $product->image) }}' ? 'border-jati-red shadow-md opacity-100' : 'border-transparent opacity-70 hover:opacity-100'">
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover" alt="Thumbnail">
                    </button>
                    <!-- Thumbnail Lainnya -->
                    @foreach(json_decode($product->images) as $image)
                    <button @click="mainImage = '{{ asset('storage/' . $image) }}'" 
                            class="relative rounded-xl overflow-hidden border-2 transition-all aspect-square focus:outline-none"
                            :class="mainImage === '{{ asset('storage/' . $image) }}' ? 'border-jati-red shadow-md opacity-100' : 'border-transparent opacity-70 hover:opacity-100'">
                        <img src="{{ asset('storage/' . $image) }}" class="w-full h-full object-cover" alt="Thumbnail">
                    </button>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Product Info -->
            <div class="lg:w-1/2 flex flex-col">
                <div class="mb-6">
                    <div class="text-sm font-semibold text-gray-400 tracking-wider mb-2 uppercase">{{ $product->category->name }}</div>
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4 leading-tight">{{ $product->name }}</h1>
                    <div class="text-3xl lg:text-4xl font-bold text-jati-red h-[1.2em]">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                </div>

                <div class="prose prose-sm md:prose-base text-gray-600 mb-8 border-t border-b border-gray-100 py-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Deskripsi Produk</h3>
                    <p class="leading-relaxed">{{ $product->description }}</p>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Material</p>
                        <p class="font-semibold text-gray-900">{{ $product->material ?? 'Kayu Jati Solid' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Dimensi</p>
                        <p class="font-semibold text-gray-900">{{ $product->dimensions ?? 'Sesuai Standar' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Warna/Finishing</p>
                        <p class="font-semibold text-gray-900">{{ $product->color ?? 'Natural' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Ketersediaan</p>
                        @if($product->stock > 0)
                            <p class="font-semibold text-green-600"><i class="fas fa-check-circle mr-1"></i> Tersedia ({{ $product->stock }})</p>
                        @else
                            <p class="font-semibold text-red-600"><i class="fas fa-times-circle mr-1"></i> Habis</p>
                        @endif
                    </div>
                </div>

                @auth
                    @if(auth()->user()->isCustomer())
                    <form action="{{ route('cart.store', $product) }}" method="POST" class="mt-auto bg-gray-50 p-6 rounded-2xl border border-gray-100 flex flex-col sm:flex-row gap-4 items-end">
                        @csrf
                        <div class="w-full sm:w-1/3">
                            <label for="quantity" class="block text-sm font-semibold text-gray-700 mb-2">Jumlah</label>
                            <div class="flex items-center border border-gray-300 rounded-lg bg-white overflow-hidden">
                                <button type="button" @click="quantity > 1 ? quantity-- : null" class="w-12 h-12 text-gray-600 hover:bg-gray-100 focus:outline-none flex items-center justify-center font-bold text-lg"><i class="fas fa-minus text-xs"></i></button>
                                <input type="number" id="quantity" name="quantity" x-model="quantity" min="1" max="{{ $product->stock }}" class="w-full h-12 text-center border-0 focus:ring-0 font-bold text-lg p-0 bg-transparent text-gray-800" readonly>
                                <button type="button" @click="quantity < {{ $product->stock }} ? quantity++ : null" class="w-12 h-12 text-gray-600 hover:bg-gray-100 focus:outline-none flex items-center justify-center font-bold text-lg"><i class="fas fa-plus text-xs"></i></button>
                            </div>
                        </div>
                        <div class="w-full sm:w-2/3">
                            <button type="submit" class="w-full h-12 bg-jati-red text-white font-bold rounded-lg hover:bg-red-900 focus:ring-4 focus:ring-red-200 transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2" {{ $product->stock === 0 ? 'disabled' : '' }}>
                                <i class="fas fa-cart-plus text-lg"></i> Tambahkan ke Keranjang
                            </button>
                        </div>
                    </form>
                    @endif
                @else
                <div class="mt-auto bg-blue-50 border border-blue-100 p-5 rounded-2xl flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-100 text-blue-500 rounded-full flex items-center justify-center shrink-0 text-xl">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-blue-900 mb-1">Akses Diperlukan</h4>
                        <p class="text-sm text-blue-700">Silakan <a href="{{ route('login') }}" class="font-bold underline hover:text-blue-900 transition-colors">Login</a> atau <a href="{{ route('register') }}" class="font-bold underline hover:text-blue-900 transition-colors">Daftar</a> terlebih dahulu untuk membeli perabotan impian Anda.</p>
                    </div>
                </div>
                @endauth
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    @php
        $buyerReviews = $product->reviews->whereNotNull('user_id');
        $guestReviews = $product->reviews->whereNull('user_id')->where('status', 'approved');
    @endphp
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 lg:p-10 mb-12" x-data="{ activeReviewTab: 'buyer' }">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-gray-100 pb-4 mb-6">
            <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                <i class="fas fa-comments text-jati-red"></i> Ulasan Produk
            </h2>
            <!-- Tab Headers -->
            <div class="flex gap-2 bg-gray-100 p-1.5 rounded-xl text-xs md:text-sm font-semibold">
                <button @click="activeReviewTab = 'buyer'" class="px-4 py-2 rounded-lg transition-all" :class="activeReviewTab === 'buyer' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'">
                    Ulasan Pembeli ({{ $buyerReviews->count() }})
                </button>
                <button @click="activeReviewTab = 'guest'" class="px-4 py-2 rounded-lg transition-all" :class="activeReviewTab === 'guest' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'">
                    Ulasan Tamu ({{ $guestReviews->count() }})
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Reviews List (lg:col-span-7) -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Tab: Buyer Reviews -->
                <div x-show="activeReviewTab === 'buyer'" class="space-y-6" x-transition>
                    @forelse($buyerReviews as $review)
                        <div class="p-5 bg-gray-50 rounded-2xl border border-gray-100/50 space-y-3">
                            <div class="flex justify-between items-start gap-4">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($review->user->name ?? 'Pembeli') }}&background=random" class="w-10 h-10 rounded-full object-cover" alt="{{ $review->user->name ?? 'Pembeli' }}">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h4 class="font-bold text-gray-900 text-sm">{{ $review->user->name ?? 'Pembeli' }}</h4>
                                            <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-[10px] font-semibold">Pembeli Terverifikasi</span>
                                        </div>
                                        <p class="text-xs text-gray-400">{{ $review->created_at->format('d M Y, H:i') }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-0.5 text-sm text-yellow-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star text-xs"></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 leading-relaxed italic">"{{ $review->comment }}"</p>
                        </div>
                    @empty
                        <div class="py-12 text-center text-gray-400 italic text-sm">
                            <div class="w-12 h-12 bg-gray-100 text-gray-400 rounded-full flex items-center justify-center mx-auto text-xl mb-3">
                                <i class="far fa-star"></i>
                            </div>
                            Belum ada ulasan pembeli untuk produk ini.
                        </div>
                    @endforelse
                </div>

                <!-- Tab: Guest Reviews -->
                <div x-show="activeReviewTab === 'guest'" class="space-y-6" x-transition style="display: none;">
                    @forelse($guestReviews as $review)
                        <div class="p-5 bg-gray-50 rounded-2xl border border-gray-100/50 space-y-3">
                            <div class="flex justify-between items-start gap-4">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($review->guest_name ?? 'Tamu') }}&background=random" class="w-10 h-10 rounded-full object-cover" alt="{{ $review->guest_name ?? 'Tamu' }}">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h4 class="font-bold text-gray-900 text-sm">{{ $review->guest_name ?? 'Tamu' }}</h4>
                                            <span class="bg-gray-200 text-gray-600 px-2 py-0.5 rounded text-[10px] font-semibold">Tamu</span>
                                        </div>
                                        <p class="text-xs text-gray-400">{{ $review->created_at->format('d M Y, H:i') }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-0.5 text-sm text-yellow-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star text-xs"></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 leading-relaxed italic">"{{ $review->comment }}"</p>
                        </div>
                    @empty
                        <div class="py-12 text-center text-gray-400 italic text-sm">
                            <div class="w-12 h-12 bg-gray-100 text-gray-400 rounded-full flex items-center justify-center mx-auto text-xl mb-3">
                                <i class="far fa-star"></i>
                            </div>
                            Belum ada ulasan tamu untuk produk ini.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Review Action Form (lg:col-span-5) -->
            <div class="lg:col-span-5">
                <!-- Action Form for Buyer Reviews -->
                <div x-show="activeReviewTab === 'buyer'" x-transition>
                    @auth
                        @if(auth()->user()->isCustomer())
                            @if($canReview)
                                @if(!$hasReviewed)
                                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                                        <h3 class="font-bold text-gray-900 text-lg mb-4">Tulis Ulasan Pembeli</h3>
                                        <form action="{{ route('products.reviews.store', $product) }}" method="POST" class="space-y-4">
                                            @csrf
                                            
                                            <!-- Rating Selector -->
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-2">Rating Anda</label>
                                                <div class="flex items-center gap-2" x-data="{ selectedRating: 5 }">
                                                    <input type="hidden" name="rating" :value="selectedRating">
                                                    <template x-for="i in 5">
                                                        <button type="button" @click="selectedRating = i" class="text-2xl focus:outline-none transition-colors" :class="i <= selectedRating ? 'text-yellow-400' : 'text-gray-300'">
                                                            <i class="fas fa-star"></i>
                                                        </button>
                                                    </template>
                                                </div>
                                            </div>

                                            <!-- Comment textarea -->
                                            <div>
                                                <label for="comment" class="block text-sm font-semibold text-gray-700 mb-2">Komentar / Ulasan</label>
                                                <textarea id="comment" name="comment" rows="4" required class="w-full rounded-xl border-gray-300 focus:border-jati-red focus:ring focus:ring-red-200 focus:ring-opacity-50 text-sm text-gray-700 p-3" placeholder="Tuliskan pengalaman Anda menggunakan produk ini..."></textarea>
                                            </div>

                                            <button type="submit" class="w-full bg-jati-red hover:bg-red-900 text-white font-bold py-3 px-4 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 text-sm">
                                                <i class="fas fa-paper-plane"></i> Kirim Ulasan
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="bg-green-50 border border-green-100 p-5 rounded-2xl flex items-center gap-3 text-green-800 text-sm">
                                        <i class="fas fa-check-circle text-lg shrink-0 text-green-500"></i>
                                        <span>Anda sudah memberikan ulasan untuk produk ini. Terima kasih atas partisipasi Anda!</span>
                                    </div>
                                @endif
                            @else
                                <div class="bg-gray-50 border border-gray-100 p-5 rounded-2xl flex items-center gap-3 text-gray-500 text-sm">
                                    <i class="fas fa-info-circle text-lg shrink-0 text-gray-400"></i>
                                    <span>Anda hanya dapat memberikan ulasan pembeli jika telah memesan dan membayar lunas produk ini.</span>
                                </div>
                            @endif
                        @else
                            <div class="bg-gray-50 border border-gray-100 p-5 rounded-2xl flex items-center gap-3 text-gray-500 text-sm">
                                <i class="fas fa-info-circle text-lg shrink-0 text-gray-400"></i>
                                <span>Gunakan akun Customer untuk menulis ulasan pembeli.</span>
                            </div>
                        @endif
                    @else
                        <div class="bg-blue-50 border border-blue-100 p-5 rounded-2xl flex items-center gap-3 text-blue-800 text-sm">
                            <i class="fas fa-lock text-lg shrink-0 text-blue-500"></i>
                            <span>Silakan <a href="{{ route('login') }}" class="font-bold underline hover:text-blue-900">Login</a> untuk memberikan ulasan terverifikasi pembeli.</span>
                        </div>
                    @endauth
                </div>

                <!-- Action Form for Guest Reviews -->
                <div x-show="activeReviewTab === 'guest'" x-transition style="display: none;">
                    <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                        <h3 class="font-bold text-gray-900 text-lg mb-4">Tulis Ulasan Tamu</h3>
                        <form action="{{ route('products.guest-reviews.store', $product) }}" method="POST" class="space-y-4">
                            @csrf
                            
                            <!-- Guest Name -->
                            <div>
                                <label for="guest_name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Anda</label>
                                <input type="text" id="guest_name" name="guest_name" required class="w-full rounded-xl border-gray-300 focus:border-jati-red focus:ring focus:ring-red-200 focus:ring-opacity-50 text-sm text-gray-700 p-3" placeholder="Masukkan nama lengkap Anda...">
                            </div>

                            <!-- Guest Email -->
                            <div>
                                <label for="guest_email" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                                <input type="email" id="guest_email" name="guest_email" required class="w-full rounded-xl border-gray-300 focus:border-jati-red focus:ring focus:ring-red-200 focus:ring-opacity-50 text-sm text-gray-700 p-3" placeholder="Masukkan alamat email Anda...">
                            </div>
                            
                            <!-- Rating Selector -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Rating Anda</label>
                                <div class="flex items-center gap-2" x-data="{ selectedGuestRating: 5 }">
                                    <input type="hidden" name="rating" :value="selectedGuestRating">
                                    <template x-for="i in 5">
                                        <button type="button" @click="selectedGuestRating = i" class="text-2xl focus:outline-none transition-colors" :class="i <= selectedGuestRating ? 'text-yellow-400' : 'text-gray-300'">
                                            <i class="fas fa-star"></i>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <!-- Comment textarea -->
                            <div>
                                <label for="guest_comment" class="block text-sm font-semibold text-gray-700 mb-2">Komentar / Ulasan</label>
                                <textarea id="guest_comment" name="comment" rows="4" required class="w-full rounded-xl border-gray-300 focus:border-jati-red focus:ring focus:ring-red-200 focus:ring-opacity-50 text-sm text-gray-700 p-3" placeholder="Tuliskan pengalaman atau pertanyaan Anda mengenai produk ini..."></textarea>
                            </div>

                            <button type="submit" class="w-full bg-jati-red hover:bg-red-900 text-white font-bold py-3 px-4 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2 text-sm">
                                <i class="fas fa-paper-plane"></i> Kirim Ulasan Tamu
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Promises -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 content-center">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center flex flex-col items-center group">
            <div class="w-16 h-16 bg-red-50 text-jati-red rounded-full flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-truck"></i>
            </div>
            <h4 class="font-bold text-gray-900 mb-1">Pengiriman Aman</h4>
            <p class="text-sm text-gray-500">Ekspedisi kargo handal</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center flex flex-col items-center group">
            <div class="w-16 h-16 bg-red-50 text-jati-red rounded-full flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h4 class="font-bold text-gray-900 mb-1">Garansi Kualitas</h4>
            <p class="text-sm text-gray-500">1 tahun jaminan mutu</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center flex flex-col items-center group">
            <div class="w-16 h-16 bg-red-50 text-jati-red rounded-full flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-leaf"></i>
            </div>
            <h4 class="font-bold text-gray-900 mb-1">Kayu Perhutani</h4>
            <p class="text-sm text-gray-500">100% jati legal</p>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center flex flex-col items-center group">
            <div class="w-16 h-16 bg-red-50 text-jati-red rounded-full flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-transform">
                <i class="fas fa-headset"></i>
            </div>
            <h4 class="font-bold text-gray-900 mb-1">Layanan 24 Jam</h4>
            <p class="text-sm text-gray-500">Konsultasi responsif</p>
        </div>
    </div>
</div>
@endsection