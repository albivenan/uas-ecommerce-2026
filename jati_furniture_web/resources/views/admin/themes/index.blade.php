@extends('layouts.admin')

@section('title', 'Manajemen Tema')

@section('content')
<div class="space-y-6">
    <div class="flex sm:flex-row flex-col justify-between items-start sm:items-center gap-4 mb-2">
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Kelola Warna & Tema</h1>
        <a href="{{ route('admin.themes.create') }}" class="bg-jati-red text-white py-2.5 px-5 rounded-lg hover:bg-red-900 transition-colors shadow-sm font-semibold flex items-center gap-2">
            <i class="fas fa-plus text-sm"></i> Tambah Tema Baru
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($themes as $theme)
        <div class="bg-white rounded-2xl shadow-sm border {{ $theme->is_active ? 'border-jati-red ring-2 ring-red-100' : 'border-gray-100' }} overflow-hidden group hover:shadow-md transition-all relative">
            @if($theme->is_active)
                <div class="absolute top-4 right-4 bg-jati-red text-white text-[10px] uppercase font-bold px-2 py-1 rounded-full z-10 shadow-sm">
                    Aktif
                </div>
            @endif

            <!-- Theme Preview Header -->
            <div class="h-32 relative overflow-hidden flex">
                <div class="w-1/2 h-full" style="background-color: {{ $theme->primary_color }}"></div>
                <div class="w-1/2 h-full" style="background-color: {{ $theme->secondary_color }}"></div>
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="bg-white/90 backdrop-blur-sm px-4 py-2 rounded-full shadow-sm border border-white/50">
                        <span class="text-xs font-bold text-gray-800 tracking-wider">PREVIEW</span>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $theme->name }}</h3>
                    <div class="flex items-center gap-4 text-xs mt-3">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full border border-gray-200" style="background-color: {{ $theme->primary_color }}"></span>
                            <span class="font-mono text-gray-500 uppercase">{{ $theme->primary_color }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full border border-gray-200" style="background-color: {{ $theme->secondary_color }}"></span>
                            <span class="font-mono text-gray-500 uppercase">{{ $theme->secondary_color }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    @if(!$theme->is_active)
                        <form action="{{ route('admin.themes.activate', $theme) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-2.5 bg-gray-900 text-white rounded-xl text-sm font-bold hover:bg-gray-800 transition-colors shadow-sm">
                                Aktifkan Tema Ini
                            </button>
                        </form>
                    @endif
                    <div class="flex gap-2">
                        <a href="{{ route('admin.themes.edit', $theme) }}" class="flex-1 py-2 text-center bg-gray-100 text-gray-700 rounded-xl text-sm font-bold hover:bg-gray-200 transition-colors">
                            Edit Warna
                        </a>
                        @if(!$theme->is_active)
                            <form action="{{ route('admin.themes.destroy', $theme) }}" method="POST" class="shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Hapus tema ini?')" class="w-10 h-10 flex items-center justify-center bg-red-50 text-red-500 rounded-xl hover:bg-red-100 transition-colors">
                                    <i class="fas fa-trash-alt text-sm"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
