<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'Admin Dashboard')</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Tailwind Play CDN for dynamic runtime utility compilation -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'jati-red': 'var(--color-primary, #801030)',
                        'jati-charcoal': 'var(--color-secondary, #1a1a1a)',
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
        :root {
            --color-primary: {{ $activeTheme->primary_color ?? '#801030' }};
            --color-secondary: {{ $activeTheme->secondary_color ?? '#1a1a1a' }};
        }
    </style>
    @yield('styles')
</head>
<body class="bg-gray-50 text-gray-800 antialiased flex h-screen overflow-hidden" x-data="{ sidebarOpen: false }">
    
    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-jati-charcoal text-white transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 flex flex-col shadow-xl">
        <div class="flex items-center justify-center h-20 border-b border-white/10">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('storage/images/1775088070376.png') }}" alt="Logo" class="h-8 w-auto brightness-0 invert">
                <span class="font-bold text-xl tracking-wide">Admin Panel</span>
            </a>
        </div>
        <div class="overflow-y-auto overflow-x-hidden flex-grow px-4 py-6">
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 rounded-lg px-4 py-3 transition-colors">
                        <i class="fas fa-tachometer-alt w-5 text-center"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 rounded-lg px-4 py-3 transition-colors">
                        <i class="fas fa-box w-5 text-center"></i>
                        <span class="font-medium">Produk</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 rounded-lg px-4 py-3 transition-colors">
                        <i class="fas fa-tags w-5 text-center"></i>
                        <span class="font-medium">Kategori</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 rounded-lg px-4 py-3 transition-colors">
                        <i class="fas fa-shopping-cart w-5 text-center"></i>
                        <span class="font-medium">Pesanan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.finance.index') }}" class="{{ request()->routeIs('admin.finance.*') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 rounded-lg px-4 py-3 transition-colors">
                        <i class="fas fa-chart-line w-5 text-center"></i>
                        <span class="font-medium">Keuangan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 rounded-lg px-4 py-3 transition-colors">
                        <i class="fas fa-users w-5 text-center"></i>
                        <span class="font-medium">Customer</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.guest-reviews.index') }}" class="{{ request()->routeIs('admin.guest-reviews.*') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 rounded-lg px-4 py-3 transition-colors">
                        <i class="fas fa-comments w-5 text-center"></i>
                        <span class="font-medium">Ulasan Tamu</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.ai-analysis.index') }}" class="{{ request()->routeIs('admin.ai-analysis.*') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 rounded-lg px-4 py-3 transition-colors">
                        <i class="fas fa-robot w-5 text-center"></i>
                        <span class="font-medium">AI Analisis</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.themes.index') }}" class="{{ request()->routeIs('admin.themes.*') ? 'bg-white/20 text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }} flex items-center gap-3 rounded-lg px-4 py-3 transition-colors">
                        <i class="fas fa-palette w-5 text-center"></i>
                        <span class="font-medium">Tema</span>
                    </a>
                </li>
            </ul>
        </div>
        <div class="px-4 py-4 border-t border-white/10">
            <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-lg px-4 py-3 text-white/70 hover:bg-white/10 hover:text-white transition-colors">
                <i class="fas fa-globe w-5 text-center"></i>
                <span class="font-medium">Lihat Website</span>
            </a>
        </div>
    </aside>

    <!-- Overlay for mobile sidebar -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-black bg-opacity-50 lg:hidden" style="display: none;"></div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        
        <!-- Top Navbar -->
        <header class="h-20 bg-jati-red flex items-center justify-between px-6 lg:px-10 z-30 shadow-md">
            <div class="flex items-center">
                <button @click="sidebarOpen = true" class="lg:hidden text-white hover:text-gray-200 focus:outline-none mr-4">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <h2 class="hidden lg:block text-2xl font-bold text-white tracking-tight">@yield('title', 'Dashboard')</h2>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="relative" x-data="{ dropdownOpen: false }">
                    <button @click="dropdownOpen = !dropdownOpen" @click.away="dropdownOpen = false" class="flex items-center gap-3 focus:outline-none bg-white/10 hover:bg-white/20 py-2 px-4 rounded-full transition-colors border border-white/10">
                        <div class="w-8 h-8 rounded-full bg-white text-jati-red flex items-center justify-center font-bold text-sm">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="font-medium text-sm hidden md:block text-white">{{ Auth::user()->name }}</span>
                        <i class="fas fa-chevron-down text-xs text-white/50"></i>
                    </button>

                    <div x-show="dropdownOpen" style="display: none;" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 border border-gray-100">
                        <div class="px-4 py-3 border-b border-gray-50">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors flex items-center gap-2">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Viewport -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6 lg:p-10">
            <!-- Flash Messages -->
            <div class="mb-6 space-y-4">
                @if(session('success'))
                    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm flex items-center gap-3">
                        <i class="fas fa-check-circle text-green-500"></i>
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm flex items-center gap-3">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                        {{ session('error') }}
                    </div>
                @endif
                @if(session('info'))
                    <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 rounded shadow-sm flex items-center gap-3">
                        <i class="fas fa-info-circle text-blue-500"></i>
                        {{ session('info') }}
                    </div>
                @endif
            </div>

            <!-- Page Content -->
            @yield('content')
            
            <div class="mt-12 text-center text-sm text-gray-400">
                &copy; {{ date('Y') }} Jati Pertiwi Furniture - Admin System
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>