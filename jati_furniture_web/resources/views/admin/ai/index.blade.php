@extends('layouts.admin')

@section('title', 'AI Analisis & Asisten Bisnis')

@section('content')
<div x-data="{ activeTab: 'analytics' }" class="space-y-8">
    <!-- Header Page Description -->
    <div class="bg-gradient-to-r from-jati-charcoal to-jati-red rounded-3xl p-6 md:p-8 text-white shadow-lg relative overflow-hidden">
        <div class="absolute -right-6 -bottom-10 w-44 h-44 bg-white/5 rounded-full blur-2xl"></div>
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold mb-2 flex items-center gap-2">
                    <i class="fas fa-brain animate-pulse"></i> AI Decision Support System
                </h1>
                <p class="text-white/70 max-w-2xl text-sm md:text-base">
                    Sistem rekomendasi otomatis berbasis data historis transaksi dan inventaris toko untuk membantu Anda mengambil keputusan bisnis strategis.
                </p>
            </div>
            <span class="bg-white/20 border border-white/20 text-white text-xs font-semibold py-1.5 px-3.5 rounded-full uppercase tracking-wider">
                Active Module: Local AI v1.0
            </span>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="flex border-b border-gray-200">
        <button 
            @click="activeTab = 'analytics'" 
            :class="activeTab === 'analytics' ? 'border-jati-red text-jati-red font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
            class="flex items-center gap-2 py-4 px-6 border-b-2 font-medium text-sm transition-all focus:outline-none"
        >
            <i class="fas fa-chart-pie"></i> Dashboard Analitik
        </button>
        <button 
            @click="activeTab = 'chat'" 
            :class="activeTab === 'chat' ? 'border-jati-red text-jati-red font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
            class="flex items-center gap-2 py-4 px-6 border-b-2 font-medium text-sm transition-all focus:outline-none"
        >
            <i class="fas fa-comments"></i> Asisten AI Interaktif
        </button>
    </div>

    <!-- Tab 1: Analytics Content -->
    <div x-show="activeTab === 'analytics'" class="space-y-8" x-transition>
        <!-- 1. Sales Forecasting -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2 border-b border-gray-50 pb-4">
                <i class="fas fa-chart-line text-blue-500"></i> Proyeksi Penjualan Bulan Depan
            </h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
                <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Rata-rata Penjualan Bulanan</p>
                    <h3 class="text-xl md:text-2xl font-bold text-gray-700">Rp {{ number_format($averageMonthlyRevenue, 0, ',', '.') }}</h3>
                </div>
                <div class="bg-green-50 rounded-xl p-5 border border-green-100/50">
                    <p class="text-xs font-bold text-green-500 uppercase tracking-wider mb-1">Prediksi Bulan Depan (+{{ number_format(($nextMonthGrowthRate - 1)*100, 0) }}%)</p>
                    <h3 class="text-xl md:text-2xl font-bold text-green-700">Rp {{ number_format($projectedNextMonthRevenue, 0, ',', '.') }}</h3>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-500">Kategori Fokus Paling Direkomendasikan:</span>
                    <span class="font-bold text-jati-red bg-red-50 py-1 px-3 rounded-full text-xs">
                        {{ $topCategory->name ?? 'Kursi & Meja' }}
                    </span>
                </div>
                <div class="p-4 rounded-xl bg-blue-50 border border-blue-100 text-sm text-blue-700 leading-relaxed flex gap-3">
                    <i class="fas fa-info-circle text-blue-500 text-lg shrink-0 mt-0.5"></i>
                    <span>
                        <strong>Rekomendasi AI:</strong> Tingkat pemesanan menunjukkan tren positif. Disarankan memproduksi furniture berbahan <strong>Kayu Jati Solid</strong> lebih banyak guna mengantisipasi permintaan kategori <strong>{{ $topCategory->name ?? 'Kursi' }}</strong>.
                    </span>
                </div>
            </div>
        </div>

        <!-- Grid for Alert Cards (Stok Kritis & Slow Moving) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- 2. Inventory Low Stock Alerts -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col min-h-[300px]">
                <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2 border-b border-gray-50 pb-4 shrink-0">
                    <i class="fas fa-exclamation-triangle text-orange-500"></i> Stok Kritis (<= 5)
                </h2>
                
                <div class="flex-grow overflow-y-auto pr-1 space-y-4">
                    @forelse($lowStockProducts as $prod)
                        <div class="flex items-center justify-between p-4 rounded-xl border border-red-100 bg-red-50/20 hover:bg-red-50/40 transition-colors">
                            <div class="truncate mr-3">
                                <h4 class="font-bold text-gray-800 text-sm truncate">{{ $prod->name }}</h4>
                                <p class="text-xs text-gray-400 truncate">{{ $prod->category->name }}</p>
                            </div>
                            <div class="flex items-center gap-3 shrink-0">
                                <span class="bg-red-100 text-red-800 text-xs font-bold py-1 px-3 rounded-full">
                                    {{ $prod->stock }} unit
                                </span>
                                <a href="{{ route('admin.products.edit', $prod->id) }}" class="text-xs font-bold text-jati-red hover:underline" title="Edit Stok">
                                    <i class="fas fa-edit text-base"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="h-full flex flex-col items-center justify-center text-center py-10">
                            <div class="w-12 h-12 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xl mb-3">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h4 class="font-bold text-gray-800 text-sm">Semua Stok Aman</h4>
                            <p class="text-xs text-gray-400 mt-1">Tidak ada produk dengan stok di bawah batas kritis saat ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- 3. Slow Moving Products -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col min-h-[300px]">
                <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2 border-b border-gray-50 pb-4 shrink-0">
                    <i class="fas fa-archive text-purple-500"></i> Slow-Moving (Sepi Peminat)
                </h2>
                
                <div class="flex-grow overflow-y-auto pr-1 space-y-4">
                    @forelse($slowMoving as $prod)
                        <div class="flex items-center justify-between p-4 rounded-xl border border-gray-100 bg-gray-50/50 hover:bg-gray-50 transition-colors">
                            <div class="truncate mr-3">
                                <h4 class="font-bold text-gray-800 text-sm truncate">{{ $prod->name }}</h4>
                                <p class="text-xs text-gray-400 truncate">Total Terjual: {{ $prod->total_sold }} | Stok Gudang: {{ $prod->stock }}</p>
                            </div>
                            <span class="text-xs font-semibold text-purple-600 bg-purple-50 py-1 px-3 rounded-full border border-purple-100 shrink-0">
                                Rekomendasi Promo
                            </span>
                        </div>
                    @empty
                        <div class="h-full flex flex-col items-center justify-center text-center py-10">
                            <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xl mb-3">
                                <i class="fas fa-smile"></i>
                            </div>
                            <h4 class="font-bold text-gray-800 text-sm">Perputaran Produk Lancar</h4>
                            <p class="text-xs text-gray-400 mt-1">Seluruh produk aktif mencatat penjualan yang seimbang.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 2: Chatbot Content -->
    <div x-show="activeTab === 'chat'" class="max-w-4xl mx-auto" x-transition style="display: none;">
        <div class="flex flex-col h-[600px] bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <!-- Chat Panel Header -->
            <div class="p-4 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-jati-red text-white flex items-center justify-center text-lg relative">
                        <i class="fas fa-robot"></i>
                        <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 text-sm">Asisten AI Jati Pertiwi</h3>
                        <p class="text-[10px] text-green-600 font-bold uppercase tracking-wider">Online & Siap Analisis</p>
                    </div>
                </div>
                <button onclick="clearChat()" class="text-gray-400 hover:text-red-500 transition-colors" title="Bersihkan Chat">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>

            <!-- Quick Action Tags / Keywords -->
            <div class="px-4 py-3 bg-gray-50/50 border-b border-gray-100 flex flex-wrap gap-2">
                <button onclick="submitQuickQuery('stok')" class="text-xs font-medium text-gray-600 bg-white hover:bg-jati-red hover:text-white border border-gray-200 py-1.5 px-3 rounded-full transition-all">
                    📦 Cek Stok Kritis
                </button>
                <button onclick="submitQuickQuery('omzet')" class="text-xs font-medium text-gray-600 bg-white hover:bg-jati-red hover:text-white border border-gray-200 py-1.5 px-3 rounded-full transition-all">
                    💰 Analisis Keuangan
                </button>
                <button onclick="submitQuickQuery('terlaris')" class="text-xs font-medium text-gray-600 bg-white hover:bg-jati-red hover:text-white border border-gray-200 py-1.5 px-3 rounded-full transition-all">
                    🔥 Produk Terlaris
                </button>
                <button onclick="submitQuickQuery('slow-moving')" class="text-xs font-medium text-gray-600 bg-white hover:bg-jati-red hover:text-white border border-gray-200 py-1.5 px-3 rounded-full transition-all">
                    💤 Produk Slow-Moving
                </button>
                <button onclick="submitQuickQuery('proyeksi')" class="text-xs font-medium text-gray-600 bg-white hover:bg-jati-red hover:text-white border border-gray-200 py-1.5 px-3 rounded-full transition-all">
                    🔮 Proyeksi Penjualan
                </button>
            </div>

            <!-- Chat History Area -->
            <div id="chatHistory" class="flex-grow overflow-y-auto p-4 space-y-4 bg-gray-50/20">
                <!-- Welcome Message -->
                <div class="flex items-start gap-3 max-w-[85%]">
                    <div class="w-8 h-8 rounded-full bg-jati-red text-white flex items-center justify-center shrink-0 text-sm">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 text-sm text-gray-700 leading-relaxed">
                        <h4 class="font-bold text-gray-900 mb-2">Selamat datang di Asisten Keputusan AI Jati Pertiwi! 👋</h4>
                        Saya siap membantu menganalisis data toko Anda secara instan. Anda bisa mengetik pertanyaan atau mengklik salah satu tombol pintasan di atas untuk memulai.
                    </div>
                </div>
            </div>

            <!-- Query Input Form -->
            <form id="chatForm" onsubmit="handleChatSubmit(event)" class="p-4 border-t border-gray-100 bg-white flex gap-3">
                <input 
                    type="text" 
                    id="chatInput" 
                    placeholder="Tanya AI (contoh: 'tampilkan produk terlaris'...)" 
                    class="flex-grow bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-jati-red/20 focus:border-jati-red transition-all"
                    required
                    autocomplete="off"
                >
                <button type="submit" id="sendBtn" class="bg-jati-red hover:bg-red-950 text-white font-bold px-5 py-3 rounded-xl transition-all flex items-center justify-center shrink-0">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const chatHistory = document.getElementById('chatHistory');
    const chatInput = document.getElementById('chatInput');
    const sendBtn = document.getElementById('sendBtn');

    function parseMarkdown(text) {
        return text
            .replace(/### (.*)/g, '<h3 class="text-base font-bold text-gray-800 mt-4 mb-2">$1</h3>')
            .replace(/#### (.*)/g, '<h4 class="text-sm font-bold text-gray-700 mt-3 mb-1">$1</h4>')
            .replace(/\*\*([^*]+)\*\*/g, '<strong class="font-bold text-gray-900">$1</strong>')
            .replace(/\* ([^*]+)/g, '<li class="ml-4 list-disc text-gray-700 mt-1">$1</li>')
            .replace(/- ([^-]+)/g, '<li class="ml-4 list-disc text-gray-700 mt-1">$1</li>')
            .replace(/\n/g, '<br>');
    }

    function addMessage(sender, content) {
        const wrapper = document.createElement('div');
        wrapper.className = sender === 'user' ? 'flex items-start gap-3 max-w-[85%] ml-auto justify-end' : 'flex items-start gap-3 max-w-[85%]';
        
        const avatar = document.createElement('div');
        avatar.className = sender === 'user' 
            ? 'w-8 h-8 rounded-full bg-jati-charcoal text-white flex items-center justify-center shrink-0 text-xs font-bold order-2' 
            : 'w-8 h-8 rounded-full bg-jati-red text-white flex items-center justify-center shrink-0 text-sm';
        avatar.innerHTML = sender === 'user' ? 'U' : '<i class="fas fa-robot"></i>';

        const bubble = document.createElement('div');
        bubble.className = sender === 'user' 
            ? 'bg-jati-red text-white p-4 rounded-2xl shadow-sm text-sm leading-relaxed order-1'
            : 'bg-white text-gray-700 p-4 rounded-2xl shadow-sm border border-gray-100 text-sm leading-relaxed';
        
        bubble.innerHTML = sender === 'user' ? content : parseMarkdown(content);
        
        wrapper.appendChild(avatar);
        wrapper.appendChild(bubble);
        chatHistory.appendChild(wrapper);
        
        // Scroll to bottom
        chatHistory.scrollTop = chatHistory.scrollHeight;
    }

    function clearChat() {
        chatHistory.innerHTML = `
            <div class="flex items-start gap-3 max-w-[85%]">
                <div class="w-8 h-8 rounded-full bg-jati-red text-white flex items-center justify-center shrink-0 text-sm">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 text-sm text-gray-700 leading-relaxed">
                    <h4 class="font-bold text-gray-900 mb-2">Selamat datang di Asisten Keputusan AI Jati Pertiwi! 👋</h4>
                    Saya siap membantu menganalisis data toko Anda secara instan. Anda bisa mengetik pertanyaan atau mengklik salah satu tombol pintasan di atas untuk memulai.
                </div>
            </div>
        `;
    }

    function submitQuickQuery(keyword) {
        let text = "";
        switch (keyword) {
            case 'stok': text = "Bagaimana status stok inventaris?"; break;
            case 'omzet': text = "Tampilkan analisis keuangan dan omzet?"; break;
            case 'terlaris': text = "Produk apa saja yang paling terlaris?"; break;
            case 'slow-moving': text = "Apakah ada produk yang slow-moving atau sepi?"; break;
            case 'proyeksi': text = "Berapa proyeksi penjualan untuk bulan depan?"; break;
        }
        
        if (text) {
            chatInput.value = text;
            chatForm.dispatchEvent(new Event('submit', { cancelable: true }));
        }
    }

    async function handleChatSubmit(e) {
        e.preventDefault();
        const queryText = chatInput.value.trim();
        if (!queryText) return;

        // Clear input & disable UI
        chatInput.value = "";
        chatInput.disabled = true;
        sendBtn.disabled = true;

        // Add user message
        addMessage('user', queryText);

        // Add Loading bubble
        const loadingWrapper = document.createElement('div');
        loadingWrapper.className = 'flex items-start gap-3 max-w-[85%]';
        loadingWrapper.id = 'ai-loading';
        loadingWrapper.innerHTML = `
            <div class="w-8 h-8 rounded-full bg-jati-red text-white flex items-center justify-center shrink-0 text-sm">
                <i class="fas fa-robot"></i>
            </div>
            <div class="bg-white text-gray-400 p-4 rounded-2xl shadow-sm border border-gray-100 text-sm flex items-center gap-2">
                <i class="fas fa-spinner animate-spin"></i> Sedang menganalisis database...
            </div>
        `;
        chatHistory.appendChild(loadingWrapper);
        chatHistory.scrollTop = chatHistory.scrollHeight;

        try {
            const response = await fetch("{{ route('admin.ai-analysis.query') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ query: queryText })
            });

            // Remove loading
            const loadingEl = document.getElementById('ai-loading');
            if (loadingEl) loadingEl.remove();

            if (response.ok) {
                const data = await response.json();
                addMessage('ai', data.response);
            } else {
                addMessage('ai', "❌ Terjadi kesalahan pada sistem saat menghubungi modul AI. Silakan coba lagi.");
            }
        } catch (error) {
            const loadingEl = document.getElementById('ai-loading');
            if (loadingEl) loadingEl.remove();
            addMessage('ai', "❌ Koneksi terputus. Pastikan server lokal Anda aktif.");
            console.error(error);
        } finally {
            chatInput.disabled = false;
            sendBtn.disabled = false;
            chatInput.focus();
        }
    }
</script>
@endpush
