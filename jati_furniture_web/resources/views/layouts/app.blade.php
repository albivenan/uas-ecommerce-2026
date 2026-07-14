@php
use App\Models\Cart;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title')</title>

    <!-- Google Fonts - Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS (via mix) -->
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    
    <!-- Font Awesome -->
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
<body class="bg-gray-50 text-jati-charcoal antialiased flex flex-col min-h-screen">
        <!-- Alpine data wrapper for the whole page to support themeModal -->
        <div x-data="{ themeModal: false }" class="flex-grow flex flex-col">
            <nav x-data="{ open: false, userMenu: false }" class="bg-jati-red shadow-md sticky top-0 z-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-20">
                        <div class="flex">
                            <div class="flex-shrink-0 flex items-center">
                                <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                                    <img src="{{ asset('storage/images/1775088070376.png') }}" class="h-10 w-auto transition-transform group-hover:scale-105 brightness-0 invert" alt="Jati Pertiwi Logo">
                                    <span class="font-bold text-2xl text-white hidden sm:block tracking-tight">Jati Pertiwi</span>
                                </a>
                            </div>
                        </div>

                        <!-- Desktop Menu -->
                        <div class="hidden sm:ml-6 sm:flex sm:items-center space-x-6">
                            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-white border-b-2 border-white' : 'text-gray-100 hover:text-white border-b-2 border-transparent hover:border-white/50' }} px-1 py-4 text-sm font-bold transition-all duration-300 ease-in-out uppercase tracking-wide">Beranda</a>
                            <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'text-white border-b-2 border-white' : 'text-gray-100 hover:text-white border-b-2 border-transparent hover:border-white/50' }} px-1 py-4 text-sm font-bold transition-all duration-300 ease-in-out uppercase tracking-wide">Produk</a>
                            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-white border-b-2 border-white' : 'text-gray-100 hover:text-white border-b-2 border-transparent hover:border-white/50' }} px-1 py-4 text-sm font-bold transition-all duration-300 ease-in-out uppercase tracking-wide">Tentang Kami</a>

                            @auth
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="bg-white text-jati-red px-5 py-2.5 rounded-md text-sm font-bold hover:bg-gray-100 transition-colors shadow-md flex items-center">
                                        <i class="fas fa-cog mr-2"></i>Admin Panel
                                    </a>
                                @endif

                                @if(auth()->user()->isCustomer())
                                    <div class="flex items-center space-x-4 ml-4">
                                        <button @click="themeModal = true" title="Ganti Tema" class="text-white hover:bg-white/10 transition-colors p-2 bg-white/5 rounded-full">
                                            <i class="fas fa-palette text-lg"></i>
                                        </button>
                                        <a href="{{ route('orders.index') }}" title="Pesanan Saya" class="text-white hover:bg-white/10 transition-colors p-2 bg-white/5 rounded-full">
                                            <i class="fas fa-shopping-bag text-lg"></i>
                                        </a>
                                        <a href="{{ route('cart.index') }}" title="Keranjang" class="text-white hover:bg-white/10 transition-colors p-2 bg-white/5 rounded-full relative">
                                            <i class="fas fa-shopping-cart text-lg"></i>
                                            @php
                                                $cart = Session::get('cart', []);
                                                $cartCount = array_sum(array_column($cart, 'quantity'));
                                            @endphp
                                            @if($cartCount > 0)
                                                <span class="absolute -top-1 -right-1 inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-xs font-bold leading-none text-jati-red bg-white rounded-full ring-2 ring-jati-red">{{ $cartCount }}</span>
                                            @endif
                                        </a>
                                    </div>
                                @endif

                                <!-- Profile Dropdown -->
                                <div class="ml-4 relative border-l border-gray-200 pl-4">
                                    <div>
                                        <button @click="userMenu = !userMenu" @click.away="userMenu = false" class="flex items-center text-sm rounded-full focus:outline-none transition group">
                                            <span class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-white text-jati-red font-bold hover:bg-gray-100 transition-colors shadow-sm">
                                                {{ substr(auth()->user()->name, 0, 1) }}
                                            </span>
                                        </button>
                                    </div>
                                    <div x-show="userMenu" x-transition.opacity class="origin-top-right absolute right-0 mt-3 w-56 rounded-xl shadow-xl py-2 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none" style="display: none;">
                                        <div class="px-4 py-3 border-b border-gray-100">
                                            <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                                            <p class="text-xs font-medium text-gray-500 truncate mt-0.5">{{ auth()->user()->email }}</p>
                                        </div>
                                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-jati-red transition-colors"><i class="fas fa-user-cog mr-3 text-gray-400"></i>Profile</a>
                                        @if(auth()->user()->isCustomer())
                                            <button @click="themeModal = true; userMenu = false" class="w-full text-left block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-jati-red transition-colors"><i class="fas fa-palette mr-3 text-gray-400"></i>Ganti Tema</button>
                                        @endif
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="w-full text-left block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-jati-red transition-colors"><i class="fas fa-sign-out-alt mr-3 text-gray-400"></i>Logout</button>
                                        </form>
                                    </div>
                        </div>
                    @else
                        <div class="flex items-center space-x-4 pl-6 border-l border-white/20">
                            <button @click="themeModal = true" title="Ganti Tema" class="text-white hover:bg-white/10 transition-colors p-2 bg-white/5 rounded-full">
                                <i class="fas fa-palette text-lg"></i>
                            </button>
                            <a href="{{ route('login') }}" class="text-white hover:text-gray-200 px-3 py-2 text-sm font-bold transition-colors">Login</a>
                            <a href="{{ route('register') }}" class="bg-white text-jati-red hover:bg-gray-100 px-6 py-2.5 rounded-lg text-sm font-bold transition-all shadow-md">Daftar</a>
                        </div>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="-mr-2 flex items-center sm:hidden">
                    <button @click="open = !open" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-jati-red hover:bg-red-50 focus:outline-none transition-colors" aria-expanded="false">
                        <span class="sr-only">Buka main menu</span>
                        <i class="fas text-xl" :class="{'fa-times': open, 'fa-bars': !open}"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu panel -->
        <div x-show="open" class="sm:hidden border-t border-gray-100 bg-white shadow-lg absolute w-full" style="display: none;">
            <div class="pt-2 pb-4 space-y-1">
                <a href="{{ route('home') }}" class="block pl-4 pr-4 py-3 border-l-4 {{ request()->routeIs('home') ? 'border-jati-red text-jati-red bg-red-50' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium">Beranda</a>
                <a href="{{ route('products.index') }}" class="block pl-4 pr-4 py-3 border-l-4 {{ request()->routeIs('products.*') ? 'border-jati-red text-jati-red bg-red-50' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium">Produk</a>
                <a href="{{ route('about') }}" class="block pl-4 pr-4 py-3 border-l-4 {{ request()->routeIs('about') ? 'border-jati-red text-jati-red bg-red-50' : 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium">Tentang Kami</a>
            </div>
            @auth
            <div class="pt-4 pb-4 border-t border-gray-100 bg-gray-50">
                <div class="flex items-center px-4 mb-4">
                    <div class="flex-shrink-0 h-10 w-10 rounded-full bg-jati-red flex items-center justify-center text-white font-bold">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="ml-3">
                        <div class="text-base font-semibold text-gray-800">{{ auth()->user()->name }}</div>
                        <div class="text-sm font-medium text-gray-500">{{ auth()->user()->email }}</div>
                    </div>
                </div>
                <div class="space-y-1">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 text-base font-medium text-gray-600 hover:text-jati-red hover:bg-red-50"><i class="fas fa-cog w-6 text-center mr-2"></i> Admin Panel</a>
                    @endif
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('orders.index') }}" class="block px-4 py-3 text-base font-medium text-gray-600 hover:text-jati-red hover:bg-red-50"><i class="fas fa-shopping-bag w-6 text-center mr-2"></i> Pesanan Saya</a>
                        <a href="{{ route('cart.index') }}" class="block px-4 py-3 text-base font-medium text-gray-600 hover:text-jati-red hover:bg-red-50 flex items-center justify-between">
                            <span><i class="fas fa-shopping-cart w-6 text-center mr-2"></i> Keranjang</span>
                            @php
                                $cart = Session::get('cart', []);
                                $cartCount = array_sum(array_column($cart, 'quantity'));
                            @endphp
                            @if($cartCount > 0)
                                <span class="bg-jati-red text-white px-2 py-0.5 rounded-full text-xs font-bold">{{ $cartCount }}</span>
                            @endif
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-base font-medium text-gray-600 hover:text-jati-red hover:bg-red-50"><i class="fas fa-user-cog w-6 text-center mr-2"></i> Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left block px-4 py-3 text-base font-medium text-gray-600 hover:text-jati-red hover:bg-red-50"><i class="fas fa-sign-out-alt w-6 text-center mr-2"></i> Logout</button>
                    </form>
                </div>
            </div>
            @else
            <div class="py-4 border-t border-gray-100 px-4 bg-gray-50 space-y-3">
                <button @click="themeModal = true; open = false" class="w-full text-center py-2.5 border border-gray-300 rounded-lg shadow-sm text-base font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-palette text-gray-500"></i> Ganti Tema
                </button>
                <div class="flex gap-3">
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 border border-gray-300 rounded-lg shadow-sm text-base font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-jati-red hover:bg-red-900 transition-colors">Daftar</a>
                </div>
            </div>
            @endauth
        </div>
    </nav>

    <!-- Page Heading -->
    @if (isset($header))
        <header class="bg-white shadow relative z-10">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endif

    <!-- Flash Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 w-full">
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded-r-lg shadow-sm flex items-start" role="alert">
                <i class="fas fa-check-circle mt-0.5 mr-3 text-green-500"></i>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-r-lg shadow-sm flex items-start" role="alert">
                <i class="fas fa-exclamation-circle mt-0.5 mr-3 text-red-500"></i>
                <p class="font-medium">{{ session('error') }}</p>
            </div>
        @endif
        @if(session('info'))
            <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-4 rounded-r-lg shadow-sm flex items-start" role="alert">
                <i class="fas fa-info-circle mt-0.5 mr-3 text-blue-500"></i>
                <p class="font-medium">{{ session('info') }}</p>
            </div>
        @endif
    </div>

    <!-- Page Content -->
    <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-jati-red text-white pt-20 pb-10 mt-auto shadow-[0_-10px_20px_-5px_rgba(0,0,0,0.1)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 lg:gap-8">
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-6">
                        <img src="{{ asset('storage/images/1775088070376.png') }}" alt="Jati Pertiwi" class="h-12 w-auto brightness-0 invert opacity-90">
                        <span class="font-bold text-2xl tracking-tight text-white opacity-90">Jati Pertiwi</span>
                    </div>
                    <p class="text-gray-200 text-sm leading-relaxed max-w-md">Dedikasi kami adalah menghadirkan mahakarya furnitur kayu sejati untuk rumah Anda. Elegan, tahan lama, dan berkelas dunia.</p>
                </div>
                <div>
                    <h4 class="text-sm font-bold mb-6 tracking-widest text-gray-200 uppercase">Kontak Kami</h4>
                    <ul class="space-y-4 text-gray-100 text-sm">
                    <ul class="space-y-4 text-gray-100 text-sm">
                        <li class="flex items-start group">
                            <i class="fas fa-map-marker-alt mt-1 w-6 shrink-0 text-white opacity-70 group-hover:opacity-100 transition-opacity"></i> 
                            <span class="group-hover:text-gray-100 transition-colors">Jl. Sunan Mantingan, Tahunan, Jepara</span>
                        </li>
                        <li class="flex items-center group">
                            <i class="fas fa-phone w-6 shrink-0 text-white opacity-70 group-hover:opacity-100 transition-opacity"></i> 
                            <span class="group-hover:text-gray-100 transition-colors">(+62) 857-4145-8614</span>
                        </li>
                        <li class="flex items-center group">
                            <i class="fas fa-envelope w-6 shrink-0 text-white opacity-70 group-hover:opacity-100 transition-opacity"></i> 
                            <span class="group-hover:text-gray-100 transition-colors">vinzzfurniture@gmail.com</span>
                        </li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-bold mb-6 tracking-widest text-gray-200 uppercase">Ikuti Kami</h4>
                    <div class="flex space-x-3">
                        <a href="#" class="h-10 w-10 flex border-2 border-white/20 rounded-full items-center justify-center text-white hover:bg-white hover:text-jati-red transition-all shadow-sm transform hover:-translate-y-1"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="h-10 w-10 flex border-2 border-white/20 rounded-full items-center justify-center text-white hover:bg-white hover:text-jati-red transition-all shadow-sm transform hover:-translate-y-1"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="h-10 w-10 flex border-2 border-white/20 rounded-full items-center justify-center text-white hover:bg-white hover:text-jati-red transition-all shadow-sm transform hover:-translate-y-1"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-white/10 mt-16 pt-8 flex flex-col md:flex-row justify-between items-center bg-jati-red">
                <p class="text-white/60 text-sm mb-4 md:mb-0">&copy; {{ date('Y') }} Jati Pertiwi Furniture. All rights reserved.</p>
                <div class="flex space-x-6 text-sm text-white/50">
                    <a href="#" class="hover:text-white hover:underline transition-all">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-white hover:underline transition-all">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Customer Theme Switcher Modal -->
        <div x-show="themeModal" class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div x-show="themeModal" x-transition.opacity class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" @click="themeModal = false" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                
                <!-- Modal panel -->
                <div x-show="themeModal" x-transition.scale.origin.bottom class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 relative">
                        <!-- Close button -->
                        <button @click="themeModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                        
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full sm:mx-0 sm:h-10 sm:w-10" style="background-color: var(--color-primary); opacity: 0.1;">
                            </div>
                            <div class="absolute left-4 sm:left-6 flex-shrink-0 flex items-center justify-center h-12 w-12 sm:h-10 sm:w-10">
                                <i class="fas fa-palette text-xl" style="color: var(--color-primary)"></i>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-12 sm:text-left w-full">
                                <h3 class="text-xl leading-6 font-bold text-gray-900 mb-1" id="modal-title">
                                    Personalisasi Tema
                                </h3>
                                <p class="text-sm text-gray-500 mb-5">
                                    Pilih kombinasi warna favorit Anda untuk membuat pengalaman belanja menjadi lebih nyaman. Pilihan ini hanya berlaku untuk sesi Anda.
                                </p>
                                
                                <div class="grid grid-cols-1 gap-3">
                                    @php
                                        $availableThemes = \App\Models\Theme::all();
                                        $currentSessionThemeId = session('customer_theme_id', ($activeTheme ? $activeTheme->id : null));
                                    @endphp
                                    @foreach($availableThemes as $theme)
                                        <form method="POST" action="{{ route('theme.switch') }}">
                                            @csrf
                                            <input type="hidden" name="theme_id" value="{{ $theme->id }}">
                                            <button type="submit" class="w-full relative rounded-xl border {{ $currentSessionThemeId == $theme->id ? 'bg-gray-50' : 'border-gray-200 hover:border-gray-300 bg-white' }} px-4 py-3 shadow-sm flex items-center cursor-pointer hover:shadow-md transition-all text-left" style="{{ $currentSessionThemeId == $theme->id ? 'border-color: '.$theme->primary_color : '' }}">
                                                <div class="flex-1 flex justify-between items-center">
                                                    <div class="flex flex-col">
                                                        <span class="block text-sm font-bold text-gray-900">{{ $theme->name }}</span>
                                                        @if($currentSessionThemeId == $theme->id)
                                                            <span class="flex items-center text-xs font-medium mt-1" style="color: {{ $theme->primary_color }}">
                                                                <i class="fas fa-check-circle mr-1"></i> Sedang Dipakai
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="flex space-x-2 border border-gray-200 p-1.5 rounded-lg bg-white">
                                                        <span class="h-6 w-6 rounded-md shadow-inner border border-black/10" style="background-color: {{ $theme->primary_color }}"></span>
                                                        <span class="h-6 w-6 rounded-md shadow-inner border border-black/10" style="background-color: {{ $theme->secondary_color }}"></span>
                                                    </div>
                                                </div>
                                                @if($currentSessionThemeId == $theme->id)
                                                    <div class="absolute -right-2 -top-2 flex h-6 w-6 items-center justify-center rounded-full ring-4 ring-white" style="background-color: {{ $theme->primary_color }}">
                                                        <i class="fas fa-check text-white text-xs"></i>
                                                    </div>
                                                @endif
                                            </button>
                                        </form>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div> <!-- End of alpine x-data wrapper -->

    @stack('scripts')
</body>
</html>