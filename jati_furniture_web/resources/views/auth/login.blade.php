@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="flex items-center justify-center min-h-[70vh]">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="bg-jati-red text-white py-6 px-8 text-center text-xl font-bold tracking-wide">
            Login
        </div>
        
        <!-- Body -->
        <div class="px-8 py-8">
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                            class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-jati-red transition-all @error('email') border-red-500 @enderror" 
                            placeholder="nama@email.com">
                    </div>
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input type="password" id="password" name="password" required 
                            class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-jati-red transition-all @error('password') border-red-500 @enderror" 
                            placeholder="••••••••">
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input type="checkbox" id="remember" name="remember" class="w-4 h-4 text-jati-red border-gray-300 rounded focus:ring-jati-red">
                        <label for="remember" class="ml-2 block text-sm text-gray-700">Ingat Saya</label>
                    </div>
                    <a href="#" class="text-sm font-semibold text-jati-red hover:text-red-900 transition-colors">Lupa passowrd?</a>
                </div>

                <button type="submit" class="w-full flex justify-center py-3 px-4 text-white bg-jati-red hover:bg-red-900 focus:ring-4 focus:outline-none focus:ring-red-300 font-bold rounded-lg text-sm shadow-md transition-all transform hover:-translate-y-0.5">
                    Sign In
                </button>
            </form>

            <div class="mt-8 text-center border-t border-gray-100 pt-6">
                <p class="text-sm text-gray-600">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="font-bold text-jati-red hover:text-red-900 transition-colors">Daftar sekarang</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection